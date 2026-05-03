<?php
// Inclui a conexão com o banco de dados
require_once '../../conexao.php'; // Certifique-se de que este arquivo define $pdo

try {
    // Total de veículos
    $stmtTotal = $pdo->query("SELECT COUNT(*) AS total FROM veiculo");
    $total = $stmtTotal->fetch(PDO::FETCH_ASSOC)['total'];

    // Veículos disponíveis (status = 'NAO VENDIDO')
    $stmtDisponiveis = $pdo->query("SELECT COUNT(*) AS disponiveis FROM veiculo WHERE status = 'NAO VENDIDO'");
    $disponiveis = $stmtDisponiveis->fetch(PDO::FETCH_ASSOC)['disponiveis'];

    // Veículos vendidos (status = 'VENDIDO')
    $stmtVendidos = $pdo->query("SELECT COUNT(*) AS vendidos FROM veiculo WHERE status = 'VENDIDO'");
    $vendidos = $stmtVendidos->fetch(PDO::FETCH_ASSOC)['vendidos'];

    // Valor médio de compra
    $stmtMedia = $pdo->query("SELECT AVG(valor_compra) AS valor_medio FROM veiculo");
    $valorMedio = $stmtMedia->fetch(PDO::FETCH_ASSOC)['valor_medio'];

    // Retorna os dados em JSON
    echo json_encode([
        'total' => (int)$total,
        'disponiveis' => (int)$disponiveis,
        'vendidos' => (int)$vendidos,
        'valor_medio' => round((float)$valorMedio)
    ]);
} catch (PDOException $e) {
    echo json_encode(['erro' => 'Erro ao conectar ao banco de dados: ' . $e->getMessage()]);
}
