<?php
require_once '../conexao.php';
header('Content-Type: application/json');

// Função para registrar logs
function registrarLog($mensagem) {
    $data = date('[Y-m-d H:i:s]');
    $log = $data . " - " . $mensagem . PHP_EOL;
    file_put_contents(__DIR__ . '/../logs/cliente_log.txt', $log, FILE_APPEND);
}

try {
    // ✅ Não precisa criar nova conexão, já existe $pdo do conexao.php

    // Verifica se foi enviado via POST o ID
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        $msg = 'ID do cliente não fornecido.';
        registrarLog("ERRO: $msg");
        echo json_encode(['success' => false, 'message' => $msg]);
        exit;
    }

    $id = $_POST['id'];

    // Verifica se o cliente existe
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
    $stmt->execute([$id]);
    $cliente = $stmt->fetch();

    if (!$cliente) {
        $msg = "Cliente com ID $id não encontrado.";
        registrarLog("ERRO: $msg");
        echo json_encode(['success' => false, 'message' => 'Cliente não encontrado.']);
        exit;
    }

    // Deleta o cliente
    $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = ?");
    $stmt->execute([$id]);

    $msg = "Cliente com ID $id deletado com sucesso.";
    registrarLog("SUCESSO: $msg");

    echo json_encode(['success' => true, 'message' => 'Cliente deletado com sucesso.']);

} catch (PDOException $e) {
    $erro = 'Erro no servidor: ' . $e->getMessage();
    registrarLog("EXCEPTION: $erro");
    echo json_encode(['success' => false, 'message' => 'Erro no servidor. Verifique os logs.']);
}
?>
