<?php
require_once '../../conexao.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['excluir_todas']) && $data['excluir_todas'] === true) {
    $stmt = $pdo->prepare("DELETE FROM tarefas");
    $stmt->execute();
    echo json_encode(['success' => true]);
    exit;
}

if (!empty($data['nome_tarefa'])) {
    $stmt = $pdo->prepare("DELETE FROM tarefas WHERE nome_tarefa = ?");
    $stmt->execute([$data['nome_tarefa']]);
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Requisição inválida']);
