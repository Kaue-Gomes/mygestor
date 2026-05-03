<?php
require_once '../conexao.php'; // ou o caminho correto do seu arquivo de conex���o

// Define o cabe���alho para retorno em JSON
header('Content-Type: application/json; charset=utf-8');

try {
    $stmt = $pdo->prepare("SELECT id, nome, rg, cpf, email, numero, avaliacao, como_conheceu FROM clientes
");
    $stmt->execute();
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($clientes);
} catch (PDOException $e) {
    // Retorna erro tamb���m como JSON
    http_response_code(500); // Opcional: c���digo HTTP de erro interno
    echo json_encode(['erro' => 'Erro ao buscar clientes: ' . $e->getMessage()]);
}
