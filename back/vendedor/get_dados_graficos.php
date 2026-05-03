<?php
header('Content-Type: application/json');
require_once '../conexao.php';

// Função para descriptografar o ID
function descriptografarId($idCriptografado) {
    return base64_decode($idCriptografado);
}

// Função para substituir os parâmetros no SQL e gerar uma string legível para log
function buildQueryLog($query, $params) {
    $sql = $query->queryString;
    foreach ($params as $key => $value) {
        if (is_numeric($value)) {
            $replace = $value;
        } else {
            // Adiciona aspas simples e escapa caracteres especiais para strings
            $replace = "'" . addslashes($value) . "'";
        }
        // Substitui o parâmetro pelo valor real (usa preg_quote para escapar caracteres especiais)
        $sql = preg_replace('/'.preg_quote($key, '/').'/', $replace, $sql, 1);
    }
    return $sql;
}

// Função para gravar log
function logSql($message) {
    $logFile = __DIR__ . '/sql_log.txt'; // Log no mesmo diretório do script
    $date = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$date] $message\n", FILE_APPEND);
}

try {
    $idCriptografado = $_GET['id'] ?? null;
    $filtro = $_GET['filtro'] ?? 'mes';

    if (!$idCriptografado) {
        throw new Exception('ID do usuário não fornecido');
    }

    // Descriptografa o ID
    $idUsuario = descriptografarId($idCriptografado);
    if (!$idUsuario) {
        throw new Exception('Falha ao descriptografar ID do usuário');
    }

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

    // 🔹 Gráfico - Quantidade de vendas por mês
    $queryMes = $pdo->prepare("
        SELECT 
            DATE_FORMAT(data_venda, '%M') AS mes,
            COUNT(*) AS total
        FROM vendas
        WHERE id_vendedor = :id
        AND data_venda BETWEEN :inicio AND :fim
        GROUP BY MONTH(data_venda)
        ORDER BY MONTH(data_venda)
    ");
    $paramsMes = [
        ':id' => $idUsuario,
        ':inicio' => $dataInicio,
        ':fim' => $dataFim
    ];
    $queryMes->execute($paramsMes);
    logSql(buildQueryLog($queryMes, $paramsMes));
    $vendasMes = $queryMes->fetchAll(PDO::FETCH_ASSOC);
    $labelsMes = array_map('ucfirst', array_column($vendasMes, 'mes'));
    $dadosMes = array_map('intval', array_column($vendasMes, 'total'));

    // 🔹 Gráfico - Tipo de veículo mais vendido
    $queryTipo = $pdo->prepare("
        SELECT 
            v.tipo AS tipo_veiculo,
            COUNT(*) AS total
        FROM vendas vd
        INNER JOIN veiculo v ON vd.id_veiculo = v.id
        WHERE vd.id_vendedor = :id
        AND vd.data_venda BETWEEN :inicio AND :fim
        GROUP BY v.tipo
        ORDER BY total DESC
    ");
    $paramsTipo = [
        ':id' => $idUsuario,
        ':inicio' => $dataInicio,
        ':fim' => $dataFim
    ];
    $queryTipo->execute($paramsTipo);
    logSql(buildQueryLog($queryTipo, $paramsTipo));
    $vendasTipo = $queryTipo->fetchAll(PDO::FETCH_ASSOC);
    $labelsTipo = array_column($vendasTipo, 'tipo_veiculo');
    $dadosTipo = array_map('intval', array_column($vendasTipo, 'total'));

    // 🔥 Carregar metas da tabela metas (sem parâmetros)
    $queryMetas = $pdo->prepare("
        SELECT 
            meta_vendas, 
            meta_receita 
        FROM metas
        LIMIT 1
    ");
    $queryMetas->execute();
    logSql($queryMetas->queryString);
    $metas = $queryMetas->fetch(PDO::FETCH_ASSOC);

    if (!$metas) {
        throw new Exception('Metas não cadastradas para este vendedor');
    }

    $metaVendas = intval($metas['meta_vendas']);
    $metaReceita = floatval($metas['meta_receita']);

    // 🔥 Progresso do vendedor no período
    $queryProgresso = $pdo->prepare("
        SELECT 
            COUNT(*) AS vendas_atuais, 
            COALESCE(SUM(valor), 0) AS receita_atual
        FROM vendas
        WHERE id_vendedor = :id
        AND data_venda BETWEEN :inicio AND :fim
    ");
    $paramsProgresso = [
        ':id' => $idUsuario,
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
        LIMIT 3
    ");
    $paramsRanking = [
        ':inicio' => $dataInicio,
        ':fim' => $dataFim
    ];
    $queryRanking->execute($paramsRanking);
    logSql(buildQueryLog($queryRanking, $paramsRanking));
    $ranking = $queryRanking->fetchAll(PDO::FETCH_ASSOC);

    // 🔥 Consulta de vendas detalhadas
    $queryVendas = $pdo->prepare("
        SELECT 
            v.data_venda,
            v.valor,
            v.status,
            c.nome AS cliente_nome,
            c.email AS cliente_email,
            ve.modelo AS veiculo_modelo,
            ve.categoria,
            ve.combustivel
        FROM vendas v
        INNER JOIN usuario c ON v.id_cliente = c.id
        INNER JOIN veiculo ve ON v.id_veiculo = ve.id
        WHERE v.id_vendedor = :id
        ORDER BY v.data_venda DESC
    ");
    $paramsVendas = [':id' => $idUsuario];
    $queryVendas->execute($paramsVendas);
    logSql(buildQueryLog($queryVendas, $paramsVendas));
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
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>
