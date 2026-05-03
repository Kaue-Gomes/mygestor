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
require_once '../../conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $veiculo_id = $_GET['id'] ?? null;

    if (!$veiculo_id) {
        echo json_encode([
            'success' => false,
            'message' => 'ID do veículo não fornecido'
        ]);
        exit;
    }

    try {
        $sql = "SELECT * FROM veiculo WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$veiculo_id]);
        $veiculo = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($veiculo) {
            echo json_encode([
                'success' => true,
                'veiculo' => $veiculo
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Veículo não encontrado'
            ]);
        }

    } catch (PDOException $e) {
        error_log("Erro ao buscar veículo: " . $e->getMessage());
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
