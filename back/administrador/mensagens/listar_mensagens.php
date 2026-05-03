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
    // Verificar se a tabela mensagens existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'mensagens'");
    if ($stmt->rowCount() == 0) {
        echo json_encode([
            'success' => true,
            'mensagens' => []
        ]);
        exit;
    }

    // Buscar todas as mensagens ordenadas por data de criação
    $sql = "SELECT id, tipo, titulo, conteudo, destinatarios, periodo, data_inicio, data_fim, ativa, data_criacao 
            FROM mensagens 
            ORDER BY data_criacao DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $mensagens = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'mensagens' => $mensagens
    ]);

} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao carregar mensagens: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
