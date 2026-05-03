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
        SELECT id, marca, modelo, ano, placa, cor, km, combustivel, valor_venda, foto, status
        FROM veiculo 
        WHERE (LOWER(marca) LIKE LOWER(:termo) 
           OR LOWER(modelo) LIKE LOWER(:termo) 
           OR LOWER(placa) LIKE LOWER(:termo))
           AND status = 'NAO VENDIDO'
        ORDER BY marca ASC, modelo ASC
        LIMIT 10
    ";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute([':termo' => "%$termo%"]);
    $veiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'veiculos' => $veiculos,
        'message' => count($veiculos) . ' veículo(s) encontrado(s)'
    ]);
    
} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao buscar veículos: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
