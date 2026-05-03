<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Configurações de erro
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// Log para debug
error_log("Estoque endpoint principal acessado: " . date('Y-m-d H:i:s'));

// Incluir conexão com banco
require_once '../conexao.php';

try {
    error_log("Conectando ao banco de dados...");
    
    // Query para buscar veículos
    $sql = "SELECT * FROM veiculo ORDER BY data_cadastro DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $veiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    error_log("Veículos encontrados: " . count($veiculos));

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

    error_log("Resposta preparada com sucesso");
    echo json_encode($response);

} catch (PDOException $e) {
    error_log("Erro de banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro de banco de dados',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro interno: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno',
        'error' => $e->getMessage()
    ]);
}
?>
