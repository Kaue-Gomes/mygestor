<?php
header('Content-Type: application/json');

// Conexão com o banco
require_once '../conexao.php'; // ajuste o caminho conforme necessário

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'ID da venda inválido']);
    exit;
}

$vendaId = (int) $_GET['id'];

try {
    // Buscar os dados da venda com informações do cliente e veículo
    $stmt = $pdo->prepare("
        SELECT 
            v.id, v.data_venda, v.valor, v.status,
            c.nome AS cliente_nome,
            ve.modelo AS veiculo_modelo,
            p.id AS pagamento_id,
            p.dinheiro, p.pix, p.id_cartao, v.id_pagamento, p.id_financiamento
        FROM vendas v
        INNER JOIN clientes c ON v.id_cliente = c.id
        INNER JOIN veiculo ve ON v.id_veiculo = ve.id
        INNER JOIN pagamentos p ON v.id_pagamento = p.id
        WHERE v.id = :id
    ");
    $stmt->execute(['id' => $vendaId]);
    $venda = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$venda) {
        echo json_encode(['status' => 'error', 'message' => 'Venda não encontrada']);
        exit;
    }

    // Determinar o tipo de pagamento
    $tipoPagamento = 'Desconhecido';

    if (!is_null($venda['dinheiro']) && $venda['dinheiro'] == 1) {
        $tipoPagamento = 'Dinheiro';
    } elseif (!is_null($venda['pix']) && $venda['pix'] == 1) {
        $tipoPagamento = 'Pix';
    } elseif (!is_null($venda['id_cartao'])) {
        // Cartão de crédito
        $stmtCartao = $pdo->prepare("
            SELECT quantidade_vezes, valor_total, valor_parcelas
            FROM cartao
            WHERE id = :id
        ");
        $stmtCartao->execute(['id' => $venda['id_cartao']]);
        $cartao = $stmtCartao->fetch(PDO::FETCH_ASSOC);

        if ($cartao) {
            $tipoPagamento = 'Cartão';
            $venda['quantidade_vezes'] = $cartao['quantidade_vezes'];
            $venda['valor_total'] = $cartao['valor_total'];
            $venda['valor_parcelas'] = $cartao['valor_parcelas'];
        }
    } elseif (!is_null($venda['id_financiamento'])) {
        // Financiamento
        $stmtFinanciamento = $pdo->prepare("
            SELECT banco, quantidade_vezes, valor_total, valor_parcelas
            FROM financiamento
            WHERE id = :id
        ");
        $stmtFinanciamento->execute(['id' => $venda['id_financiamento']]);
        $financiamento = $stmtFinanciamento->fetch(PDO::FETCH_ASSOC);

        if ($financiamento) {
            $tipoPagamento = 'Financiamento';
            $venda['banco'] = $financiamento['banco'];
            $venda['quantidade_vezes'] = $financiamento['quantidade_vezes'];
            $venda['valor_total'] = $financiamento['valor_total'];
            $venda['valor_parcelas'] = $financiamento['valor_parcelas'];
        }
    }

    $venda['tipo_pagamento'] = $tipoPagamento;

    echo json_encode(['status' => 'success', 'venda' => $venda]);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
}
