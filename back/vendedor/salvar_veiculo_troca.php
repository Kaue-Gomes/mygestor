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

    // Validar campos obrigatórios
    $camposObrigatorios = ['id_venda', 'marca', 'modelo', 'ano'];
    foreach ($camposObrigatorios as $campo) {
        if (!isset($input[$campo]) || empty($input[$campo])) {
            throw new Exception("Campo {$campo} é obrigatório");
        }
    }

    $id_venda = intval($input['id_venda']);
    $marca = trim($input['marca']);
    $modelo = trim($input['modelo']);
    $ano = intval($input['ano']);
    $placa = isset($input['placa']) ? trim($input['placa']) : null;
    $km = isset($input['km']) ? intval($input['km']) : null;
    $cor = isset($input['cor']) ? trim($input['cor']) : null;
    $valor_estimado = isset($input['valor_estimado']) ? floatval($input['valor_estimado']) : null;
    $observacoes = isset($input['observacoes']) ? trim($input['observacoes']) : null;
    $fotos = isset($input['fotos']) ? json_encode($input['fotos']) : null;

    // Verificar se a venda existe
    $stmt = $pdo->prepare("SELECT id FROM vendas WHERE id = ?");
    $stmt->execute([$id_venda]);
    if (!$stmt->fetch()) {
        throw new Exception('Venda não encontrada');
    }

    // Inserir veículo de troca
    $sql = "INSERT INTO veiculo_troca (id_venda, marca, modelo, ano, placa, km, cor, valor_estimado, observacoes, fotos) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $id_venda,
        $marca,
        $modelo,
        $ano,
        $placa,
        $km,
        $cor,
        $valor_estimado,
        $observacoes,
        $fotos
    ]);

    $id_veiculo_troca = $pdo->lastInsertId();

    // Atualizar a tabela de pagamentos com o valor da troca
    $stmt = $pdo->prepare("UPDATE pagamentos SET valor_troca = ?, id_veiculo_troca = ? 
                          WHERE id = (SELECT id_pagamento FROM vendas WHERE id = ?)");
    $stmt->execute([$valor_estimado, $id_veiculo_troca, $id_venda]);

    // Buscar dados do veículo de troca criado
    $stmt = $pdo->prepare("SELECT * FROM veiculo_troca WHERE id = ?");
    $stmt->execute([$id_veiculo_troca]);
    $veiculo_troca = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'message' => 'Veículo de troca salvo com sucesso',
        'id_veiculo_troca' => $id_veiculo_troca,
        'veiculo_troca' => $veiculo_troca
    ]);

} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao salvar veículo de troca: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
