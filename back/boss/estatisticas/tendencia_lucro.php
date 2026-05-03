<?php
require_once '../../conexao.php';
header('Content-Type: application/json');

try {
    $sql = "SELECT MONTH(v.data_conclusao) as mes, ROUND(AVG((v.valor_venda - v.valor_compra) / v.valor_venda * 100), 2) as margem, SUM(v.valor_venda - v.valor_compra) as lucro_total FROM vendas v WHERE v.status = 'concluido' AND YEAR(v.data_conclusao) = YEAR(CURDATE()) GROUP BY mes ORDER BY mes";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $tendencia = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode([
        'status' => 'success',
        'tendencia' => $tendencia
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'mensagem' => 'Erro ao buscar tendência de lucro',
        'erro' => $e->getMessage()
    ]);
} 
