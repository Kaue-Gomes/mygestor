<?php
header('Content-Type: application/json');
require_once '../../conexao.php';

// Função para substituir os parâmetros no SQL e gerar uma string legível para log
function buildQueryLog($query, $params) {
    $sql = $query->queryString;
    foreach ($params as $key => $value) {
        if (is_numeric($value)) {
            $replace = $value;
        } else {
            $replace = "'" . addslashes($value) . "'";
        }
        $sql = preg_replace('/'.preg_quote($key, '/').'/', $replace, $sql, 1);
    }
    return $sql;
}

// Função para gravar log
function logSql($message) {
    $logFile = __DIR__ . '/sql_log.txt';
    $date = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$date] $message\n", FILE_APPEND);
}

try {
    $filtro = $_GET['filtro'] ?? 'mes';

    $dataFim = date('Y-m-d');
    switch ($filtro) {
        case '3meses':
            $dataInicio = date('Y-m-d', strtotime('-3 months'));
            break;
        case 'ano':
            $dataInicio = date('Y-01-01');
            break;
        case 'mes':
        default:
            $dataInicio = date('Y-m-01');
            break;
    }

    // 🔹 Gráfico - Quantidade de vendas por mês (sem filtro por vendedor)
    $queryMes = $pdo->prepare("
        SELECT 
            DATE_FORMAT(data_venda, '%M') AS mes,
            COUNT(*) AS total
        FROM vendas
        WHERE data_venda BETWEEN :inicio AND :fim
        GROUP BY MONTH(data_venda)
        ORDER BY MONTH(data_venda)
    ");
    $paramsMes = [
        ':inicio' => $dataInicio,
        ':fim' => $dataFim
    ];
    $queryMes->execute($paramsMes);
    logSql(buildQueryLog($queryMes, $paramsMes));
    $vendasMes = $queryMes->fetchAll(PDO::FETCH_ASSOC);
    $labelsMes = array_map('ucfirst', array_column($vendasMes, 'mes'));
    $dadosMes = array_map('intval', array_column($vendasMes, 'total'));

    // 🔹 Gráfico - Tipo de veículo mais vendido (sem filtro por vendedor)
    $queryTipo = $pdo->prepare("
        SELECT 
            v.tipo AS tipo_veiculo,
            COUNT(*) AS total
        FROM vendas vd
        INNER JOIN veiculo v ON vd.id_veiculo = v.id
        WHERE vd.data_venda BETWEEN :inicio AND :fim
        GROUP BY v.tipo
        ORDER BY total DESC
    ");
    $paramsTipo = [
        ':inicio' => $dataInicio,
        ':fim' => $dataFim
    ];
    $queryTipo->execute($paramsTipo);
    logSql(buildQueryLog($queryTipo, $paramsTipo));
    $vendasTipo = $queryTipo->fetchAll(PDO::FETCH_ASSOC);
    $labelsTipo = array_column($vendasTipo, 'tipo_veiculo');
    $dadosTipo = array_map('intval', array_column($vendasTipo, 'total'));

    // 🔥 Carregar metas gerais (não específicas por vendedor)
    $queryMetas = $pdo->prepare("
        SELECT 
            SUM(meta_vendas) AS meta_vendas, 
            SUM(meta_receita) AS meta_receita 
        FROM metas
    ");
    $queryMetas->execute();
    logSql($queryMetas->queryString);
    $metas = $queryMetas->fetch(PDO::FETCH_ASSOC);

    $metaVendas = $metas ? intval($metas['meta_vendas']) : 100;
    $metaReceita = $metas ? floatval($metas['meta_receita']) : 100000;

    // 🔥 Progresso geral no período (sem filtro por vendedor)
    $queryProgresso = $pdo->prepare("
        SELECT 
            COUNT(*) AS vendas_atuais, 
            COALESCE(SUM(valor), 0) AS receita_atual
        FROM vendas
        WHERE data_venda BETWEEN :inicio AND :fim
    ");
    $paramsProgresso = [
        ':inicio' => $dataInicio,
        ':fim' => $dataFim
    ];
    $queryProgresso->execute($paramsProgresso);
    logSql(buildQueryLog($queryProgresso, $paramsProgresso));
    $progresso = $queryProgresso->fetch(PDO::FETCH_ASSOC);

    $vendasAtuais = intval($progresso['vendas_atuais']);
    $receitaAtual = floatval($progresso['receita_atual']);

    // 🔹 Calcular percentual de metas
    $percentualMetaVendas = $metaVendas > 0 ? round(($vendasAtuais / $metaVendas) * 100) : 0;
    $percentualMetaReceita = $metaReceita > 0 ? round(($receitaAtual / $metaReceita) * 100) : 0;

    // 🔥 Ranking dos 3 melhores vendedores (Geral)
    $queryRanking = $pdo->prepare("
        SELECT 
            u.nome,
            COUNT(v.id) AS total_vendas,
            COALESCE(SUM(v.valor), 0) AS receita_total
        FROM vendas v
        INNER JOIN usuario u ON v.id_vendedor = u.id
        WHERE v.data_venda BETWEEN :inicio AND :fim
        GROUP BY v.id_vendedor
        ORDER BY total_vendas DESC
        
    ");
    $paramsRanking = [
        ':inicio' => $dataInicio,
        ':fim' => $dataFim
    ];
    $queryRanking->execute($paramsRanking);
    logSql(buildQueryLog($queryRanking, $paramsRanking));
    $ranking = $queryRanking->fetchAll(PDO::FETCH_ASSOC);

    // 🔥 Consulta de vendas detalhadas (sem filtro por vendedor)
    $queryVendas = $pdo->prepare("
        SELECT 
            v.data_venda,
            v.valor,
            v.status,
            c.nome AS cliente_nome,
            c.email AS cliente_email,
            ve.modelo AS veiculo_modelo,
            ve.categoria,
            ve.combustivel,
            u.nome AS vendedor_nome
        FROM vendas v
        INNER JOIN clientes c ON v.id_cliente = c.id
        INNER JOIN veiculo ve ON v.id_veiculo = ve.id
        LEFT JOIN usuario u ON v.id_vendedor = u.id
        ORDER BY v.data_venda DESC
        LIMIT 20
    ");
    $queryVendas->execute();
    logSql($queryVendas->queryString);
    $vendas = $queryVendas->fetchAll(PDO::FETCH_ASSOC);

    // Resumo para o dashboard
    $resumo = [
        'total_vendas' => $vendasAtuais,
        'receita_total' => $receitaAtual,
        'meta_vendas' => $metaVendas,
        'porcentagem_meta_vendas' => $percentualMetaVendas,
        'porcentagem_meta_receita' => $percentualMetaReceita
    ];

    echo json_encode([
        'vendasPorMes' => [
            'labels' => $labelsMes,
            'dados' => $dadosMes
        ],
        'vendasPorTipo' => [
            'labels' => $labelsTipo,
            'dados' => $dadosTipo
        ],
        'metas' => [
            'meta_vendas' => $metaVendas,
            'meta_receita' => $metaReceita,
            'vendas_atuais' => $vendasAtuais,
            'receita_atual' => $receitaAtual,
            'porcentagem_meta_vendas' => $percentualMetaVendas,
            'porcentagem_meta_receita' => $percentualMetaReceita
        ],
        'resumo' => $resumo,
        'ranking' => $ranking,
        'vendas' => $vendas
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>
