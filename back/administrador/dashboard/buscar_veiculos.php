<?php
// Desabilitar exibição de erros
error_reporting(0);
ini_set('display_errors', 0);

// Headers
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Configurações do banco
$host = 'localhost';
$dbname = 'mygestor_example';
$username = 'root';
$password = '';

try {
    // Ler input
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data || !isset($data['termo'])) {
        throw new Exception('Termo de pesquisa não fornecido');
    }
    
    $termo = trim($data['termo']);
    
    if (strlen($termo) < 2) {
        throw new Exception('Termo deve ter pelo menos 2 caracteres');
    }
    
    // Conexão com banco
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Query case-insensitive
    $sql = "SELECT id, marca, modelo, ano, cor, km, placa, valor_venda, foto 
            FROM veiculo 
            WHERE (LOWER(marca) LIKE LOWER(:termo) OR LOWER(modelo) LIKE LOWER(:termo) OR LOWER(placa) LIKE LOWER(:termo)) 
            AND status = 'NAO VENDIDO'
            ORDER BY marca ASC, modelo ASC 
            LIMIT 10";
    
    $stmt = $pdo->prepare($sql);
    $termoBusca = "%{$termo}%";
    $stmt->execute([':termo' => $termoBusca]);
    
    $veiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'veiculos' => $veiculos
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
