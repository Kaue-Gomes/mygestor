<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once '../conexao.php';

try {
    // Verificar se a tabela mensagens existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'mensagens'");
    if ($stmt->rowCount() === 0) {
        echo json_encode([
            'success' => true,
            'mensagens' => []
        ]);
        exit;
    }

    // Buscar mensagens ativas para vendedores
    $sql = "SELECT id, titulo, conteudo, tipo, data_inicio, data_fim 
            FROM mensagens 
            WHERE ativa = 1 
            AND (destinatarios = 'vendedores' OR destinatarios = 'todos')
            AND (data_inicio IS NULL OR data_inicio <= NOW())
            AND (data_fim IS NULL OR data_fim >= NOW())
            ORDER BY data_criacao DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $mensagens = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'mensagens' => $mensagens
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao carregar mensagens: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro inesperado: ' . $e->getMessage()
    ]);
}
?>
