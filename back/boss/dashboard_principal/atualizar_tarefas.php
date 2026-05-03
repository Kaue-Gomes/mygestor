<?php
header('Content-Type: application/json');
require_once '../../conexao.php';

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? null;
$status = $data['status'] ?? null;

if (!$id || !$status) {
    http_response_code(400);
    echo json_encode(['erro' => 'Dados inválidos']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE tarefas SET status = :status WHERE id = :id");
    $stmt->execute(['status' => $status, 'id' => $id]);
    echo json_encode(['sucesso' => true]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['erro' => 'Erro ao atualizar status']);
}
