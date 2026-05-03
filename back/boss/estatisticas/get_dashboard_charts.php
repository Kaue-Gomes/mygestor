<?php
header('Content-Type: application/json');
require_once '../../conexao.php';

// Definindo a função formatLabel antes de ser usada
function formatLabel($value, $periodo) {
    switch ($periodo) {
        case 'hoje': return date('H:i', mktime($value, 0, 0));
        case '7dias': return date('d/m', strtotime("-$value days"));
        case '30dias': return date('d/m', strtotime("-$value days"));
        case 'ano': return strftime('%b', mktime(0, 0, 0, $value, 1));
        default: return $value;
    }
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    $periodo = $input['periodo'] ?? '30dias';
    $inventoryGroup = $input['inventory_group'] ?? 'marca'; // padrão: marca
    $hoje = date('Y-m-d');
    $inicio = '';
    $groupBy = '';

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
            throw new Exception('Período inválido');
    }

    // 👉 Tendência de vendas e receita
    $stmt = $pdo->prepare("
        SELECT {$groupBy} AS periodo,
               COUNT(*) AS total_vendas,
               SUM(valor) AS total_receita
        FROM vendas
        WHERE data_venda BETWEEN :inicio AND :hoje
        GROUP BY periodo
        ORDER BY periodo
    ");
    $stmt->execute([':inicio' => $inicio, ':hoje' => $hoje]);
    
    $vendasData = [];
    $receitaData = [];
    $labels = [];
    
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $labels[] = formatLabel($row['periodo'], $periodo);
        $vendasData[] = (int)$row['total_vendas'];
        $receitaData[] = (float)$row['total_receita'];
    }

    // 👉 Distribuição por segmento (categoria)
    $stmt = $pdo->prepare("
        SELECT ve.categoria, COUNT(*) AS qtd
        FROM vendas v
        JOIN veiculo ve ON v.id_veiculo = ve.id
        WHERE v.data_venda BETWEEN :inicio AND :hoje
        GROUP BY ve.categoria
    ");
    $stmt->execute([':inicio' => $inicio, ':hoje' => $hoje]);
    $segmentos = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    // 👉 Marcas mais vendidas
    $stmt = $pdo->prepare("
        SELECT ve.marca, COUNT(*) AS qtd
        FROM vendas v
        JOIN veiculo ve ON v.id_veiculo = ve.id
        WHERE v.data_venda BETWEEN :inicio AND :hoje
        GROUP BY ve.marca
        ORDER BY qtd DESC
        LIMIT 7
    ");
    $stmt->execute([':inicio' => $inicio, ':hoje' => $hoje]);
    $marcasQtd = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    // 👉 Tempo médio em estoque agrupado dinamicamente
    $inventoryField = 've.marca';
    if ($inventoryGroup === 'segmento') {
        $inventoryField = 've.tipo';
    } else if ($inventoryGroup === 'modelo') {
        $inventoryField = 've.modelo';
    }
    $stmt = $pdo->prepare("
        SELECT {$inventoryField} as agrupador,
               COALESCE(AVG(DATEDIFF(ve.data_cadastro,  v.data_venda)), 0) AS tempo_medio
        FROM vendas v
        JOIN veiculo ve ON v.id_veiculo = ve.id
        WHERE v.data_venda BETWEEN :inicio AND :hoje
        GROUP BY agrupador
        ORDER BY tempo_medio DESC
        LIMIT 5
    ");
    $stmt->execute([':inicio' => $inicio, ':hoje' => $hoje]);
    $tempoEstoque = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    echo json_encode([
        'trend_labels' => $labels,
        'trend_vendas' => $vendasData,
        'trend_receita' => $receitaData,
        'segment_labels' => array_keys($segmentos),
        'segment_data' => array_values($segmentos),
        'brand_labels' => array_keys($marcasQtd),
        'brand_data' => array_values($marcasQtd),
        'inventory_labels' => array_keys($tempoEstoque),
        'inventory_data' => array_values($tempoEstoque),
        'periodo_selecionado' => $periodo
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['erro' => $e->getMessage()]);
}
