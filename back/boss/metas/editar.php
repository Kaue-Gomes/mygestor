<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once '../../conexao.php';

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Dados inválidos recebidos');
    }
    
    // Validar campos obrigatórios
    $campos_obrigatorios = ['id', 'tipo_meta', 'periodo', 'meta_vendas', 'meta_receita'];
    foreach ($campos_obrigatorios as $campo) {
        if (!isset($input[$campo]) || empty($input[$campo])) {
            throw new Exception("Campo obrigatório não informado: $campo");
        }
    }
    
    // Validar tipo de meta
    if (!in_array($input['tipo_meta'], ['individual', 'global'])) {
        throw new Exception('Tipo de meta inválido');
    }
    
    // Se for meta individual, validar id_vendedor
    if ($input['tipo_meta'] === 'individual') {
        if (!isset($input['id_vendedor']) || empty($input['id_vendedor'])) {
            throw new Exception('ID do vendedor é obrigatório para metas individuais');
        }
    }
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verificar se a meta existe
    $stmt = $pdo->prepare("SELECT id, tipo_meta FROM metas WHERE id = :id");
    $stmt->execute([':id' => $input['id']]);
    $metaExistente = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$metaExistente) {
        throw new Exception('Meta não encontrada');
    }
    
    // Verificar se já existe outra meta para este período e tipo (excluindo a atual)
    if ($input['tipo_meta'] === 'individual') {
        $stmt = $pdo->prepare("
            SELECT id FROM metas 
            WHERE id_vendedor = :id_vendedor AND periodo = :periodo AND tipo_meta = :tipo_meta AND id != :id
        ");
        $stmt->execute([
            ':id_vendedor' => $input['id_vendedor'],
            ':periodo' => $input['periodo'],
            ':tipo_meta' => $input['tipo_meta'],
            ':id' => $input['id']
        ]);
    } else {
        $stmt = $pdo->prepare("
            SELECT id FROM metas 
            WHERE periodo = :periodo AND tipo_meta = :tipo_meta AND id != :id
        ");
        $stmt->execute([
            ':periodo' => $input['periodo'],
            ':tipo_meta' => $input['tipo_meta'],
            ':id' => $input['id']
        ]);
    }
    
    if ($stmt->fetch()) {
        $tipo = $input['tipo_meta'] === 'individual' ? 'este vendedor e período' : 'este período';
        throw new Exception("Já existe uma meta para $tipo");
    }
    
    // Preparar dados para atualização
    $dados = [
        ':id' => $input['id'],
        ':tipo_meta' => $input['tipo_meta'],
        ':periodo' => $input['periodo'],
        ':meta_vendas' => $input['meta_vendas'],
        ':meta_receita' => $input['meta_receita'],
        ':tempo_medio_estoque' => isset($input['tempo_medio_estoque']) ? $input['tempo_medio_estoque'] : null
    ];
    
    if ($input['tipo_meta'] === 'individual') {
        $dados[':id_vendedor'] = $input['id_vendedor'];
        $query = "
            UPDATE metas 
            SET id_vendedor = :id_vendedor,
                tipo_meta = :tipo_meta,
                periodo = :periodo, 
                meta_vendas = :meta_vendas, 
                meta_receita = :meta_receita, 
                tempo_medio_estoque = :tempo_medio_estoque,
                atualizado_em = CURRENT_TIMESTAMP
            WHERE id = :id
        ";
    } else {
        $query = "
            UPDATE metas 
            SET id_vendedor = NULL,
                tipo_meta = :tipo_meta,
                periodo = :periodo, 
                meta_vendas = :meta_vendas, 
                meta_receita = :meta_receita, 
                tempo_medio_estoque = :tempo_medio_estoque,
                atualizado_em = CURRENT_TIMESTAMP
            WHERE id = :id
        ";
    }
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($dados);
    
    // Buscar a meta atualizada com informações do vendedor (se aplicável)
    if ($input['tipo_meta'] === 'individual') {
        $stmt = $pdo->prepare("
            SELECT 
                m.id,
                m.id_vendedor,
                m.tipo_meta,
                m.periodo,
                m.meta_vendas,
                m.meta_receita,
                m.tempo_medio_estoque,
                m.criado_em,
                m.atualizado_em,
                u.nome as nome_vendedor,
                u.email as email_vendedor,
                u.foto as foto_vendedor
            FROM metas m
            LEFT JOIN usuario u ON m.id_vendedor = u.id
            WHERE m.id = :id
        ");
    } else {
        $stmt = $pdo->prepare("
            SELECT 
                m.id,
                m.id_vendedor,
                m.tipo_meta,
                m.periodo,
                m.meta_vendas,
                m.meta_receita,
                m.tempo_medio_estoque,
                m.criado_em,
                m.atualizado_em,
                'Meta Global' as nome_vendedor,
                NULL as email_vendedor,
                NULL as foto_vendedor
            FROM metas m
            WHERE m.id = :id
        ");
    }
    
    $stmt->execute([':id' => $input['id']]);
    $meta = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $meta,
        'message' => 'Meta atualizada com sucesso'
    ]);
    
} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao atualizar meta: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
