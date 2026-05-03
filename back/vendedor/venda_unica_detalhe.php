<?php
// venda_unica_detalhe.php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");

require_once '../conexao.php';

// Função para descriptografar o ID
function descriptografarId($idCriptografado) {
    return base64_decode($idCriptografado);
}

// Função para salvar logs
function salvarLog($mensagem) {
    $dataHora = date("Y-m-d H:i:s");
    $logPath = __DIR__ . '/../logs/venda_unica_detalhe.log';
    $entrada = "[$dataHora] $mensagem\n";
    file_put_contents($logPath, $entrada, FILE_APPEND);
}

// Validar parâmetros obrigatórios
if (!isset($_GET['id']) || !isset($_GET['venda_id'])) {
    $erro = 'Parâmetros id e venda_id são obrigatórios';
    salvarLog($erro);
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $erro]);
    exit;
}

$idCriptografado = $_GET['id'];
$vendaId = $_GET['venda_id'];

try {
    $vendedorId = descriptografarId($idCriptografado);
    if (!$vendedorId) {
        throw new Exception("ID do vendedor inválido");
    }

    salvarLog("Requisição recebida - Vendedor ID: $vendedorId, Venda ID: $vendaId");

    $query = "
        SELECT 
            v.id AS venda_id,
            v.data_venda,
            v.valor,
            v.status,
            v.comentario,
            p.id_cartao,
            p.id_financiamento,
            p.pix,
            p.dinheiro,
            c.nome AS cliente_nome,
            c.email AS cliente_email,
            c.numero AS cliente_numero,
            c.cpf AS cliente_cpf,
            c.rg AS cliente_rg,
            c.como_conheceu AS cliente_conheceu,
            ve.modelo AS veiculo_modelo,
            ve.categoria AS veiculo_categoria,
            ve.combustivel AS veiculo_combustivel,
            ve.ano AS veiculo_ano,
            ve.km AS veiculo_km,
            ve.cor AS veiculo_cor,
            ve.foto AS veiculo_foto
        FROM vendas v
        JOIN clientes c ON v.id_cliente = c.id
        JOIN veiculo ve ON v.id_veiculo = ve.id
        LEFT JOIN pagamentos p ON v.id_pagamento = p.id
        WHERE v.id = :venda_id AND v.id_vendedor = :vendedor_id
    ";

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':venda_id', $vendaId, PDO::PARAM_INT);
    $stmt->bindParam(':vendedor_id', $vendedorId, PDO::PARAM_INT);
    $stmt->execute();

    $venda = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$venda) {
        $erro = 'Venda não encontrada ou não pertence ao vendedor';
        salvarLog($erro);
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => $erro]);
        exit;
    }

    $fotoComCaminho = !empty($venda['veiculo_foto']) 
        ? $venda['veiculo_foto'] 
        : null;

    // Buscar dados adicionais de pagamento
    $cartao = null;
    if (!empty($venda['id_cartao'])) {
        $stmtCartao = $pdo->prepare("SELECT valor_total, valor_parcelas, quantidade_vezes FROM cartao WHERE id = :id");
        $stmtCartao->bindParam(':id', $venda['id_cartao'], PDO::PARAM_INT);
        $stmtCartao->execute();
        $cartao = $stmtCartao->fetch(PDO::FETCH_ASSOC);
    }

    $financiamento = null;
    if (!empty($venda['id_financiamento'])) {
        $stmtFinan = $pdo->prepare("SELECT valor_total, valor_parcelas, quantidade_vezes, banco FROM financiamento WHERE id = :id");
        $stmtFinan->bindParam(':id', $venda['id_financiamento'], PDO::PARAM_INT);
        $stmtFinan->execute();
        $financiamento = $stmtFinan->fetch(PDO::FETCH_ASSOC);
    }

    $tipoPagamento = 'Não informado';
    if (!empty($venda['pix'])) {
        $tipoPagamento = 'Pix';
    } elseif (!empty($venda['dinheiro'])) {
        $tipoPagamento = 'Dinheiro';
    } elseif (!empty($venda['id_cartao'])) {
        $tipoPagamento = 'Cartão';
    } elseif (!empty($venda['id_financiamento'])) {
        $tipoPagamento = 'Financiamento';
    }

    $response = [
        'success' => true,
        'data' => [
            [
                'data_venda' => $venda['data_venda'],
                'valor' => $venda['valor'],
                'status' => $venda['status'],
                'comentario' => $venda['comentario'],
                'cliente_nome' => $venda['cliente_nome'],
                'cliente_email' => $venda['cliente_email'],
                'cliente_numero' => $venda['cliente_numero'],
                'cliente_cpf' => $venda['cliente_cpf'],
                'cliente_rg' => $venda['cliente_rg'],
                'cliente_conheceu' => $venda['cliente_conheceu'],
                'veiculo_modelo' => $venda['veiculo_modelo'],
                'veiculo_categoria' => $venda['veiculo_categoria'],
                'veiculo_combustivel' => $venda['veiculo_combustivel'],
                'veiculo_ano' => $venda['veiculo_ano'],
                'veiculo_km' => $venda['veiculo_km'],
                'veiculo_cor' => $venda['veiculo_cor'],
                'veiculo_foto' => $fotoComCaminho,
                'tipo_pagamento' => $tipoPagamento,
                'pagamento' => [
                    'pix' => $venda['pix'] ?? null,
                    'dinheiro' => $venda['dinheiro'] ?? null,
                    'cartao' => $cartao,
                    'financiamento' => $financiamento
                ]
            ]
        ]
    ];

    salvarLog("Venda encontrada e enviada com sucesso - Venda ID: $vendaId, Tipo Pagamento: $tipoPagamento");
    echo json_encode($response);

} catch (PDOException $e) {
    $erro = 'Erro no banco de dados: ' . $e->getMessage();
    salvarLog($erro);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $erro]);
} catch (Exception $e) {
    $erro = 'Erro: ' . $e->getMessage();
    salvarLog($erro);
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $erro]);
}
?>
