<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once '../../conexao.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método não permitido');
    }

    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['id_foto'])) {
        throw new Exception('ID da foto é obrigatório');
    }

    $id_foto = intval($input['id_foto']);

    // Verificar se a foto existe
    $stmt = $pdo->prepare("SELECT vf.*, v.modelo FROM veiculo_fotos vf 
                          JOIN veiculo v ON vf.id_veiculo = v.id 
                          WHERE vf.id = ?");
    $stmt->execute([$id_foto]);
    $foto = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$foto) {
        throw new Exception('Foto não encontrada');
    }

    // Iniciar transação
    $pdo->beginTransaction();

    // Remover a foto
    $stmt = $pdo->prepare("DELETE FROM veiculo_fotos WHERE id = ?");
    $stmt->execute([$id_foto]);

    // Se a foto removida era principal, definir a próxima como principal
    if ($foto['principal'] == 1) {
        $stmt = $pdo->prepare("UPDATE veiculo_fotos SET principal = 1 
                              WHERE id_veiculo = ? ORDER BY ordem LIMIT 1");
        $stmt->execute([$foto['id_veiculo']]);
    }

    // Reordenar as fotos restantes
    $stmt = $pdo->prepare("SELECT id FROM veiculo_fotos WHERE id_veiculo = ? ORDER BY ordem");
    $stmt->execute([$foto['id_veiculo']]);
    $fotos_restantes = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    foreach ($fotos_restantes as $index => $foto_id) {
        $nova_ordem = $index + 1;
        $stmt = $pdo->prepare("UPDATE veiculo_fotos SET ordem = ? WHERE id = ?");
        $stmt->execute([$nova_ordem, $foto_id]);
    }

    $pdo->commit();

    // Buscar fotos atualizadas
    $stmt = $pdo->prepare("SELECT * FROM veiculo_fotos WHERE id_veiculo = ? ORDER BY ordem");
    $stmt->execute([$foto['id_veiculo']]);
    $fotos_atualizadas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'message' => 'Foto removida com sucesso',
        'fotos_restantes' => $fotos_atualizadas,
        'total_fotos' => count($fotos_atualizadas)
    ]);

} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao remover foto: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
