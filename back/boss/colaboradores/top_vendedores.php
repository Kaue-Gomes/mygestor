<?php
header('Content-Type: application/json');
require_once '../../conexao.php';

$data = json_decode(file_get_contents("php://input"), true);
$periodo = $data['periodo'] ?? '30dias';

// Define o filtro de período
$where = "";
switch ($periodo) {
    case 'hoje':
        $where = "WHERE DATE(v.data_venda) = CURDATE()";
        break;
    case '7dias':
        $where = "WHERE v.data_venda >= CURDATE() - INTERVAL 7 DAY";
        break;
    case '15dias':
        $where = "WHERE v.data_venda >= CURDATE() - INTERVAL 15 DAY";
        break;
    case '30dias':
        $where = "WHERE v.data_venda >= CURDATE() - INTERVAL 30 DAY";
        break;
    case 'ano':
        $where = "WHERE YEAR(v.data_venda) = YEAR(CURDATE())";
        break;
    default:
        echo json_encode(['status' => 'error', 'message' => 'Período inválido']);
        exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            u.nome AS name,
            SUM(v.valor) AS revenue  
        FROM vendas v
        INNER JOIN usuario u ON u.id = v.id_vendedor
        $where
        GROUP BY v.id_vendedor
        ORDER BY revenue DESC  -- Ordena pela receita
        LIMIT 10
    ");
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($result);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Erro ao buscar dados', 'error' => $e->getMessage()]);
}
?>
