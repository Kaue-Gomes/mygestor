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
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verificar se as colunas existem
    $stmt = $pdo->prepare("SHOW COLUMNS FROM metas");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $hasTipoMeta = in_array('tipo_meta', $columns);
    $hasTempoMedioEstoque = in_array('tempo_medio_estoque', $columns);
    $hasTempoMedio = in_array('tempo_medio', $columns);
    
    // Construir query baseada nas colunas existentes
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
    
    $query = "
        SELECT " . implode(', ', $selectFields) . "
        FROM metas m
        LEFT JOIN usuario u ON m.id_vendedor = u.id
        ORDER BY " . ($hasTipoMeta ? 'm.tipo_meta DESC, ' : '') . "m.criado_em DESC
    ";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $metas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $metas,
        'message' => 'Metas carregadas com sucesso'
    ]);
    
} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao carregar metas: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor'
    ]);
}
?>
