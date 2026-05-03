<?php
header('Content-Type: application/json');
require_once '../conexao.php';

function registrar_log($mensagem) {
    $dataHora = date('Y-m-d H:i:s');
    $linha = "[$dataHora] $mensagem" . PHP_EOL;
    $arquivoLog = __DIR__ . '/../logs/atividades.log';

    // Cria o diretório se não existir
    if (!is_dir(dirname($arquivoLog))) {
        mkdir(dirname($arquivoLog), 0755, true);
    }

    file_put_contents($arquivoLog, $linha, FILE_APPEND);
}

// Aceita apenas GET ou POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'GET') {
    registrar_log('Requisição inválida recebida: ' . $_SERVER['REQUEST_METHOD']);
    echo json_encode([
        'status' => 'error',
        'mensagem' => 'Requisição inválida. Apenas GET ou POST são permitidos.'
    ]);
    exit;
}

// Filtra o ID com base no método
$input_type = $_SERVER['REQUEST_METHOD'] === 'POST' ? INPUT_POST : INPUT_GET;
$id = filter_input($input_type, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    registrar_log('ID inválido recebido: ' . json_encode($_REQUEST));
    echo json_encode([
        'status' => 'error',
        'mensagem' => 'ID inválido ou ausente.'
    ]);
    exit;
}

try {
    registrar_log("Consulta solicitada para ID: $id via {$_SERVER['REQUEST_METHOD']}");

    $stmt = $pdo->prepare("
        SELECT 
            id,
            modelo,
            tipo,
            marca,
            categoria,
            foto,
            km,
            valor_compra,
            valor_venda,
            comentario,
            ano,
            cor,
            placa,
            combustivel,
            status
        FROM veiculo
        WHERE id = :id
    ");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        registrar_log("Veículo com ID $id não encontrado.");
        echo json_encode([
            'status' => 'error',
            'mensagem' => 'Veículo não encontrado.'
        ]);
        exit;
    }

    $veiculo = $stmt->fetch(PDO::FETCH_ASSOC);

    // Formatação
   // Converte para float valores que vêm como "21.000,00"
$valorCompra = isset($veiculo['valor_compra']) ? (float) str_replace(',', '.', str_replace('.', '', $veiculo['valor_compra'])) : 0;
$valorVenda  = isset($veiculo['valor_venda'])  ? (float) str_replace(',', '.', str_replace('.', '', $veiculo['valor_venda']))  : 0;

// Agora sim pode formatar corretamente
$veiculo['valor_compra_formatado'] = number_format($valorCompra, 2, ',', '.');
$veiculo['valor_venda_formatado']  = number_format($valorVenda, 2, ',', '.');

        // Usar diretamente o valor do banco de dados sem manipulação de caminho

    registrar_log("Dados retornados com sucesso para o veículo ID: $id");

    echo json_encode([
        'status' => 'success',
        'veiculo' => $veiculo
    ]);

} catch (PDOException $e) {
    registrar_log("Erro ao buscar dados do veículo ID $id: " . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'mensagem' => 'Erro ao buscar dados do veículo.',
        'detalhe' => $e->getMessage()
    ]);
}
