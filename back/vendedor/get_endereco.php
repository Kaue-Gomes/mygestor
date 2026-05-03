<?php 
require_once '../conexao.php';

$id_cliente = $_GET['id'] ?? null;

if (!$id_cliente) {
    echo json_encode(['success' => false, 'message' => 'ID não informado']);
    exit;
}

try {
    // Primeiro, busca o id_endereco na tabela cliente
    $stmt = $pdo->prepare("SELECT id_endereco FROM cliente WHERE id = ?");
    $stmt->execute([$id_cliente]);
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cliente && $cliente['id_endereco']) {
        $id_endereco = $cliente['id_endereco'];

        // Agora busca os dados do endereço usando o id_endereco
        $stmt = $pdo->prepare("SELECT * FROM endereco WHERE id = ?");
        $stmt->execute([$id_endereco]);
        $endereco = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($endereco) {
            echo json_encode(['success' => true, 'data' => $endereco]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Endereço não encontrado']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Cliente não possui endereço cadastrado']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
