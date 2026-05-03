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
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verificar se as colunas existem
    $stmt = $pdo->prepare("SHOW COLUMNS FROM metas");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $hasTipoMeta = in_array('tipo_meta', $columns);
    $hasTempoMedioEstoque = in_array('tempo_medio_estoque', $columns);
    $hasTempoMedio = in_array('tempo_medio', $columns);
    
    // Validar campos obrigatórios
    $campos_obrigatorios = ['periodo', 'meta_vendas', 'meta_receita'];
    if ($hasTipoMeta) {
        $campos_obrigatorios[] = 'tipo_meta';
    }
    
    foreach ($campos_obrigatorios as $campo) {
        if (!isset($input[$campo]) || empty($input[$campo])) {
            throw new Exception("Campo obrigatório não informado: $campo");
        }
    }
    
    // Validar tipo de meta se a coluna existir
    if ($hasTipoMeta && !in_array($input['tipo_meta'], ['individual', 'global'])) {
        throw new Exception('Tipo de meta inválido');
    }
    
    // Se for meta individual, validar id_vendedor
    if ($hasTipoMeta && $input['tipo_meta'] === 'individual') {
        if (!isset($input['id_vendedor']) || empty($input['id_vendedor'])) {
            throw new Exception('ID do vendedor é obrigatório para metas individuais');
        }
    }
    
    // Verificar se já existe uma meta para este período e tipo
    if ($hasTipoMeta && $input['tipo_meta'] === 'individual') {
        $stmt = $pdo->prepare("
            SELECT id FROM metas 
            WHERE id_vendedor = :id_vendedor AND periodo = :periodo AND tipo_meta = :tipo_meta
        ");
        $stmt->execute([
            ':id_vendedor' => $input['id_vendedor'],
            ':periodo' => $input['periodo'],
            ':tipo_meta' => $input['tipo_meta']
        ]);
    } else {
        $stmt = $pdo->prepare("
            SELECT id FROM metas 
            WHERE id_vendedor = :id_vendedor AND periodo = :periodo
        ");
        $stmt->execute([
            ':id_vendedor' => $input['id_vendedor'],
            ':periodo' => $input['periodo']
        ]);
    }
    
    if ($stmt->fetch()) {
        $tipo = ($hasTipoMeta && $input['tipo_meta'] === 'individual') ? 'este vendedor e período' : 'este período';
        throw new Exception("Já existe uma meta para $tipo");
    }
    
    // Preparar dados para inserção
    $dados = [
        ':periodo' => $input['periodo'],
        ':meta_vendas' => $input['meta_vendas'],
        ':meta_receita' => $input['meta_receita']
    ];
    
    // Adicionar campos opcionais se existirem
    if ($hasTipoMeta) {
        $dados[':tipo_meta'] = $input['tipo_meta'];
    }
    
    if ($hasTempoMedioEstoque) {
        $dados[':tempo_medio_estoque'] = isset($input['tempo_medio_estoque']) ? $input['tempo_medio_estoque'] : null;
    } elseif ($hasTempoMedio) {
        $dados[':tempo_medio'] = isset($input['tempo_medio_estoque']) ? $input['tempo_medio_estoque'] : null;
    }
    
    if (isset($input['id_vendedor'])) {
        $dados[':id_vendedor'] = $input['id_vendedor'];
    }
    
    // Construir query de inserção
    $fields = ['periodo', 'meta_vendas', 'meta_receita'];
    $placeholders = [':periodo', ':meta_vendas', ':meta_receita'];
    
    if ($hasTipoMeta) {
        $fields[] = 'tipo_meta';
        $placeholders[] = ':tipo_meta';
    }
    
    if ($hasTempoMedioEstoque) {
        $fields[] = 'tempo_medio_estoque';
        $placeholders[] = ':tempo_medio_estoque';
    } elseif ($hasTempoMedio) {
        $fields[] = 'tempo_medio';
        $placeholders[] = ':tempo_medio';
    }
    
    if (isset($input['id_vendedor'])) {
        $fields[] = 'id_vendedor';
        $placeholders[] = ':id_vendedor';
    }
    
    $query = "
        INSERT INTO metas (" . implode(', ', $fields) . ")
        VALUES (" . implode(', ', $placeholders) . ")
    ";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($dados);
    
    $id_meta = $pdo->lastInsertId();
    
    // Buscar a meta criada com informações do vendedor (se aplicável)
    $selectFields = [
        'm.id',
        'm.id_vendedor',
        $hasTipoMeta ? 'm.tipo_meta' : "'individual' as tipo_meta",
        'm.periodo',
        'm.meta_vendas',
        'm.meta_receita',
        $hasTempoMedioEstoque ? 'm.tempo_medio_estoque' : ($hasTempoMedio ? 'm.tempo_medio as tempo_medio_estoque' : 'NULL as tempo_medio_estoque'),
        'm.criado_em',
        'm.atualizado_em',
        $hasTipoMeta ? "CASE WHEN m.tipo_meta = 'global' THEN 'Meta Global' ELSE u.nome END as nome_vendedor" : 'u.nome as nome_vendedor',
        'u.email as email_vendedor',
        'u.foto as foto_vendedor'
    ];
    
    $stmt = $pdo->prepare("
        SELECT " . implode(', ', $selectFields) . "
        FROM metas m
        LEFT JOIN usuario u ON m.id_vendedor = u.id
        WHERE m.id = :id
    ");
    
    $stmt->execute([':id' => $id_meta]);
    $meta = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $meta,
        'message' => 'Meta criada com sucesso'
    ]);
    
} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao criar meta: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
