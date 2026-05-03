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
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Dados de filtro não fornecidos');
    }
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Construir condições de filtro
    $whereConditions = [];
    $params = [];
    
    // Filtro de período
    if ($input['periodo'] === 'custom') {
        if (!empty($input['dataInicial']) && !empty($input['dataFinal'])) {
            $whereConditions[] = "v.data_venda BETWEEN :data_inicial AND :data_final";
            $params[':data_inicial'] = $input['dataInicial'];
            $params[':data_final'] = $input['dataFinal'];
        }
    } else {
        $dias = intval($input['periodo']);
        $whereConditions[] = "v.data_venda >= DATE_SUB(CURDATE(), INTERVAL :dias DAY)";
        $params[':dias'] = $dias;
    }
    
    // Filtro de vendedor
    if (!empty($input['vendedor']) && $input['vendedor'] !== 'all') {
        $whereConditions[] = "v.id_vendedor = :vendedor";
        $params[':vendedor'] = $input['vendedor'];
    }
    
    // Filtro de categoria
    if (!empty($input['categoria']) && $input['categoria'] !== 'all') {
        $whereConditions[] = "vei.tipo = :categoria";
        $params[':categoria'] = $input['categoria'];
    }
    
    $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
    
    // Query principal para estatísticas
    $query = "
        SELECT 
            COUNT(*) as total_vendas,
            SUM(v.valor) as receita_total,
            SUM(v.valor - vei.valor_compra) as lucro_bruto,
            AVG(v.valor) as ticket_medio,
            SUM(vei.valor_compra) as custos_totais
        FROM vendas v
        LEFT JOIN veiculo vei ON v.id_veiculo = vei.id
        $whereClause
    ";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $estatisticas = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Calcular lucro líquido e margem
    $receita_total = floatval($estatisticas['receita_total'] ?? 0);
    $custos_totais = floatval($estatisticas['custos_totais'] ?? 0);
    $lucro_bruto = floatval($estatisticas['lucro_bruto'] ?? 0);
    
    $lucro_liquido = $lucro_bruto; // Simplificado - sem impostos/despesas
    $margem_lucro = $receita_total > 0 ? round(($lucro_bruto / $receita_total) * 100, 2) : 0;
    
    // Dados para gráficos
    $queryGraficos = "
        SELECT 
            DATE_FORMAT(v.data_venda, '%Y-%m-%d') as data,
            COUNT(*) as vendas_dia,
            SUM(v.valor) as receita_dia
        FROM vendas v
        LEFT JOIN veiculo vei ON v.id_veiculo = vei.id
        $whereClause
        GROUP BY DATE_FORMAT(v.data_venda, '%Y-%m-%d')
        ORDER BY v.data_venda ASC
    ";
    
    $stmt = $pdo->prepare($queryGraficos);
    $stmt->execute($params);
    $dadosGraficos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Dados por vendedor
    $queryVendedores = "
        SELECT 
            u.nome as vendedor,
            COUNT(*) as vendas,
            SUM(v.valor) as receita
        FROM vendas v
        LEFT JOIN usuario u ON v.id_vendedor = u.id
        LEFT JOIN veiculo vei ON v.id_veiculo = vei.id
        $whereClause
        GROUP BY v.id_vendedor, u.nome
        ORDER BY vendas DESC
    ";
    
    $stmt = $pdo->prepare($queryVendedores);
    $stmt->execute($params);
    $dadosVendedores = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Dados por categoria
    $queryCategorias = "
        SELECT 
            vei.tipo as categoria,
            COUNT(*) as vendas,
            SUM(v.valor) as receita
        FROM vendas v
        LEFT JOIN veiculo vei ON v.id_veiculo = vei.id
        $whereClause
        GROUP BY vei.tipo
        ORDER BY vendas DESC
    ";
    
    $stmt = $pdo->prepare($queryCategorias);
    $stmt->execute($params);
    $dadosCategorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $dados = [
        'estatisticas' => [
            'total_vendas' => intval($estatisticas['total_vendas'] ?? 0),
            'receita_total' => $receita_total,
            'lucro_bruto' => $lucro_bruto,
            'lucro_liquido' => $lucro_liquido,
            'custos_totais' => $custos_totais,
            'ticket_medio' => floatval($estatisticas['ticket_medio'] ?? 0),
            'margem_lucro' => $margem_lucro
        ],
        'graficos' => $dadosGraficos,
        'vendedores' => $dadosVendedores,
        'categorias' => $dadosCategorias
    ];
    
    echo json_encode([
        'success' => true,
        'dados' => $dados,
        'message' => 'Dados filtrados carregados com sucesso'
    ]);
    
} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao carregar dados filtrados: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
