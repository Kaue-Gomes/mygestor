<?php
require_once '../../conexao.php';
header('Content-Type: application/json');

try {
    $idCliente = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($idCliente <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'ID de cliente inválido']);
        exit;
    }

    // Buscar dados do cliente + endereço
    $stmt = $pdo->prepare("SELECT id, nome, email, numero, id_endereco FROM clientes WHERE id = ?");
    $stmt->execute([$idCliente]);
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$cliente) {
        echo json_encode(['status' => 'error', 'message' => 'Cliente não encontrado']);
        exit;
    }

    // Buscar endereço do cliente (se existir)
    $cliente['endereco'] = null;
    if (!empty($cliente['id_endereco'])) {
        $stmt = $pdo->prepare("SELECT rua, numero, bairro, cidade, uf, cep FROM endereco WHERE id = ?");
        $stmt->execute([$cliente['id_endereco']]);
        $enderecoCliente = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($enderecoCliente) {
            $cliente['endereco'] = $enderecoCliente;
        }
    }

    // Buscar vendas do cliente com dados de pagamento detalhados
    $stmt = $pdo->prepare("
        SELECT 
            v.id AS id_venda,
            v.valor AS valor_venda,
            v.data_venda,
            ve.modelo, ve.marca, ve.ano, ve.cor, ve.foto,
            u.id AS id_vendedor,
            u.nome AS nome_vendedor, u.cpf, u.telefone AS telefone_vendedor, u.id_endereco AS id_endereco_vendedor,
            p.id_cartao, p.id_financiamento
        FROM vendas v
        JOIN veiculo ve ON ve.id = v.id_veiculo
        JOIN usuario u ON u.id = v.id_vendedor
        LEFT JOIN pagamentos p ON p.id = v.id_pagamento
        WHERE v.id_cliente = ?
        ORDER BY v.data_venda DESC
    ");
    $stmt->execute([$idCliente]);
    $vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $veiculos = [];
    $vendedor = null;
    $detalhesVendas = [];

    foreach ($vendas as $venda) {
        // Dados do veículo
        $veiculos[] = [
            'modelo' => $venda['modelo'],
            'marca' => $venda['marca'],
            'ano' => $venda['ano'],
            'cor' => $venda['cor'],
            'foto' => $venda['foto']
        ];

        // Dados do vendedor (último da lista)
        $vendedor = [
            'nome' => $venda['nome_vendedor'],
            'cpf' => $venda['cpf'],
            'telefone' => $venda['telefone_vendedor'],
            'endereco' => null
        ];
        if (!empty($venda['id_endereco_vendedor'])) {
            $stmtEndereco = $pdo->prepare("SELECT rua, numero, bairro, cidade, uf, cep FROM endereco WHERE id = ?");
            $stmtEndereco->execute([$venda['id_endereco_vendedor']]);
            $enderecoVendedor = $stmtEndereco->fetch(PDO::FETCH_ASSOC);
            if ($enderecoVendedor) {
                $vendedor['endereco'] = $enderecoVendedor;
            }
        }

        // Dados de pagamento padrão (pix/dinheiro: valor da venda)
        $detalhesPagamento = [
            'tipo' => 'Dinheiro/PIX',
            'valor_total' => $venda['valor_venda'],
            'parcelas' => null,
            'vezes' => null,
            'banco' => null
        ];

        // Se pagamento for cartão
        if (!empty($venda['id_cartao']) && $venda['id_cartao'] != 0) {
            $stmtCartao = $pdo->prepare("SELECT valor_total, valor_parcelas, quantidade_vezes FROM cartao WHERE id = ?");
            $stmtCartao->execute([$venda['id_cartao']]);
            $cartao = $stmtCartao->fetch(PDO::FETCH_ASSOC);
            if ($cartao) {
                $detalhesPagamento['tipo'] = 'Cartão';
                $detalhesPagamento['valor_total'] = $cartao['valor_total'];
                $detalhesPagamento['parcelas'] = $cartao['valor_parcelas'];
                $detalhesPagamento['vezes'] = $cartao['quantidade_vezes'];
            }
        }

        // Se pagamento for financiamento
        if (!empty($venda['id_financiamento']) && $venda['id_financiamento'] != 0) {
            $stmtFin = $pdo->prepare("SELECT valor_total, valor_parcelas, quantidade_vezes, banco FROM financiamento WHERE id = ?");
            $stmtFin->execute([$venda['id_financiamento']]);
            $fin = $stmtFin->fetch(PDO::FETCH_ASSOC);
            if ($fin) {
                $detalhesPagamento['tipo'] = 'Financiamento';
                $detalhesPagamento['valor_total'] = $fin['valor_total'];
                $detalhesPagamento['parcelas'] = $fin['valor_parcelas'];
                $detalhesPagamento['vezes'] = $fin['quantidade_vezes'];
                $detalhesPagamento['banco'] = $fin['banco'];
            }
        }

        // Montar dados da venda com detalhes de pagamento
        $detalhesVendas[] = [
            'id_venda' => $venda['id_venda'],
            'data' => date('d/m/Y', strtotime($venda['data_venda'])),
            'valor' => $detalhesPagamento['valor_total'],
            'pagamento' => $detalhesPagamento
        ];
    }

    echo json_encode([
        'status' => 'success',
        'data' => [
            'cliente' => $cliente,
            'veiculos' => $veiculos,
            'vendas' => $detalhesVendas,
            'vendedor' => $vendedor
        ]
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Erro no servidor: ' . $e->getMessage()
    ]);
}
