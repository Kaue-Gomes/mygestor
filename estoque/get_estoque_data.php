<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Configurações de erro
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// Configurações de banco de dados
$host = 'localhost';
$dbname = 'mygestor_example';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Query para buscar veículos
    $sql = "SELECT * FROM veiculo ORDER BY data_cadastro DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $veiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calcular estatísticas
    $total = count($veiculos);
    $disponiveis = 0;
    $vendidos = 0;
    $valorTotal = 0;
    $carros = 0;
    $motos = 0;
    $valorPorMarca = [];

    foreach ($veiculos as $veiculo) {
        if ($veiculo['status'] === 'NAO VENDIDO') {
            $disponiveis++;
        } else {
            $vendidos++;
        }

        $valorTotal += (float)$veiculo['valor_compra'];

        if ($veiculo['tipo'] === 'carro') {
            $carros++;
        } else {
            $motos++;
        }

        // Agrupar por marca
        $marca = $veiculo['marca'];
        if (!isset($valorPorMarca[$marca])) {
            $valorPorMarca[$marca] = 0;
        }
        $valorPorMarca[$marca] += (float)$veiculo['valor_compra'];
    }

    // Preparar dados para gráficos
    $distribuicaoTipo = [
        'carros' => $carros,
        'motos' => $motos
    ];

    // Top 10 marcas
    arsort($valorPorMarca);
    $topMarcas = array_slice($valorPorMarca, 0, 10, true);

    $response = [
        'success' => true,
        'total' => $total,
        'disponiveis' => $disponiveis,
        'vendidos' => $vendidos,
        'valorTotal' => $valorTotal,
        'veiculos' => $veiculos,
        'distribuicaoTipo' => $distribuicaoTipo,
        'valorPorMarca' => [
            'labels' => array_keys($topMarcas),
            'data' => array_values($topMarcas)
        ]
    ];

    echo json_encode($response);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro de banco de dados',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno',
        'error' => $e->getMessage()
    ]);
}
?>
