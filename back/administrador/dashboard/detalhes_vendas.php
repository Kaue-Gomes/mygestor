<?php
require_once '../../conexao.php';

// Diretório para logs
$log_dir = '../logs';
if (!is_dir($log_dir)) {
    mkdir($log_dir, 0777, true);
}

// Função para escrever no log
function writeLog($filename, $message) {
    global $log_dir;
    $file = $log_dir . '/' . $filename;
    $date = date('[Y-m-d H:i:s]');
    file_put_contents($file, "$date $message" . PHP_EOL, FILE_APPEND);
}

// Função para salvar o JSON no log
function logJsonResponse($filename, $data) {
    global $log_dir;
    $file = $log_dir . '/' . $filename;
    $date = date('[Y-m-d H:i:s]');
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    file_put_contents($file, "$date " . $json . PHP_EOL, FILE_APPEND);
}

try {
    // Cabeçalhos
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET");
    header("Access-Control-Allow-Headers: Content-Type");
    header('Content-Type: application/json; charset=utf-8');

    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        throw new Exception("Método não permitido");
    }

    // Query no banco - removida a condição WHERE que filtrava por vendedor
    $sql = "SELECT 
                v.data_venda,
                v.id,
                v.valor,
                v.status,
                v.comentario,
                ve.modelo AS veiculo_modelo,
                ve.categoria AS veiculo_categoria,
                ve.combustivel AS veiculo_combustivel,
                ve.foto AS veiculo_foto,
                ve.ano AS veiculo_ano,
                ve.km AS veiculo_km,
                ve.cor AS veiculo_cor,
                c.nome AS cliente_nome,
                c.email AS cliente_email,
                c.rg AS cliente_rg,
                c.cpf AS cliente_cpf,
                c.numero AS cliente_numero,
                c.como_conheceu AS cliente_conheceu,
                u.nome AS vendedor_nome
            FROM vendas v
            INNER JOIN clientes c ON v.id_cliente = c.id
            INNER JOIN veiculo ve ON v.id_veiculo = ve.id
            LEFT JOIN usuario u ON v.id_vendedor = u.id
            ORDER BY v.data_venda DESC
            LIMIT 20";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Adiciona ../ no caminho da foto
    foreach ($vendas as &$venda) {
        if (!empty($venda['veiculo_foto'])) {
            // Usar diretamente o valor do banco de dados sem manipulação de caminho
        }
    }

    $response = [
        'success' => true,
        'data' => $vendas,
        'count' => count($vendas)
    ];

    // Log do JSON de sucesso
    logJsonResponse('response_log.txt', $response);

    http_response_code(200);
    echo json_encode($response, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    $errorResponse = [
        'error' => true,
        'message' => $e->getMessage()
    ];

    // Log do erro e do JSON de erro
    writeLog('error_log.txt', "Erro: " . $e->getMessage());
    logJsonResponse('error_response_log.txt', $errorResponse);

    header('Content-Type: application/json; charset=utf-8');
    http_response_code(400);
    echo json_encode($errorResponse, JSON_UNESCAPED_UNICODE);
}
?>
