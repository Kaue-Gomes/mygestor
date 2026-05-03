<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Adicione isso para evitar problemas de CORS
header('Access-Control-Allow-Methods: POST'); 
header('Access-Control-Allow-Headers: Content-Type');

require_once '../../conexao.php';

// Verifica se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['sucesso' => false, 'erro' => 'Método não permitido']);
    exit;
}

// Lê o input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Verifica se o JSON foi decodificado corretamente
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'JSON inválido']);
    exit;
}

$nome_tarefa = $data['nome_tarefa'] ?? '';
$data_tarefa = $data['data'] ?? '';
$status = 'pendente';

if (!$nome_tarefa || !$data_tarefa) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'erro' => 'Dados incompletos']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO tarefas (nome_tarefa, data, status) VALUES (:nome, :data, :status)");
    $stmt->execute([
        ':nome' => $nome_tarefa,
        ':data' => $data_tarefa,
        ':status' => $status
    ]);
    
    // Verifica se realmente inseriu
    if ($stmt->rowCount() > 0) {
        echo json_encode(['sucesso' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['sucesso' => false, 'erro' => 'Nenhuma linha afetada']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
}
