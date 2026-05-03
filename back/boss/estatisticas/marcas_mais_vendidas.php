<?php
require_once '../../conexao.php';
header('Content-Type: application/json');

try {
    $sql = "SELECT ve.marca, COUNT(*) as total FROM vendas v JOIN veiculos ve ON v.id_veiculo = ve.id WHERE v.status = 'concluido' AND YEAR(v.data_conclusao) = YEAR(CURDATE()) GROUP BY ve.marca ORDER BY total DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $marcas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode([
        'status' => 'success',
        'marcas' => $marcas
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'mensagem' => 'Erro ao buscar marcas mais vendidas',
        'erro' => $e->getMessage()
    ]);
} 
