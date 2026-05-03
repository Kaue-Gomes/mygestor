<?php
// Incluir sistema de segurança
require_once '../../security/init_security.php';

// Verificar se usuário tem permissão
if (!hasPermission('view_estoque')) {
    errorResponse('Permissão insuficiente', 403);
}

// Validar entrada
$filter = $_GET['filter'] ?? 'todos';
$allowedFilters = ['todos', 'carros', 'motos', 'vendidos', 'disponiveis'];
if (!in_array($filter, $allowedFilters)) {
    errorResponse('Filtro inválido', 400);
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Parâmetros de filtro
    $filter = $_GET['filter'] ?? 'todos';
    
    // Query base
    $sql = "SELECT * FROM veiculo WHERE 1=1";
    $params = [];

    // Aplicar filtros
    switch ($filter) {
        case 'carros':
            $sql .= " AND tipo = 'carro'";
            break;
        case 'motos':
            $sql .= " AND tipo = 'moto'";
            break;
        case 'vendidos':
            $sql .= " AND status = 'VENDIDO'";
            break;
        case 'disponiveis':
            $sql .= " AND status = 'NAO VENDIDO'";
            break;
        case 'todos':
        default:
            // Sem filtro adicional
            break;
    }

    $sql .= " ORDER BY data_cadastro DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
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

        // Agrupar por marca para gráfico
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

    // Ordenar marcas por valor total
    arsort($valorPorMarca);
    $topMarcas = array_slice($valorPorMarca, 0, 10, true);

    $response = [
        'success' => true,
        'total' => $total,
        'disponiveis' => $disponiveis,
        'vendidos' => $vendidos,
        'valorTotal' => $valorTotal,
        'veiculos' => secureResponse($veiculos),
        'distribuicaoTipo' => $distribuicaoTipo,
        'valorPorMarca' => [
            'labels' => array_keys($topMarcas),
            'data' => array_values($topMarcas)
        ]
    ];

    successResponse($response);

} catch (PDOException $e) {
    error_log("Erro no endpoint get_estoque_data: " . $e->getMessage());
    errorResponse('Erro interno do servidor', 500);
} catch (Exception $e) {
    error_log("Erro geral no estoque: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor',
        'error' => $e->getMessage()
    ]);
}
?>
