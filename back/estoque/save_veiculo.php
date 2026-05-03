<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Configurações de erro
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// Incluir conexão com banco
require_once '../conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $marca = $data['marca'] ?? '';
    $modelo = $data['modelo'] ?? '';
    $ano = $data['ano'] ?? '';
    $km = $data['km'] ?? '';
    $valor_compra = $data['valor_compra'] ?? '';
    $valor_venda = $data['valor_venda'] ?? '';
    $status = $data['status'] ?? 'NAO VENDIDO';
    $tipo = $data['tipo'] ?? 'carro';
    $placa = $data['placa'] ?? '';
    $foto = $data['foto'] ?? '';

    if (empty($marca) || empty($modelo) || empty($ano)) {
        echo json_encode([
            'success' => false,
            'message' => 'Campos obrigatórios não preenchidos'
        ]);
        exit;
    }

    try {
        $sql = "INSERT INTO veiculo (marca, modelo, ano, km, valor_compra, valor_venda, status, tipo, placa, foto, data_cadastro) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $marca, $modelo, $ano, $km, $valor_compra, $valor_venda, 
            $status, $tipo, $placa, $foto
        ]);

        $veiculo_id = $pdo->lastInsertId();

        echo json_encode([
            'success' => true,
            'message' => 'Veículo salvo com sucesso',
            'id' => $veiculo_id
        ]);

    } catch (PDOException $e) {
        error_log("Erro ao salvar veículo: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Erro de banco de dados',
            'error' => $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Método não permitido'
    ]);
}
?>
