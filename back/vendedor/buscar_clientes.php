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
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['termo'])) {
        throw new Exception('Termo de pesquisa não fornecido');
    }
    
    $termo = trim($input['termo']);
    
    if (strlen($termo) < 2) {
        throw new Exception('Termo deve ter pelo menos 2 caracteres');
    }
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $query = "
        SELECT id, nome, email, telefone, cpf_cnpj
        FROM clientes 
        WHERE nome LIKE :termo 
           OR email LIKE :termo 
           OR telefone LIKE :termo 
           OR cpf_cnpj LIKE :termo
        ORDER BY nome ASC
        LIMIT 10
    ";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute([':termo' => "%$termo%"]);
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'clientes' => $clientes,
        'message' => count($clientes) . ' cliente(s) encontrado(s)'
    ]);
    
} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao buscar clientes: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
