<?php
header('Content-Type: application/json');

require_once '../../conexao.php'; // ajuste o caminho se necessário

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['nome_evento'], $data['data'], $data['descricao'])) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Dados incompletos']);
    exit;
}

$nome = trim($data['nome_evento']);
$dataEvento = trim($data['data']);
$descricao = trim($data['descricao']);

try {
    $stmt = $pdo->prepare("INSERT INTO eventos (nome_evento, data, comentario) VALUES (:nome, :data, :descricao)");
    $stmt->execute([
        ':nome' => $nome,
        ':data' => $dataEvento,
        ':descricao' => $descricao
    ]);

    echo json_encode(['status' => 'sucesso', 'mensagem' => 'Evento adicionado com sucesso']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao salvar: ' . $e->getMessage()]);
}
