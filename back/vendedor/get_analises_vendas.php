<?php
require_once '../conexao.php';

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
    $filtro = isset($_GET['filtro']) ? $_GET['filtro'] : 'mes';
    $id_get = isset($_GET['id']) ? $_GET['id'] : '';
    $id = intval(base64_decode($id_get));

    if ($id <= 0) {
        throw new Exception("ID do usuário não foi fornecido ou é inválido. ID recebido: '$id_get' | Decodificado: '$id'");
    }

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

    writeLog('request_log.txt', "Resumo recebido -> Filtro: $filtro | ID base64: $id_get | ID decodificado: $id | IP: {$_SERVER['REMOTE_ADDR']}");

    $sql_vendas = "SELECT COUNT(*) AS total_vendas, 
                          COALESCE(SUM(valor), 0) AS receita_total 
                   FROM vendas 
                   WHERE id_vendedor = :id
                     AND data_venda BETWEEN :data_inicio AND :data_fim";

    $params_vendas = [
        ':id' => $id,
        ':data_inicio' => $data_inicio,
        ':data_fim' => $data_fim
    ];

    $stmt = $pdo->prepare($sql_vendas);
    $stmt->execute($params_vendas);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    $total_vendas = intval($result['total_vendas']);
    $receita_total = floatval($result['receita_total']);

    $periodo = ($filtro == 'ano') ? date('Y') : date('Y-m');

    $sql_meta = "SELECT meta_vendas, meta_receita 
                 FROM metas 
                 WHERE periodo = :periodo 
                   AND id_vendedor = :id 
                 LIMIT 1";

    $params_meta = [
        ':periodo' => $periodo,
        ':id' => $id
    ];

    $stmt_meta = $pdo->prepare($sql_meta);
    $stmt_meta->execute($params_meta);
    $meta_data = $stmt_meta->fetch(PDO::FETCH_ASSOC);

    $meta_vendas = $meta_data ? intval($meta_data['meta_vendas']) : 10;
    $meta_receita = $meta_data ? floatval($meta_data['meta_receita']) : 0.00;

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
        'debug' => [
            'sql_vendas' => $sql_vendas,
            'params_vendas' => $params_vendas,
            'sql_meta' => $sql_meta,
            'params_meta' => $params_meta,
            'data_inicio' => $data_inicio,
            'data_fim' => $data_fim,
            'periodo_meta' => $periodo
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
