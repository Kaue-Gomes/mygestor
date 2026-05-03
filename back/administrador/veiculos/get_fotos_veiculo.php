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
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        throw new Exception('Método não permitido');
    }

    // Verificar se recebeu o ID do veículo
    if (!isset($_GET['id_veiculo']) || empty($_GET['id_veiculo'])) {
        throw new Exception('ID do veículo é obrigatório');
    }

    $id_veiculo = intval($_GET['id_veiculo']);

    // Verificar se o veículo existe
    $stmt = $pdo->prepare("SELECT id, modelo, marca FROM veiculo WHERE id = ?");
    $stmt->execute([$id_veiculo]);
    $veiculo = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$veiculo) {
        throw new Exception('Veículo não encontrado');
    }

    // Buscar fotos do veículo
    $stmt = $pdo->prepare("SELECT * FROM veiculo_fotos WHERE id_veiculo = ? ORDER BY ordem");
    $stmt->execute([$id_veiculo]);
    $fotos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Se não há fotos na nova tabela, buscar na tabela antiga
    if (empty($fotos)) {
        $stmt = $pdo->prepare("SELECT foto FROM veiculo WHERE id = ?");
        $stmt->execute([$id_veiculo]);
        $foto_antiga = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($foto_antiga && $foto_antiga['foto']) {
            $fotos = [[
                'id' => 0,
                'id_veiculo' => $id_veiculo,
                'foto_url' => $foto_antiga['foto'],
                'ordem' => 1,
                'principal' => 1,
                'data_upload' => date('Y-m-d H:i:s'),
                'legado' => true
            ]];
        }
    }

    echo json_encode([
        'success' => true,
        'veiculo' => $veiculo,
        'fotos' => $fotos,
        'total_fotos' => count($fotos)
    ]);

} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao buscar fotos: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
