<?php
require_once '../../conexao.php';

$data = json_decode(file_get_contents('php://input'), true);
$periodo = isset($data['periodo']) ? $data['periodo'] : '30dias';

try {
    $filtroData = '';
    $hoje = date('Y-m-d');

    switch ($periodo) {
        case 'hoje':
            $inicio = $hoje;
            $groupBy = 'HOUR(data_venda)';
            break;
        case '7dias':
            $inicio = date('Y-m-d', strtotime('-7 days'));
            $groupBy = 'DAY(data_venda)';
            break;
        case '30dias':
            $inicio = date('Y-m-d', strtotime('-30 days'));
            $groupBy = 'DAY(data_venda)';
            break;
        case 'ano':
            $inicio = date('Y-01-01');
            $groupBy = 'MONTH(data_venda)';
            break;
        default: 
            throw new Exception('PerÃ­odo invÃ¡lido');
    }


    $stmt = $pdo->prepare("
        SELECT categoria, COUNT(*) AS quantidade, SUM(valor_venda) AS valor_total
        FROM veiculo
        WHERE status = 'NAO VENDIDO' AND data_cadastro BETWEEN :inicio AND :hoje
        GROUP BY categoria
    ");
    $stmt->execute([':inicio' => $inicio, ':hoje' => $hoje]);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $estoque_total = 0;
    foreach ($resultados as $row) {
        $estoque_total += $row['quantidade'];
    }

    foreach ($resultados as &$row) {
        $percentual = ($estoque_total > 0) ? ($row['quantidade'] / $estoque_total) * 100 : 0;
        $row['percentual'] = round($percentual, 2);
        $row['valor_total_formatado'] = 'R$ ' . number_format($row['valor_total'], 2, ',', '.');
    }

    echo json_encode(['status' => 'success', 'data' => $resultados]);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
