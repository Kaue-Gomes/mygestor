<?php
require_once '../../conexao.php';
header('Content-Type: application/json');

try {
$sql = "SELECT 
            v.id AS id,
            v.modelo,
            v.tipo,
            v.marca,
            v.categoria,
            v.foto,
            v.km AS quilometragem,
            v.valor_compra AS preco_compra,
            v.comentario AS observacoes,
            v.ano,
            v.cor,
            v.combustivel,
            v.status,
            v.placa,
            v.valor_venda AS preco_venda,
            vd.id_pagamento,
            vd.valor AS valor_venda_vendas,

            p.dinheiro,
            p.pix,
            p.id_cartao,
            p.id_financiamento,

            c.valor_total AS cartao_valor_total,
            c.valor_parcelas AS cartao_valor_parcelas,
            c.quantidade_vezes AS cartao_qtd_parcelas,

            f.valor_total AS financiamento_valor_total,
            f.valor_parcelas AS financiamento_valor_parcelas,
            f.quantidade_vezes AS financiamento_qtd_parcelas,
            f.banco AS financiamento_banco

        FROM veiculo v
        LEFT JOIN vendas vd ON v.id = vd.id_veiculo
        LEFT JOIN pagamentos p ON vd.id_pagamento = p.id
        LEFT JOIN cartao c ON p.id_cartao = c.id
        LEFT JOIN financiamento f ON p.id_financiamento = f.id";



    $stmt = $pdo->query($sql);
    $veiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Adiciona o caminho base às fotos
    $veiculos = array_map(function($veiculo) {
        if (!empty($veiculo['foto'])) {
            // Usar diretamente o valor do banco de dados sem manipulação de caminho
        }
        return $veiculo;
    }, $veiculos);

    echo json_encode(['success' => true, 'data' => $veiculos]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao buscar veículos.',
        'error' => $e->getMessage()
    ]);
}
?>
