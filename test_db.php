<?php
// Teste de conexão com o banco de dados
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$host = 'localhost';
$dbname = 'codesk96_mygestorexample';
$username = 'codesk96_gomes';
$password = 'Kauegomes12#';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Testar se as tabelas existem
    $tables = [];
    $stmt = $pdo->query("SHOW TABLES");
    while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
        $tables[] = $row[0];
    }
    
    echo json_encode([
        'status' => 'sucesso',
        'mensagem' => 'Conexão com banco de dados estabelecida',
        'database' => $dbname,
        'tables_count' => count($tables),
        'tables' => $tables,
        'config' => [
            'host' => $host,
            'username' => $username,
            'database' => $dbname
        ]
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Erro na conexão: ' . $e->getMessage(),
        'codigo_erro' => $e->getCode(),
        'database' => $dbname
    ]);
}
?>
