<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once '../../conexao.php';

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['id'])) {
        throw new Exception('ID da meta não informado');
    }
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verificar se a meta existe
    $stmt = $pdo->prepare("SELECT id FROM metas WHERE id = :id");
    $stmt->execute([':id' => $input['id']]);
    
    if (!$stmt->fetch()) {
        throw new Exception('Meta não encontrada');
    }
    
    // Excluir meta
    $stmt = $pdo->prepare("DELETE FROM metas WHERE id = :id");
    $stmt->execute([':id' => $input['id']]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Meta excluída com sucesso'
    ]);
    
} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao excluir meta: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
