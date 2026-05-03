<?php
header('Content-Type: application/json');
require_once '../../conexao.php';

try {
    $data = json_decode(file_get_contents('php://input'), true);
    $periodo = $data['periodo'] ?? '30dias';

    // Filtro de período
    switch ($periodo) {
        case 'hoje':
            $where = "AND DATE(v.data_venda) = CURDATE()";
            $periodo_texto = "hoje";
            break;
        case '7dias':
            $where = "AND v.data_venda >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            $periodo_texto = "nos últimos 7 dias";
            break;
        case '30dias':
            $where = "AND v.data_venda >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
            $periodo_texto = "nos últimos 30 dias";
            break;
        case 'ano':
            $where = "AND YEAR(v.data_venda) = YEAR(CURDATE())";
            $periodo_texto = "neste ano";
            break;
        default:
            $where = "";
            $periodo_texto = "";
    }

    // 🔢 1. Top Performer
    $sql = "
    SELECT u.id, u.nome,
           COUNT(v.id) AS vendas,
           SUM(v.valor) AS revenue,
           TIMESTAMPDIFF(YEAR, u.tempo_empresa, CURDATE()) AS years
    FROM usuario u
    JOIN vendas v ON v.id_vendedor = u.id
    WHERE 1=1 $where
    GROUP BY u.id
    ORDER BY vendas DESC
    LIMIT 1";
    $top = $pdo->query($sql)->fetch(PDO::FETCH_ASSOC);

    // 👴 2. Colaborador Sênior
    $where_senior = str_replace("v.", "v2.", $where);
    $sql = "
    SELECT u.id, u.nome,
           TIMESTAMPDIFF(YEAR, u.tempo_empresa, CURDATE()) AS tenure_years,
           (
             SELECT COUNT(*)
             FROM vendas v2
             WHERE v2.id_vendedor = u.id
             $where_senior
           ) AS vendas
    FROM usuario u
    ORDER BY u.tempo_empresa ASC
    LIMIT 1";
    $senior = $pdo->query($sql)->fetch(PDO::FETCH_ASSOC);

    // 💰 3. Maior Ticket Médio
    $sql = "
    SELECT u.id, u.nome,
           AVG(v.valor) AS avg_ticket
    FROM usuario u
    JOIN vendas v ON v.id_vendedor = u.id
    WHERE 1=1 $where
    GROUP BY u.id
    ORDER BY avg_ticket DESC
    LIMIT 1";
    $ticket = $pdo->query($sql)->fetch(PDO::FETCH_ASSOC);

    // 📈 4. Maior Crescimento
    $interval = '';
    switch($periodo) {
        case '7dias':
            $interval = '7 DAY';
            break;
        case '30dias':
            $interval = '30 DAY';
            break;
        case 'ano':
            $interval = '1 YEAR';
            break;
        case 'hoje':
            $interval = '1 DAY';
            break;
        default:
            $interval = '30 DAY';
            break;
    }

    $sqlGrowth = "
    SELECT curr.id, curr.nome, curr.cnt as cnt_curr, COALESCE(prev.cnt, 0) as cnt_prev
    FROM (
        SELECT u.id, u.nome, COUNT(*) as cnt
        FROM vendas v
        JOIN usuario u ON u.id = v.id_vendedor
        WHERE v.data_venda >= DATE_SUB(CURDATE(), INTERVAL $interval)
        GROUP BY u.id
    ) AS curr
    LEFT JOIN (
        SELECT u.id, COUNT(*) as cnt
        FROM vendas v
        JOIN usuario u ON u.id = v.id_vendedor
        WHERE v.data_venda BETWEEN DATE_SUB(CURDATE(), INTERVAL 2 * $interval) AND DATE_SUB(CURDATE(), INTERVAL $interval)
        GROUP BY u.id
    ) AS prev ON curr.id = prev.id
    ORDER BY (curr.cnt - COALESCE(prev.cnt, 0)) DESC
    LIMIT 1";
    $growth = $pdo->query($sqlGrowth)->fetch(PDO::FETCH_ASSOC);

    // 🧑‍💼 5. Novos Colaboradores
    $sqlNewHires = "
    SELECT tipo, COUNT(*) as total
    FROM (
        SELECT 'usuario' AS tipo, tempo_empresa FROM usuario
        UNION ALL
        SELECT 'administrador' AS tipo, tempo_empresa FROM administrador
    ) AS all_users
    WHERE tempo_empresa >= DATE_SUB(CURDATE(), INTERVAL $interval)
    GROUP BY tipo
    ";

    $newHires = $pdo->query($sqlNewHires)->fetchAll(PDO::FETCH_ASSOC);

    $total_new = 0;
    $breakdown_parts = [
        'usuario' => 0,
        'administrador' => 0
    ];

    foreach ($newHires as $hire) {
        $tipo = $hire['tipo'];
        $qtd = (int)$hire['total'];
        $total_new += $qtd;
        $breakdown_parts[$tipo] = $qtd;
    }

    $breakdown_text = [];
    if ($breakdown_parts['usuario'])        $breakdown_text[] = "{$breakdown_parts['usuario']} vendedores";
    if ($breakdown_parts['administrador'])  $breakdown_text[] = "{$breakdown_parts['administrador']} admin";

    $breakdown_final = count($breakdown_text) ? implode(', ', $breakdown_text) : 'Nenhum colaborador novo';

    // 🧮 6. Tempo Médio de Venda + Meta dinâmica
    $metaStmt = $pdo->query("SELECT tempo_medio_estoque FROM metas LIMIT 1");
    $meta = $metaStmt->fetchColumn();

    if ($meta === false || !is_numeric(trim($meta))) {
        $meta = 10;
    } else {
        $meta = (float) trim($meta);
    }


    $sql = "
    SELECT 
        AVG(DATEDIFF(ve.data_cadastro, v.data_venda)) AS avg_days
    FROM vendas v
    JOIN veiculo ve ON v.id_veiculo = ve.id
    WHERE 1=1 $where";
    $sale = $pdo->query($sql)->fetch(PDO::FETCH_ASSOC);

    // Calcular tendência separadamente para evitar problemas
    $sql_trend = "
    SELECT AVG(DATEDIFF(ve2.data_cadastro, v2.data_venda)) AS avg_days_prev
    FROM vendas v2
    JOIN veiculo ve2 ON v2.id_veiculo = ve2.id
    WHERE DATE(v2.data_venda) < DATE_SUB(CURDATE(), INTERVAL $interval)";
    $sale_trend = $pdo->query($sql_trend)->fetch(PDO::FETCH_ASSOC);
    
    $trend_diff = ($sale['avg_days'] ?? 0) - ($sale_trend['avg_days_prev'] ?? 0);

    // 📆 Divisor para vendas por mês
    $months_divisor = 1;
    switch ($periodo) {
        case 'hoje':
            $months_divisor = 1 / 30;
            break;
        case '7dias':
            $months_divisor = 7 / 30;
            break;
        case '30dias':
            $months_divisor = 1;
            break;
        case 'ano':
            $months_divisor = 12;
            break;
        default:
            $months_divisor = 1;
            break;
    }

    // ✅ RESPOSTA FINAL
    $response = [
        'top' => [
            'name' => $top['nome'] ?? 'N/A',
            'sales' => (int)($top['vendas'] ?? 0),
            'periodo_texto' => $periodo_texto,
            'revenue' => (float)($top['revenue'] ?? 0),
            'tenure_str' => ($top['years'] ?? 0) . " anos",
            'pct' => min(100, (($top['vendas'] ?? 0) / 50 * 100))
        ],
        'senior' => [
            'name' => $senior['nome'] ?? 'N/A',
            'tenure_str' => ($senior['tenure_years'] ?? 0) . " anos",
            'sales_per_month' => round(($senior['vendas'] ?? 0) / max(0.01, $months_divisor)),
            'pct' => 88
        ],
        'ticket_avg' => [
            'name' => $ticket['nome'] ?? 'N/A',
            'value' => round($ticket['avg_ticket'] ?? 0, 2),
            'pct' => 92,
            'meta' => ''
        ],
        'growth' => [
            'name' => $growth['nome'] ?? 'N/A',
            'from' => $growth['cnt_prev'] ?? 0,
            'to' => $growth['cnt_curr'] ?? 0,
            'pct_increase' => isset($growth['cnt_prev']) && $growth['cnt_prev'] ?
                             round((($growth['cnt_curr'] - $growth['cnt_prev']) / $growth['cnt_prev']) * 100) :
                             100
        ],
        'new_hires' => [
            'count' => $total_new,
            'breakdown' => $breakdown_final,
            'pct' => min(100, ($total_new / 10) * 100)
        ],
        'sale_time' => [
            'avg_days' => round($sale['avg_days'] ?? 0, 1),
            'trend_text' => (($trend_diff) < 0 ? '' : '+') . round($trend_diff, 1) . ' dias vs anterior',
            'trend_icon' => ($trend_diff) < 0 ? '<i class="fas fa-arrow-down me-1"></i>' : '<i class="fas fa-arrow-up me-1"></i>',
            'pct' => min(100, ($meta / max(1, round($sale['avg_days'] ?? 1, 1))) * 100),
            'meta' => "Meta: ≤ {$meta} dias"
        ]
    ];

    echo json_encode($response);

} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'error' => true,
        'message' => 'Erro no banco de dados: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'error' => true,
        'message' => 'Erro geral: ' . $e->getMessage()
    ]);
}
