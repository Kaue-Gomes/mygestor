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
    
    // Query para buscar vendas com detalhes
    $query = "
        SELECT 
            v.id,
            v.data_venda,
            v.valor,
            v.tipo_pagamento,
            v.valor_total,
            v.valor_parcelas,
            v.quantidade_vezes,
            v.banco,
            vei.marca,
            vei.modelo,
            vei.ano,
            vei.cor,
            vei.tipo as categoria,
            c.nome as cliente_nome,
            c.telefone as cliente_telefone,
            u.nome as vendedor_nome,
            p.tipo_pagamento as pagamento_tipo,
            p.valor_total as pagamento_valor_total,
            p.valor_parcelas as pagamento_valor_parcelas,
            p.quantidade_vezes as pagamento_quantidade_vezes,
            p.banco as pagamento_banco,
            p.status as pagamento_status
        FROM vendas v
        LEFT JOIN veiculo vei ON v.id_veiculo = vei.id
        LEFT JOIN clientes c ON v.id_cliente = c.id
        LEFT JOIN usuarios u ON v.id_vendedor = u.id
        LEFT JOIN pagamento p ON v.id = p.venda_id
        $whereClause
        ORDER BY v.data_venda DESC
    ";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Processar dados das vendas
    foreach ($vendas as &$venda) {
        // Formatar data
        $venda['data_venda_formatada'] = date('d/m/Y H:i', strtotime($venda['data_venda']));
        
        // Formatar valores
        $venda['valor_formatado'] = 'R$ ' . number_format($venda['valor'], 2, ',', '.');
        $venda['valor_total_formatado'] = $venda['valor_total'] ? 'R$ ' . number_format($venda['valor_total'], 2, ',', '.') : 'N/A';
        $venda['valor_parcelas_formatado'] = $venda['valor_parcelas'] ? 'R$ ' . number_format($venda['valor_parcelas'], 2, ',', '.') : 'N/A';
        
        // Determinar forma de pagamento
        if ($venda['pagamento_tipo']) {
            $venda['forma_pagamento'] = $venda['pagamento_tipo'];
        } elseif ($venda['tipo_pagamento']) {
            $venda['forma_pagamento'] = $venda['tipo_pagamento'];
        } else {
            $venda['forma_pagamento'] = 'Não informado';
        }
        
        // Informações do veículo
        $venda['veiculo_info'] = $venda['marca'] . ' ' . $venda['modelo'] . ' (' . $venda['ano'] . ') - ' . $venda['cor'];
    }
    
    echo json_encode([
        'success' => true,
        'vendas' => $vendas,
        'total' => count($vendas)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao buscar vendas: ' . $e->getMessage()
    ]);
}
?>
