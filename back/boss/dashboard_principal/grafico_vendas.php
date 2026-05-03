<?php
require_once '../../conexao.php';
header('Content-Type: application/json');

function getInterval($periodo) {
    switch ($periodo) {
        case 'hoje':
            return "DATE(data_venda) = CURDATE()";
        case '7dias':
            return "data_venda >= CURDATE() - INTERVAL 7 DAY";
        case 'mes':
            return "MONTH(data_venda) = MONTH(CURDATE()) AND YEAR(data_venda) = YEAR(CURDATE())";
        case 'ano':
            return "YEAR(data_venda) = YEAR(CURDATE())";
        default:
            return "data_venda >= CURDATE() - INTERVAL 7 DAY";
    }
}

function getGroupBy($agrupamento) {
    switch ($agrupamento) {
        case 'mensal':
            return [
                'select' => "DATE_FORMAT(data_venda, '%m/%Y') AS label",
                'group' => "GROUP BY MONTH(data_venda), YEAR(data_venda)",
                'order' => "ORDER BY YEAR(data_venda), MONTH(data_venda)"
            ];
        case 'semanal':
            return [
                'select' => "CONCAT('Semana ', WEEK(data_venda)) AS label",
                'group' => "GROUP BY WEEK(data_venda), YEAR(data_venda)",
                'order' => "ORDER BY YEAR(data_venda), WEEK(data_venda)"
            ];
        case 'diario':
        default:
            return [
                'select' => "DATE_FORMAT(data_venda, '%d/%m') AS label",
                'group' => "GROUP BY DATE(data_venda)",
                'order' => "ORDER BY DATE(data_venda)"
            ];
    }
}

try {
    $periodo = $_GET['periodo'] ?? '7dias';
    $agrupamento = $_GET['agrupamento'] ?? 'diario';

    $where = getInterval($periodo);
    $groupInfo = getGroupBy($agrupamento);

    // VENDAS
    $queryVendas = "
        SELECT {$groupInfo['select']}, SUM(valor) AS total
        FROM vendas
        WHERE $where
        {$groupInfo['group']}
        {$groupInfo['order']}
    ";

    $stmtVendas = $pdo->prepare($queryVendas);
    $stmtVendas->execute();

    $labels = [];
    $valores = [];
    while ($stmtVendas && $row = $stmtVendas->fetch(PDO::FETCH_ASSOC)) {
        $labels[] = $row['label'];
        $valores[] = (float)$row['total'];
    }

    // FORMAS DE PAGAMENTO
    $queryPagto = "
        SELECT
            COALESCE(p.tipo_pagamento, v.tipo_pagamento, 'Não informado') AS forma,
            SUM(v.valor) AS total
        FROM vendas v
        LEFT JOIN pagamento p ON v.id = p.venda_id
        WHERE $where
        GROUP BY COALESCE(p.tipo_pagamento, v.tipo_pagamento, 'Não informado')
    ";

    $stmtPagto = $pdo->prepare($queryPagto);
    $stmtPagto->execute();

    $formas = [
        'Financiado' => 0,
        'Dinheiro' => 0,
        'Cartão' => 0,
        'Pix' => 0
    ];

    while ($stmtPagto && $row = $stmtPagto->fetch(PDO::FETCH_ASSOC)) {
        $forma = $row['forma'];
        if (isset($formas[$forma])) {
            $formas[$forma] = (float)$row['total'];
        }
    }

    echo json_encode([
        'labels' => $labels,
        'valores' => $valores,
        'formas_pagamento' => $formas
    ]);

} catch (PDOException $e) {
    echo json_encode(['erro' => 'Erro: ' . $e->getMessage()]);
}
