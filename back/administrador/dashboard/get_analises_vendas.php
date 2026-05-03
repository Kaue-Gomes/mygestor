<?php
require_once '../../conexao.php';

// Pasta de logs
$log_dir = '../logs';
if (!is_dir($log_dir)) {
    mkdir($log_dir, 0777, true);
}

function writeLog($filename, $message) {
    global $log_dir;
    $file = $log_dir . '/' . $filename;
    $date = date('[Y-m-d H:i:s]');
    file_put_contents($file, "$date $message" . PHP_EOL, FILE_APPEND);
}

try {
    // Get filter parameter
    $filtro = isset($_GET['filtro']) ? $_GET['filtro'] : 'mes';
    
    // Calculate date ranges based on filter
    $data_fim = date('Y-m-d');
    if ($filtro == 'mes') {
        $data_inicio = date('Y-m-01');
    } elseif ($filtro == '3meses') {
        $data_inicio = date('Y-m-d', strtotime('-3 months'));
    } elseif ($filtro == 'ano') {
        $data_inicio = date('Y-01-01');
    } else {
        throw new Exception("Filtro inválido recebido: '$filtro'");
    }

    writeLog('request_log.txt', "Resumo recebido -> Filtro: $filtro | IP: {$_SERVER['REMOTE_ADDR']}");

    // Query to get sales summary (without vendor filter)
    $sql_vendas = "SELECT COUNT(*) AS total_vendas, 
                          COALESCE(SUM(valor), 0) AS receita_total 
                   FROM vendas 
                   WHERE data_venda BETWEEN :data_inicio AND :data_fim";

    $params_vendas = [
        ':data_inicio' => $data_inicio,
        ':data_fim' => $data_fim
    ];

    $stmt = $pdo->prepare($sql_vendas);
    $stmt->execute($params_vendas);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    $total_vendas = intval($result['total_vendas']);
    $receita_total = floatval($result['receita_total']);

    $periodo = ($filtro == 'ano') ? date('Y') : date('Y-m');

    // Query to get general goals (not vendor-specific)
    $sql_meta = "SELECT SUM(meta_vendas) AS meta_vendas, 
                        SUM(meta_receita) AS meta_receita 
                 FROM metas 
                 WHERE periodo = :periodo";

    $params_meta = [
        ':periodo' => $periodo
    ];

    $stmt_meta = $pdo->prepare($sql_meta);
    $stmt_meta->execute($params_meta);
    $meta_data = $stmt_meta->fetch(PDO::FETCH_ASSOC);

    $meta_vendas = $meta_data ? intval($meta_data['meta_vendas']) : ($total_vendas + 10);
    $meta_receita = $meta_data ? floatval($meta_data['meta_receita']) : ($receita_total + 10000);

    $porcentagem_meta_vendas = ($meta_vendas > 0) ? round(($total_vendas / $meta_vendas) * 100) : 0;
    $porcentagem_meta_receita = ($meta_receita > 0) ? round(($receita_total / $meta_receita) * 100) : 0;

    $response = [
        'resumo' => [
            'total_vendas' => $total_vendas,
            'receita_total' => number_format($receita_total, 2, ',', '.'),
            'meta_vendas' => $meta_vendas,
            'meta_receita' => number_format($meta_receita, 2, ',', '.'),
            'porcentagem_meta_vendas' => $porcentagem_meta_vendas,
            'porcentagem_meta_receita' => $porcentagem_meta_receita,
        ],
        'periodo' => [
            'data_inicio' => $data_inicio,
            'data_fim' => $data_fim
        ]
    ];

    header('Content-Type: application/json');
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    writeLog('response_log.txt', json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

} catch (Exception $e) {
    writeLog('error_log.txt', $e->getMessage());
    http_response_code(400);
    echo json_encode([
        'error' => true,
        'message' => $e->getMessage()
    ]);
}
