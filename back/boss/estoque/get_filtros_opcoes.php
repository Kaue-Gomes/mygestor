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
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Buscar marcas únicas
    $stmt = $pdo->prepare("SELECT DISTINCT marca FROM veiculo WHERE marca IS NOT NULL AND marca != '' ORDER BY marca");
    $stmt->execute();
    $marcas = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Buscar modelos únicos
    $stmt = $pdo->prepare("SELECT DISTINCT modelo FROM veiculo WHERE modelo IS NOT NULL AND modelo != '' ORDER BY modelo");
    $stmt->execute();
    $modelos = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Buscar modelos por marca
    $stmt = $pdo->prepare("SELECT marca, modelo FROM veiculo WHERE marca IS NOT NULL AND modelo IS NOT NULL AND marca != '' AND modelo != '' ORDER BY marca, modelo");
    $stmt->execute();
    $modelosPorMarca = [];
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if (!isset($modelosPorMarca[$row['marca']])) {
            $modelosPorMarca[$row['marca']] = [];
        }
        if (!in_array($row['modelo'], $modelosPorMarca[$row['marca']])) {
            $modelosPorMarca[$row['marca']][] = $row['modelo'];
        }
    }
    
    // Buscar anos únicos
    $stmt = $pdo->prepare("SELECT DISTINCT ano FROM veiculo WHERE ano IS NOT NULL ORDER BY ano DESC");
    $stmt->execute();
    $anos = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Buscar combustíveis únicos
    $stmt = $pdo->prepare("SELECT DISTINCT combustivel FROM veiculo WHERE combustivel IS NOT NULL AND combustivel != '' ORDER BY combustivel");
    $stmt->execute();
    $combustiveis = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Buscar tipos únicos
    $stmt = $pdo->prepare("SELECT DISTINCT tipo FROM veiculo WHERE tipo IS NOT NULL AND tipo != '' ORDER BY tipo");
    $stmt->execute();
    $tipos = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Buscar cores únicas
    $stmt = $pdo->prepare("SELECT DISTINCT cor FROM veiculo WHERE cor IS NOT NULL AND cor != '' ORDER BY cor");
    $stmt->execute();
    $cores = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo json_encode([
        'success' => true,
        'marcas' => $marcas,
        'modelos' => $modelos,
        'modelosPorMarca' => $modelosPorMarca,
        'anos' => $anos,
        'combustiveis' => $combustiveis,
        'tipos' => $tipos,
        'cores' => $cores,
        'message' => 'Opções carregadas com sucesso'
    ]);
    
} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao carregar opções: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor'
    ]);
}
?>
