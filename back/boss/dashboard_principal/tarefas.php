<?php
header('Content-Type: application/json');
require_once '../../conexao.php';

try {
    $stmt = $pdo->query("SELECT id, nome_tarefa, data, status FROM tarefas ORDER BY data ASC");
    $tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($tarefas);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['erro' => 'Erro ao buscar tarefas']);
}
