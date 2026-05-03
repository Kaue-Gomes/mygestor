<?php
header('Content-Type: application/json');
require_once '../../conexao.php';

// 📜 Função para registrar log
function logSql($message) {
    $logDir = __DIR__ . '/../logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0777, true);
    }
    $logFile = $logDir . '/modal_vendas.txt';
    $dataHora = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$dataHora] $message\n", FILE_APPEND);
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // 📝 Recebe os dados JSON
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input) {
            throw new Exception('Dados inválidos ou não enviados.');
        }

        // 🏷️ Validação dos campos obrigatórios
        $requiredFields = ['cliente', 'vendedor', 'veiculo', 'tipo_pagamento', 'valor', 'status'];
        foreach ($requiredFields as $field) {
            if (empty($input[$field])) {
                throw new Exception("O campo $field é obrigatório.");
            }
        }

        // 🏷️ Dados principais
        $id_cliente = $input['cliente'];
        $id_vendedor = $input['vendedor'];
        $id_veiculo = $input['veiculo'];
        $valor = $input['valor'];
        $status = $input['status'];
        $data_venda = date('Y-m-d H:i:s');

        // 🔐 Tipos de pagamento
        $tipo_pagamento = $input['tipo_pagamento'];
        
        // 🏦 Inserção na tabela pagamentos
       $dinheiro = ($tipo_pagamento == 'dinheiro') ? 1 : null;
$pix = ($tipo_pagamento == 'pix') ? 1 : null;


        $id_financiamento = null;
        $id_cartao = null;

        if ($tipo_pagamento === 'Financiamento') {
            // Valida campos do financiamento
            $requiredFinFields = ['banco', 'valor_total', 'valor_parcelas', 'quantidade_vezes'];
            foreach ($requiredFinFields as $field) {
                if (empty($input[$field])) {
                    throw new Exception("Para financiamento, o campo $field é obrigatório.");
                }
            }

            // Financiamento
            $fin = $pdo->prepare("INSERT INTO financiamento (banco, valor_total, valor_parcelas, quantidade_vezes) VALUES (?, ?, ?, ?)");
            $fin->execute([
                $input['banco'],
                $input['valor_total'],
                $input['valor_parcelas'],
                $input['quantidade_vezes']
            ]);
            $id_financiamento = $pdo->lastInsertId();
        } elseif ($tipo_pagamento === 'Cartão') {
            // Valida campos do cartão
            $requiredCardFields = ['valor_total', 'valor_parcelas', 'quantidade_vezes'];
            foreach ($requiredCardFields as $field) {
                if (empty($input[$field])) {
                    throw new Exception("Para pagamento com cartão, o campo $field é obrigatório.");
                }
            }

            // Cartão
            $cartao = $pdo->prepare("INSERT INTO cartao (valor_total, valor_parcelas, quantidade_vezes) VALUES (?, ?, ?)");
            $cartao->execute([
                $input['valor_total'],
                $input['valor_parcelas'],
                $input['quantidade_vezes']
            ]);
            $id_cartao = $pdo->lastInsertId();
        }

        // Inserir pagamento
        $pagamento = $pdo->prepare("INSERT INTO pagamentos (dinheiro, pix, id_financiamento, id_cartao) VALUES (?, ?, ?, ?)");
        $pagamento->execute([$dinheiro, $pix, $id_financiamento, $id_cartao]);
        $id_pagamento = $pdo->lastInsertId();

        // 💾 Inserir venda
        $venda = $pdo->prepare("INSERT INTO vendas (id_cliente, id_vendedor, id_veiculo, id_pagamento, data_venda, valor, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $venda->execute([
            $id_cliente,
            $id_vendedor,
            $id_veiculo,
            $id_pagamento,
            $data_venda,
            $valor,
            $status
        ]);

        // 🔄 Atualizar status do veículo para 'VENDIDO'
        $pdo->prepare("UPDATE veiculo SET status = 'VENDIDO' WHERE id = ?")->execute([$id_veiculo]);

        logSql("Venda cadastrada - ID: ".$pdo->lastInsertId()." | Cliente: $id_cliente | Valor: $valor");

        echo json_encode([
            'status' => 'success',
            'message' => 'Venda cadastrada com sucesso',
            'venda_id' => $pdo->lastInsertId()
        ]);
        exit;
    }

    // ✅ GET → Carregar dados para o modal

    // Buscar clientes
    $clientes = $pdo->query("SELECT id AS id_cliente, nome AS nome_cliente FROM clientes ORDER BY LOWER(nome)")->fetchAll(PDO::FETCH_ASSOC);

    // Buscar veículos disponíveis
    $veiculos = $pdo->query("
        SELECT 
            v.id AS id_veiculo, 
            CONCAT(v.marca, ' ', v.modelo, ' ', v.ano) AS modelo,
            v.valor_compra,
            v.cor,
            v.km
        FROM veiculo v
        WHERE v.status = 'NAO VENDIDO'
        ORDER BY LOWER(v.marca), LOWER(v.modelo)
    ")->fetchAll(PDO::FETCH_ASSOC);

    // Buscar todos os vendedores da tabela usuario
    $vendedores = $pdo->query("
        SELECT id AS id_vendedor, nome AS nome_vendedor
        FROM usuario
        ORDER BY LOWER(nome)
    ")->fetchAll(PDO::FETCH_ASSOC);

    // Buscar histórico das últimas 5 vendas
    $vendas = $pdo->query("
        SELECT 
            v.id AS venda_id,
            DATE_FORMAT(v.data_venda, '%d/%m/%Y') AS data_formatada,
            v.valor,
            c.nome AS cliente_nome,
            u.nome AS vendedor_nome
        FROM vendas v
        INNER JOIN clientes c ON v.id_cliente = c.id
        INNER JOIN usuario u ON v.id_vendedor = u.id
        ORDER BY v.data_venda DESC
        LIMIT 5
    ")->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'clientes' => $clientes,
        'veiculos' => $veiculos,
        'vendedores' => $vendedores,
        'vendas' => $vendas,
        'info' => [
            'total_clientes' => count($clientes),
            'total_veiculos' => count($veiculos),
            'data_consulta' => date('d/m/Y H:i:s')
        ]
    ]);

} catch (PDOException $e) {
    logSql("Erro de banco de dados: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Erro no banco de dados',
        'error_details' => $e->getMessage()
    ]);
} catch (Exception $e) {
    logSql("Erro geral: " . $e->getMessage());
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>
