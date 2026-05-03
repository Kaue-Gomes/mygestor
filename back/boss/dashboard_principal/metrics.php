<?php
require_once '../../conexao.php'; // $pdo está definido aqui

function getDateRange($periodo) {
    $hoje = date('Y-m-d');
    switch ($periodo) {
        case 'hoje':
            return [$hoje, $hoje];
        case '7dias':
            return [date('Y-m-d', strtotime('-7 days')), $hoje];
        case 'mes':
            return [date('Y-m-01'), $hoje];
        case 'ano':
            return [date('Y-01-01'), $hoje];
        default:
            return [date('Y-m-d', strtotime('-7 days')), $hoje];
    }
}

$periodo = $_GET['periodo'] ?? '7dias';
list($dataInicio, $dataFim) = getDateRange($periodo);

try {
   
    // Receita total
    $stmt = $pdo->prepare("
        SELECT SUM(v.valor) as receita, COUNT(*) as total_vendas
        FROM vendas v
        WHERE DATE(v.data_venda) BETWEEN :inicio AND :fim
    ");
    $stmt->execute([':inicio' => $dataInicio, ':fim' => $dataFim]);
    $venda = $stmt->fetch();

    // Faturamento (lucro)
    $stmt = $pdo->prepare("
        SELECT SUM(v.valor - ve.valor_compra) as faturamento
        FROM vendas v
        JOIN veiculo ve ON ve.id = v.id_veiculo
        WHERE DATE(v.data_venda) BETWEEN :inicio AND :fim
    ");
    $stmt->execute([':inicio' => $dataInicio, ':fim' => $dataFim]);
    $faturamento = $stmt->fetchColumn();

    // Novos usuários (clientes)
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as total_clientes
        FROM clientes
        WHERE DATE(data_cadastro) BETWEEN :inicio AND :fim
    ");
    $stmt->execute([':inicio' => $dataInicio, ':fim' => $dataFim]);
    $clientes = $stmt->fetchColumn();

    // Taxa de conversão
    $taxaConversao = $clientes > 0 ? number_format(($venda['total_vendas'] / $clientes) * 100, 1) : 0;

    echo json_encode([
        'receita' => number_format($venda['receita'], 2, ',', '.'),
        'faturamento' => number_format($faturamento, 2, ',', '.'),
        'clientes' => $clientes,
        'conversao' => $taxaConversao
    ]);
} catch (PDOException $e) {
    echo json_encode(['erro' => $e->getMessage()]);
}
