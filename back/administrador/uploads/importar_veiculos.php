<?php
require_once '../../conexao.php';

header('Content-Type: application/json');

try {
    // Lê os dados enviados como JSON
    $dados = json_decode(file_get_contents('php://input'), true);

    if (!is_array($dados)) {
        echo json_encode(['success' => false, 'message' => 'Formato de dados inválido.']);
        exit;
    }

    $sql = "INSERT INTO veiculo (
                marca, modelo, ano, valor_compra, valor_venda, cor, 
                combustivel, km, placa, status, categoria, tipo, comentario
            ) VALUES (
                :marca, :modelo, :ano, :valor_compra, :valor_venda, :cor, 
                :combustivel, :km, :placa, :status, :categoria, :tipo, :comentario
            )";

    $stmt = $pdo->prepare($sql);
    $inseridos = 0;

    foreach ($dados as $veiculo) {
        // Ajustes nos dados
        $stmt->execute([
            ':marca'        => $veiculo['marca'] ?? '',
            ':modelo'       => $veiculo['modelo'] ?? '',
            ':ano'          => intval($veiculo['ano']),
            ':valor_compra' => floatval($veiculo['valor_compra'] ?? 0),
            ':valor_venda'  => floatval($veiculo['valor_venda'] ?? 0),
            ':cor'          => $veiculo['cor'] ?? '',
            ':combustivel'  => strtoupper($veiculo['combustivel'] ?? ''),
            ':km'           => intval($veiculo['km'] ?? 0),
            ':placa'        => strtoupper(preg_replace('/[^A-Z0-9]/', '', $veiculo['placa'] ?? '')),
            ':status'       => strtoupper($veiculo['status'] ?? 'DISPONIVEL'),
            ':categoria'    => $veiculo['categoria'] ?? '',
            ':tipo'         => $veiculo['tipo'] ?? '',
            ':comentario'   => $veiculo['comentario'] ?? ''
        ]);
        $inseridos++;
    }

    echo json_encode(['success' => true, 'message' => "$inseridos veículos inseridos com sucesso."]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro ao importar veículos.', 'error' => $e->getMessage()]);
}
