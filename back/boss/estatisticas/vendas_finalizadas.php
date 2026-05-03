<?php
require_once '../../conexao.php';
header('Content-Type: application/json');

try {
    $sql = "SELECT COUNT(*) as total FROM vendas WHERE status = 'concluido'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode([
        'status' => 'success',
        'total' => $row ? (int)$row['total'] : 0
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'mensagem' => 'Erro ao buscar vendas finalizadas',
        'erro' => $e->getMessage()
    ]);
} 
