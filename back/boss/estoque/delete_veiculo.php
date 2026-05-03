<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Configurações de erro
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// Incluir conexão com banco
require_once '../../conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $veiculo_id = $data['id'] ?? null;

    if (!$veiculo_id) {
        echo json_encode([
            'success' => false,
            'message' => 'ID do veículo não fornecido'
        ]);
        exit;
    }

    try {
        // Verificar se o veículo existe
        $check_sql = "SELECT id FROM veiculo WHERE id = ?";
        $check_stmt = $pdo->prepare($check_sql);
        $check_stmt->execute([$veiculo_id]);
        
        if ($check_stmt->rowCount() === 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Veículo não encontrado'
            ]);
            exit;
        }

        // Deletar veículo
        $delete_sql = "DELETE FROM veiculo WHERE id = ?";
        $delete_stmt = $pdo->prepare($delete_sql);
        $delete_stmt->execute([$veiculo_id]);

        if ($delete_stmt->rowCount() > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Veículo deletado com sucesso'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Erro ao deletar veículo'
            ]);
        }

    } catch (PDOException $e) {
        error_log("Erro ao deletar veículo: " . $e->getMessage());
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
