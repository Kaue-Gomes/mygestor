<?php
require_once '../conexao.php';

$id_cliente = $_POST['id_cliente'] ?? null;
$rua = $_POST['rua'] ?? '';
$numero = $_POST['numero'] ?? '';
$bairro = $_POST['bairro'] ?? '';
$cidade = $_POST['cidade'] ?? '';
$estado = $_POST['estado'] ?? '';
$cep = $_POST['cep'] ?? '';

if (!$id_cliente) {
    echo json_encode(['success' => false, 'message' => 'ID do cliente não informado']);
    exit;
}

try {
    // Busca se o cliente já tem um id_endereco vinculado
    $stmt = $pdo->prepare("SELECT id_endereco FROM cliente WHERE id = ?");
    $stmt->execute([$id_cliente]);
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cliente && $cliente['id_endereco']) {
        // Já existe endereço, faz update
        $id_endereco = $cliente['id_endereco'];

        $sql = "UPDATE endereco SET rua=?, numero=?, bairro=?, cidade=?, estado=?, cep=? WHERE id = ?";
        $params = [$rua, $numero, $bairro, $cidade, $estado, $cep, $id_endereco];

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    } else {
        // Não tem endereço, faz insert
        $sql = "INSERT INTO endereco (rua, numero, bairro, cidade, estado, cep) VALUES (?, ?, ?, ?, ?, ?)";
        $params = [$rua, $numero, $bairro, $cidade, $estado, $cep];

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        // Pega o último id inserido na tabela endereco
        $id_endereco = $pdo->lastInsertId();

        // Atualiza o cliente com o id_endereco
        $stmt = $pdo->prepare("UPDATE cliente SET id_endereco = ? WHERE id = ?");
        $stmt->execute([$id_endereco, $id_cliente]);
    }

    echo json_encode(['success' => true, 'message' => 'Endereço salvo com sucesso']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
