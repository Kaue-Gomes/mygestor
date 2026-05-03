<?php
require_once '../../conexao.php';
header('Content-Type: application/json');

// Caminho para logs
$logDirectory = realpath(__DIR__ . '/../../') . '/logs';
if (!file_exists($logDirectory)) mkdir($logDirectory, 0777, true);
$logFile = $logDirectory . '/exclusao_funcionario.log';

function registrarLog($msg) {
    global $logFile;
    file_put_contents($logFile, "[" . date('Y-m-d H:i:s') . "] " . $msg . PHP_EOL, FILE_APPEND | LOCK_EX);
}

// Apenas POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    registrarLog("Método não permitido: " . $_SERVER['REQUEST_METHOD']);
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

$id = intval($_POST['id'] ?? 0);
if ($id <= 0) {
    registrarLog("ID inválido recebido: $id");
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

try {
    $pdo->beginTransaction();

    // Opcional: Excluir o endereço associado
    $stmtEndereco = $pdo->prepare("SELECT id_endereco FROM usuario WHERE id = :id");
    $stmtEndereco->execute(['id' => $id]);
    $id_endereco = $stmtEndereco->fetchColumn();

    // Excluir o usuário
    $stmt = $pdo->prepare("DELETE FROM usuario WHERE id = :id");
    $stmt->execute(['id' => $id]);

    // Se desejar, excluir o endereço também (opcional)
    if ($id_endereco) {
        $stmtEnderecoDelete = $pdo->prepare("DELETE FROM endereco WHERE id = :id_endereco");
        $stmtEnderecoDelete->execute(['id_endereco' => $id_endereco]);
    }

    $pdo->commit();
    registrarLog("Funcionário ID $id excluído com sucesso.");
    echo json_encode(['success' => true, 'message' => 'Funcionário excluído com sucesso.']);

} catch (Exception $e) {
    $pdo->rollBack();
    registrarLog("ERRO na exclusão do funcionário ID $id - " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro ao excluir funcionário.', 'error' => $e->getMessage()]);
}
?>
