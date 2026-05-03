<?php
require_once '../../conexao.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

try {
    // Buscar dados do usuário logado (assumindo que é o dono/boss)
    // Por enquanto, vamos buscar o primeiro usuário da tabela boss
    $sql = "SELECT id, nome, email, telefone, departamento FROM boss LIMIT 1";
    $stmt = $pdo->query($sql);
    $perfil = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($perfil) {
        echo json_encode([
            'success' => true,
            'perfil' => $perfil
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Perfil não encontrado'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao carregar perfil: ' . $e->getMessage()
    ]);
}
?>
