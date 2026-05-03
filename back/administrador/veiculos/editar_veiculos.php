<?php
require_once '../../conexao.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = json_decode(file_get_contents('php://input'), true);

    try {
        // Atualiza os dados da tabela veiculo
        $sql = "UPDATE veiculo SET
                    modelo = :modelo,
                    tipo = :tipo,
                    marca = :marca,
                    categoria = :categoria,
                    km = :quilometragem,
                    valor_compra = :preco_compra,
                    comentario = :observacoes,
                    ano = :ano,
                    cor = :cor,
                    foto = :foto,
                    combustivel = :combustivel,
                    status = :status,
                    placa = :placa
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':modelo' => $dados['modelo'],
            ':tipo' => $dados['tipo'],
            ':marca' => $dados['marca'],
            ':categoria' => $dados['categoria'],
            ':quilometragem' => $dados['quilometragem'],
            ':preco_compra' => $dados['preco_compra'],
            ':observacoes' => $dados['observacoes'],
            ':ano' => $dados['ano'],
            ':cor' => $dados['cor'],
            ':foto' => $dados['foto'],
            ':combustivel' => $dados['combustivel'],
            ':status' => $dados['status'],
            ':placa' => $dados['placa'],
            ':id' => $dados['id']
        ]);

        // Se houver dados de pagamento e status for VENDIDO
        if ($dados['status'] === 'VENDIDO') {
            // Atualiza a tabela vendas
            $stmt = $pdo->prepare("UPDATE vendas SET valor = :valor WHERE id_veiculo = :id");
            $stmt->execute([
                ':valor' => $dados['valor_venda'],
                ':id' => $dados['id']
            ]);

            // Atualiza a tabela pagamentos
            $stmt = $pdo->prepare("UPDATE pagamentos SET pix = :pix, dinheiro = :dinheiro WHERE id = :id_pagamento");
            $stmt->execute([
                ':pix' => $dados['pix'],
                ':dinheiro' => $dados['dinheiro'],
                ':id_pagamento' => $dados['id_pagamento']
            ]);

            // Se for cartao
            if (!empty($dados['id_cartao'])) {
                $stmt = $pdo->prepare("UPDATE cartao SET valor_total = :valor_total, valor_parcelas = :valor_parcelas, quantidade_vezes = :quantidade_vezes WHERE id = :id");
                $stmt->execute([
                    ':valor_total' => $dados['cartao_valor_total'],
                    ':valor_parcelas' => $dados['cartao_valor_parcelas'],
                    ':quantidade_vezes' => $dados['cartao_qtd_parcelas'],
                    ':id' => $dados['id_cartao']
                ]);
            }

            // Se for financiamento
            if (!empty($dados['id_financiamento'])) {
                $stmt = $pdo->prepare("UPDATE financiamento SET valor_total = :valor_total, valor_parcelas = :valor_parcelas, quantidade_vezes = :quantidade_vezes, banco = :banco WHERE id = :id");
                $stmt->execute([
                    ':valor_total' => $dados['financiamento_valor_total'],
                    ':valor_parcelas' => $dados['financiamento_valor_parcelas'],
                    ':quantidade_vezes' => $dados['financiamento_qtd_parcelas'],
                    ':banco' => $dados['financiamento_banco'],
                    ':id' => $dados['id_financiamento']
                ]);
            }
        }

        echo json_encode(['success' => true, 'message' => 'Veículo atualizado com sucesso.']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Erro ao atualizar.', 'error' => $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
}
?>
