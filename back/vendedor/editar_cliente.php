<?php
require_once '../conexao.php'; // ajuste o caminho conforme sua estrutura

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['id'], $data['endereco'])) {
    echo json_encode(["success" => false, "message" => "Dados incompletos."]);
    exit;
}

try {
    $pdo->beginTransaction();

    // Atualiza dados do cliente
    $stmtCliente = $pdo->prepare("
        UPDATE clientes 
        SET nome = :nome, rg = :rg, cpf = :cpf, email = :email, numero = :numero, avaliacao = :avaliacao, como_conheceu = :como_conheceu 
        WHERE id = :id
    ");

    $stmtCliente->execute([
        ':nome' => $data['nome'],
        ':rg' => $data['rg'],
        ':cpf' => $data['cpf'],
        ':email' => $data['email'],
        ':numero' => $data['numero'],
        ':avaliacao' => $data['avaliacao'],
        ':como_conheceu' => $data['como_conheceu'],
        ':id' => $data['id']
    ]);

    // Atualiza endereço
    $end = $data['endereco'];
    $stmtEndereco = $pdo->prepare("
        UPDATE endereco 
        SET rua = :rua, bairro = :bairro, numero = :numero, referencia = :referencia, cep = :cep 
        WHERE id = :id
    ");

    $stmtEndereco->execute([
        ':rua' => $end['rua'],
        ':bairro' => $end['bairro'],
        ':numero' => $end['numero'],
        ':referencia' => $end['referencia'],
        ':cep' => $end['cep'],
        ':id' => $end['id']
    ]);

    $pdo->commit();

    echo json_encode(["success" => true, "message" => "Cliente atualizado com sucesso."]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(["success" => false, "message" => "Erro ao atualizar cliente: " . $e->getMessage()]);
}
