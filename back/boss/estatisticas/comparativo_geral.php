<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Configurações de erro
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// Incluir conexão com banco
require_once '../../conexao.php';

try {
    // Capturar parâmetros
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    
    $periodo = isset($data['periodo']) ? $data['periodo'] : '30dias';
    $filtroColaborador = isset($data['colaborador']) ? $data['colaborador'] : null;
    
    // Definir filtro de período
    $wherePeriodo = "";
    switch ($periodo) {
        case 'hoje':
            $wherePeriodo = "WHERE DATE(v.data_venda) = CURDATE()";
            break;
        case '7dias':
            $wherePeriodo = "WHERE v.data_venda >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            break;
        case '30dias':
            $wherePeriodo = "WHERE v.data_venda >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
            break;
        case 'ano':
            $wherePeriodo = "WHERE YEAR(v.data_venda) = YEAR(CURDATE())";
            break;
        default:
            $wherePeriodo = "WHERE v.data_venda >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
    }
    
    // Filtro por colaborador
    $whereColaborador = "";
    if ($filtroColaborador) {
        $whereColaborador = "AND v.id_vendedor = " . intval($filtroColaborador);
    }
    
    // 1. Total de colaboradores
    $stmt = $pdo->prepare("
        SELECT 
            (SELECT COUNT(*) FROM usuario WHERE status = 'Ativo') +
            (SELECT COUNT(*) FROM administrador) as total_colaboradores
    ");
    $stmt->execute();
    $totalColaboradores = $stmt->fetch(PDO::FETCH_ASSOC)['total_colaboradores'];
    
    // 2. Total de vendas realizadas
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as total_vendas 
        FROM vendas v 
        $wherePeriodo 
        $whereColaborador
    ");
    $stmt->execute();
    $totalVendas = $stmt->fetch(PDO::FETCH_ASSOC)['total_vendas'];
    
    // 3. Receita gerada
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(v.valor), 0) as receita_total 
        FROM vendas v 
        $wherePeriodo 
        $whereColaborador
    ");
    $stmt->execute();
    $receitaTotal = $stmt->fetch(PDO::FETCH_ASSOC)['receita_total'];
    
    // 4. Quantidade de vendas por colaborador
    $stmt = $pdo->prepare("
        SELECT 
            u.nome as nome_vendedor,
            COUNT(v.id) as total_vendas,
            COALESCE(SUM(v.valor), 0) as receita_total,
            AVG(v.valor) as ticket_medio
        FROM usuario u
        LEFT JOIN vendas v ON u.id = v.id_vendedor 
            AND v.data_venda >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            $whereColaborador
        WHERE u.status = 'Ativo'
        GROUP BY u.id, u.nome
        ORDER BY total_vendas DESC, receita_total DESC
    ");
    $stmt->execute();
    $vendasPorColaborador = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 5. Dados para gráficos
    // Vendas por dia no período
    $stmt = $pdo->prepare("
        SELECT 
            DATE(v.data_venda) as data,
            COUNT(*) as vendas,
            COALESCE(SUM(v.valor), 0) as receita
        FROM vendas v 
        WHERE v.data_venda >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        $whereColaborador
        GROUP BY DATE(v.data_venda)
        ORDER BY data
    ");
    $stmt->execute();
    $vendasPorDia = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Distribuição por tipo de veículo
    $stmt = $pdo->prepare("
        SELECT 
            ve.tipo,
            COUNT(*) as quantidade,
            COALESCE(SUM(v.valor), 0) as receita
        FROM vendas v
        JOIN veiculo ve ON v.id_veiculo = ve.id
        WHERE v.data_venda >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        $whereColaborador
        GROUP BY ve.tipo
    ");
    $stmt->execute();
    $distribuicaoTipo = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Top marcas vendidas
    $stmt = $pdo->prepare("
        SELECT 
            ve.marca,
            COUNT(*) as quantidade,
            COALESCE(SUM(v.valor), 0) as receita
        FROM vendas v
        JOIN veiculo ve ON v.id_veiculo = ve.id
        WHERE v.data_venda >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        $whereColaborador
        GROUP BY ve.marca
        ORDER BY quantidade DESC, receita DESC
        LIMIT 10
    ");
    $stmt->execute();
    $topMarcas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 6. Métricas de performance
    $ticketMedio = $totalVendas > 0 ? $receitaTotal / $totalVendas : 0;
    
    // Calcular variação em relação ao período anterior
    $periodoAnterior = "";
    switch ($periodo) {
        case 'hoje':
            $periodoAnterior = "WHERE DATE(v.data_venda) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
            break;
        case '7dias':
            $periodoAnterior = "WHERE v.data_venda >= DATE_SUB(CURDATE(), INTERVAL 14 DAY) AND v.data_venda < DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            break;
        case '30dias':
            $periodoAnterior = "WHERE v.data_venda >= DATE_SUB(CURDATE(), INTERVAL 60 DAY) AND v.data_venda < DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
            break;
        case 'ano':
            $periodoAnterior = "WHERE YEAR(v.data_venda) = YEAR(CURDATE()) - 1";
            break;
    }
    
    // Vendas do período anterior
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as total_vendas_anterior, COALESCE(SUM(v.valor), 0) as receita_anterior
        FROM vendas v 
        WHERE v.data_venda >= DATE_SUB(CURDATE(), INTERVAL 60 DAY) AND v.data_venda < DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        $whereColaborador
    ");
    $stmt->execute();
    $dadosAnterior = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $variacaoVendas = $dadosAnterior['total_vendas_anterior'] > 0 ? 
        (($totalVendas - $dadosAnterior['total_vendas_anterior']) / $dadosAnterior['total_vendas_anterior']) * 100 : 0;
    
    $variacaoReceita = $dadosAnterior['receita_anterior'] > 0 ? 
        (($receitaTotal - $dadosAnterior['receita_anterior']) / $dadosAnterior['receita_anterior']) * 100 : 0;
    
    $response = [
        'success' => true,
        'dados' => [
            'total_colaboradores' => (int)$totalColaboradores,
            'total_vendas' => (int)$totalVendas,
            'receita_total' => (float)$receitaTotal,
            'ticket_medio' => (float)$ticketMedio,
            'variacao_vendas' => round($variacaoVendas, 2),
            'variacao_receita' => round($variacaoReceita, 2),
            'vendas_por_colaborador' => $vendasPorColaborador,
            'vendas_por_dia' => $vendasPorDia,
            'distribuicao_tipo' => $distribuicaoTipo,
            'top_marcas' => $topMarcas
        ]
    ];
    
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
