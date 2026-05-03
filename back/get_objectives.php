<?php
require_once 'conexao.php'; // Inclui a conexão PDO

try {
    $stmt = $pdo->prepare("SELECT name, number, goal FROM objective");
    $stmt->execute();
    $objectives = $stmt->fetchAll();

    echo json_encode($objectives);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
