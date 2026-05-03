<?php
require_once '../../conexao.php';
header('Content-Type: application/json');

try {
    $sql = "SELECT ve.marca, COUNT(*) as total_vendas, SUM(v.valor_venda) as valor_total FROM vendas v JOIN veiculos ve ON v.id_veiculo = ve.id WHERE v.status = 'concluido' AND YEAR(v.data_conclusao) = YEAR(CURDATE()) GROUP BY ve.marca ORDER BY total_vendas DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode([
        'status' => 'success',
        'categorias' => $categorias
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'mensagem' => 'Erro ao buscar análise por categoria',
        'erro' => $e->getMessage()
    ]);
} 
