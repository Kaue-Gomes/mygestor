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
    // Verificar se é uma requisição POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método não permitido');
    }

    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['id'])) {
        throw new Exception('ID da mensagem não fornecido');
    }

    $id = intval($input['id']);

    // Buscar status atual da mensagem
    $stmt = $pdo->prepare("SELECT ativa FROM mensagens WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $mensagem = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$mensagem) {
        throw new Exception('Mensagem não encontrada');
    }

    // Inverter status
    $novoStatus = $mensagem['ativa'] ? 0 : 1;

    // Atualizar status
    $stmt = $pdo->prepare("UPDATE mensagens SET ativa = :ativa WHERE id = :id");
    $stmt->execute([
        ':ativa' => $novoStatus,
        ':id' => $id
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Status da mensagem alterado com sucesso',
        'nova_ativa' => $novoStatus
    ]);

} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao alterar status da mensagem: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
