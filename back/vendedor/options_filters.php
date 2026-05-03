<?php
require_once '../conexao.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Ajuste conforme necessário

try {
    $marcas = $pdo->query("SELECT DISTINCT marca FROM veiculo ORDER BY marca ASC")->fetchAll(PDO::FETCH_COLUMN);
    $anos = $pdo->query("SELECT DISTINCT ano FROM veiculo ORDER BY ano DESC")->fetchAll(PDO::FETCH_COLUMN);

    echo json_encode([
        'status' => 'success',
        'marcas' => $marcas,
        'anos' => $anos
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Erro ao buscar filtros: ' . $e->getMessage()
    ]);
}
