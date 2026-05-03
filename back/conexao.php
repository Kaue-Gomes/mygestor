<?php
// conexao.php

$host = 'localhost'; // Endereço do servidor MySQL
$dbname = 'codesk96_mygestorexample'; // Nome do banco de dados
$username = 'codesk96_gomes'; // Nome de usuário do banco de dados
$password = 'Kauegomes12#'; // Senha do banco de dados

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Configura o PDO para lançar exceções em caso de erro
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Retorna erro em formato JSON
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Erro na conexão com o banco de dados: ' . $e->getMessage()
    ]);
    exit();
}
?>
