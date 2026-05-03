<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once '../conexao.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método não permitido');
    }

    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Dados inválidos');
    }

    // Validar campos obrigatórios da venda
    $camposObrigatorios = ['id_veiculo', 'id_cliente', 'id_vendedor', 'data_venda', 'valor_total'];
    foreach ($camposObrigatorios as $campo) {
        if (!isset($input[$campo]) || empty($input[$campo])) {
            throw new Exception("Campo {$campo} é obrigatório");
        }
    }

    // Dados da venda
    $id_veiculo = intval($input['id_veiculo']);
    $id_cliente = intval($input['id_cliente']);
    $id_vendedor = intval($input['id_vendedor']);
    $data_venda = $input['data_venda'];
    $valor_total = floatval($input['valor_total']);
    $comentario = isset($input['comentario']) ? trim($input['comentario']) : '';

    // Dados do pagamento
    $dinheiro = isset($input['dinheiro']) ? floatval($input['dinheiro']) : 0;
    $pix = isset($input['pix']) ? floatval($input['pix']) : 0;
    $valor_troca = isset($input['valor_troca']) ? floatval($input['valor_troca']) : 0;
    $id_financiamento = isset($input['id_financiamento']) ? intval($input['id_financiamento']) : null;
    $id_cartao = isset($input['id_cartao']) ? intval($input['id_cartao']) : null;
    $observacoes_troca = isset($input['observacoes_troca']) ? trim($input['observacoes_troca']) : '';

    // Dados do veículo de troca (se houver)
    $veiculo_troca = isset($input['veiculo_troca']) ? $input['veiculo_troca'] : null;

    // Verificar se a soma dos pagamentos é igual ao valor total
    $soma_pagamentos = $dinheiro + $pix + $valor_troca;
    if (abs($soma_pagamentos - $valor_total) > 0.01) {
        throw new Exception('A soma dos valores de pagamento deve ser igual ao valor total da venda');
    }

    // Verificar se o veículo existe e está disponível
    $stmt = $pdo->prepare("SELECT id, status FROM veiculo WHERE id = ?");
    $stmt->execute([$id_veiculo]);
    $veiculo = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$veiculo) {
        throw new Exception('Veículo não encontrado');
    }
    
    if ($veiculo['status'] === 'VENDIDO') {
        throw new Exception('Veículo já foi vendido');
    }

    // Iniciar transação
    $pdo->beginTransaction();

    try {
        // 1. Criar registro de pagamento
        $sql_pagamento = "INSERT INTO pagamentos (dinheiro, pix, valor_troca, id_financiamento, id_cartao, observacoes_troca) 
                         VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql_pagamento);
        $stmt->execute([$dinheiro, $pix, $valor_troca, $id_financiamento, $id_cartao, $observacoes_troca]);
        $id_pagamento = $pdo->lastInsertId();

        // 2. Criar registro de venda
        $sql_venda = "INSERT INTO vendas (data_venda, id_veiculo, id_cliente, id_vendedor, id_pagamento, valor, comentario, status) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, 'concluido')";
        $stmt = $pdo->prepare($sql_venda);
        $stmt->execute([$data_venda, $id_veiculo, $id_cliente, $id_vendedor, $id_pagamento, $valor_total, $comentario]);
        $id_venda = $pdo->lastInsertId();

        // 3. Atualizar status do veículo para VENDIDO
        $stmt = $pdo->prepare("UPDATE veiculo SET status = 'VENDIDO' WHERE id = ?");
        $stmt->execute([$id_veiculo]);

        // 4. Se houver veículo de troca, salvá-lo
        $id_veiculo_troca = null;
        if ($veiculo_troca && $valor_troca > 0) {
            $sql_troca = "INSERT INTO veiculo_troca (id_venda, marca, modelo, ano, placa, km, cor, valor_estimado, observacoes, fotos) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql_troca);
            $stmt->execute([
                $id_venda,
                $veiculo_troca['marca'],
                $veiculo_troca['modelo'],
                $veiculo_troca['ano'],
                $veiculo_troca['placa'] ?? null,
                $veiculo_troca['km'] ?? null,
                $veiculo_troca['cor'] ?? null,
                $valor_troca,
                $veiculo_troca['observacoes'] ?? null,
                isset($veiculo_troca['fotos']) ? json_encode($veiculo_troca['fotos']) : null
            ]);
            $id_veiculo_troca = $pdo->lastInsertId();

            // Atualizar o pagamento com o ID do veículo de troca
            $stmt = $pdo->prepare("UPDATE pagamentos SET id_veiculo_troca = ? WHERE id = ?");
            $stmt->execute([$id_veiculo_troca, $id_pagamento]);
        }

        // 5. Se houver financiamento, criar registro
        if ($id_financiamento) {
            $financiamento = $input['dados_financiamento'] ?? [];
            $sql_fin = "INSERT INTO financiamento (valor_financiado, parcelas, valor_parcela, banco, observacoes) 
                       VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql_fin);
            $stmt->execute([
                $financiamento['valor_financiado'] ?? 0,
                $financiamento['parcelas'] ?? 0,
                $financiamento['valor_parcela'] ?? 0,
                $financiamento['banco'] ?? '',
                $financiamento['observacoes'] ?? ''
            ]);
        }

        // 6. Se houver cartão, criar registro
        if ($id_cartao) {
            $cartao = $input['dados_cartao'] ?? [];
            $sql_cartao = "INSERT INTO cartao (valor_total, valor_parcelas, quantidade_vezes) 
                          VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql_cartao);
            $stmt->execute([
                $cartao['valor_total'] ?? 0,
                $cartao['valor_parcelas'] ?? 0,
                $cartao['quantidade_vezes'] ?? 0
            ]);
        }

        $pdo->commit();

        // Buscar dados completos da venda
        $sql_completa = "SELECT v.*, c.nome as cliente_nome, u.nome as vendedor_nome, 
                        vei.marca as veiculo_marca, vei.modelo as veiculo_modelo,
                        p.dinheiro, p.pix, p.valor_troca, vt.marca as troca_marca, vt.modelo as troca_modelo
                        FROM vendas v
                        LEFT JOIN clientes c ON v.id_cliente = c.id
                        LEFT JOIN usuario u ON v.id_vendedor = u.id
                        LEFT JOIN veiculo vei ON v.id_veiculo = vei.id
                        LEFT JOIN pagamentos p ON v.id_pagamento = p.id
                        LEFT JOIN veiculo_troca vt ON p.id_veiculo_troca = vt.id
                        WHERE v.id = ?";
        $stmt = $pdo->prepare($sql_completa);
        $stmt->execute([$id_venda]);
        $venda_completa = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'message' => 'Venda realizada com sucesso',
            'id_venda' => $id_venda,
            'id_pagamento' => $id_pagamento,
            'id_veiculo_troca' => $id_veiculo_troca,
            'venda' => $venda_completa
        ]);

    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }

} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao salvar venda: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
