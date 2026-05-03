<?php
require_once '../../conexao.php'; 

// Obtenha o período
$data = json_decode(file_get_contents("php://input"), true);
$periodo = $data['periodo'] ?? '30dias';

$where = "";
switch ($periodo) {
    case 'hoje':
        $where = "WHERE DATE(data_venda) = CURDATE()";
        break;
    case '7dias':
        $where = "WHERE data_venda >= CURDATE() - INTERVAL 7 DAY";
        break;
    case '30dias':
        $where = "WHERE data_venda >= CURDATE() - INTERVAL 30 DAY";
        break;
    case 'ano':
        $where = "WHERE YEAR(data_venda) = YEAR(CURDATE())";
        break;
    default:
        echo json_encode(['status' => 'error', 'message' => 'Período inválido']);
        exit;
}

// Total de colaboradores
$totalColaboradores = $pdo->query("SELECT COUNT(*) FROM usuario")->fetchColumn();

// Vendas realizadas
$vendasRealizadas = $pdo->query("SELECT COUNT(*) FROM vendas $where")->fetchColumn();

// Receita gerada
$receita = $pdo->query("SELECT SUM(valor) FROM vendas $where")->fetchColumn();
$receita = $receita ?? 0;

// Vendas por colaborador
$vendasPorColaborador = $totalColaboradores > 0 ? round($vendasRealizadas / $totalColaboradores, 1) : 0;

echo json_encode([
    'status' => 'success',
    'colaboradores' => $totalColaboradores,
    'vendas' => $vendasRealizadas,
    'receita' => $receita,
    'media' => $vendasPorColaborador
]);
?>
