<?php
require_once '../../conexao.php';

try {
    $query = "
        SELECT 
            v.id,
            v.valor AS valor_venda,
            v.data_venda,
            v.comentario AS comentarios_venda,
            c.nome AS cliente_nome,
            c.email AS cliente_email,
            c.numero AS cliente_telefone,
            c.rg AS cliente_rg,
            c.cpf AS cliente_cpf,
            c.id_endereco,
            c.como_conheceu, c.data_cadastro,
            u.nome AS vendedor_nome,
            u.telefone AS vendedor_telefone,
            u.tempo_empresa,
            u.foto AS vendedor_foto,
            ve.foto AS veiculo_foto,
            ve.modelo,
            ve.marca,
            ve.ano,
            ve.categoria,
            ve.km,
            ve.comentario,
            ve.placa,
            ve.valor_compra,
            ve.combustivel,
            p.id AS id_pagamento,
            p.dinheiro,
            p.pix,
            p.id_cartao,
            p.id_financiamento,
            ca.valor_total AS cartao_valor_total,
            ca.valor_parcelas AS cartao_valor_parcelas,
            ca.quantidade_vezes AS cartao_quantidade_vezes,
            fi.valor_total AS financiamento_valor_total,
            fi.valor_parcelas AS financiamento_valor_parcelas,
            fi.quantidade_vezes AS financiamento_quantidade_vezes,
            e.rua, e.bairro, e.cep, e.cidade, e.uf, e.referencia,
            CASE 
                WHEN p.dinheiro = 1 THEN 'Dinheiro'
                WHEN p.pix = 1 THEN 'Pix'
                WHEN p.id_cartao IS NOT NULL THEN 'Cartão'
                WHEN p.id_financiamento IS NOT NULL THEN 'Financiamento'
                ELSE 'Não especificado'
            END AS tipo_pagamento
        FROM vendas v
        INNER JOIN clientes c ON c.id = v.id_cliente
        INNER JOIN veiculo ve ON ve.id = v.id_veiculo
        INNER JOIN usuario u ON u.id = v.id_vendedor
        LEFT JOIN pagamentos p ON p.id = v.id_pagamento
        LEFT JOIN cartao ca ON ca.id = p.id_cartao
        LEFT JOIN financiamento fi ON fi.id = p.id_financiamento
        LEFT JOIN endereco e ON e.id = c.id_endereco
        ORDER BY v.data_venda DESC
        LIMIT 10
    ";

    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Adiciona o caminho às fotos dos veículos
   foreach ($vendas as &$venda) {
    if (!empty($venda['veiculo_foto'])) {
        // A foto já vem com a URL completa do banco de dados
    }
   
}


    echo json_encode(['status' => 'success', 'dados' => $vendas]);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'mensagem' => $e->getMessage()]);
}
?>
