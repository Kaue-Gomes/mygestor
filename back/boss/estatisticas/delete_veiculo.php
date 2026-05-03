<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../../conexao.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Ler dados do POST
    $input = json_decode(file_get_contents('php://input'), true);
    $id = $input['id'] ?? null;

    if (!$id) {
        echo json_encode([
            'success' => false,
            'message' => 'ID do veículo não fornecido'
        ]);
        exit;
    }

    // Verificar se o veículo existe
    $sqlCheck = "SELECT id, status, foto FROM veiculo WHERE id = :id";
    $stmtCheck = $pdo->prepare($sqlCheck);
    $stmtCheck->execute(['id' => $id]);
    $veiculo = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if (!$veiculo) {
        echo json_encode([
            'success' => false,
            'message' => 'Veículo não encontrado'
        ]);
        exit;
    }

    // Verificar se o veículo foi vendido
    if ($veiculo['status'] === 'VENDIDO') {
        echo json_encode([
            'success' => false,
            'message' => 'Não é possível excluir um veículo que foi vendido'
        ]);
        exit;
    }

    // Verificar se há vendas relacionadas
    $sqlVendas = "SELECT COUNT(*) FROM vendas WHERE id_veiculo = :id";
    $stmtVendas = $pdo->prepare($sqlVendas);
    $stmtVendas->execute(['id' => $id]);
    $temVendas = $stmtVendas->fetchColumn() > 0;

    if ($temVendas) {
        echo json_encode([
            'success' => false,
            'message' => 'Não é possível excluir um veículo que possui vendas registradas'
        ]);
        exit;
    }

    // Excluir veículo
    $sql = "DELETE FROM veiculo WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    // Excluir foto se existir
    if ($veiculo['foto'] && file_exists('../../' . $veiculo['foto'])) {
        unlink('../../' . $veiculo['foto']);
    }

    echo json_encode([
        'success' => true,
        'message' => 'Veículo excluído com sucesso'
    ]);

} catch (PDOException $e) {
    error_log("Erro ao excluir veículo: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao excluir veículo',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral ao excluir veículo: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor',
        'error' => $e->getMessage()
    ]);
}
?>
