<?php
require_once '../../conexao.php';
require_once 'filtros_util.php'; // importa lógica dos filtros
header('Content-Type: application/json');

$dados = json_decode(file_get_contents("php://input"), true);

// Constrói os filtros com base nos dados recebidos
$filtros = construirFiltros($dados);

// Desestrutura os WHEREs e parâmetros
$whereClause = $filtros['whereAtual'];
$params = $filtros['paramsAtual'];
$prevWhereClause = $filtros['whereAnterior'];
$paramsAnterior = $filtros['paramsAnterior'];

// =======================
// Função que executa a query principal
// =======================
function fetchDados($pdo, $whereClause, $params) {
    $query = "
        SELECT 
            COUNT(v.id) AS total_vendas,
            SUM(v.valor) AS receita_total,
            AVG(v.valor) AS ticket_medio,
            SUM(v.valor - COALESCE(ve.valor_compra, 0)) AS lucro_bruto
        FROM vendas v
        INNER JOIN veiculo ve ON ve.id = v.id_veiculo
        $whereClause
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// =======================
// Função que executa a query de custos
// =======================
function fetchCustos($pdo, $whereClause, $params) {
    $query = "
        SELECT SUM(COALESCE(ve.valor_compra, 0)) AS custo_total
        FROM vendas v
        INNER JOIN veiculo ve ON ve.id = v.id_veiculo
        $whereClause
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Executa as consultas principais
$dadosAtuais = fetchDados($pdo, $whereClause, $params);
$dadosAnteriores = fetchDados($pdo, $prevWhereClause, $paramsAnterior);

// Executa as consultas de custos
$custosAtuais = fetchCustos($pdo, $whereClause, $params);
$custosAnteriores = fetchCustos($pdo, $prevWhereClause, $paramsAnterior);

// Calcula a % de crescimento
function calcularPorcentagem($atual, $anterior) {
    if ($anterior == 0 || $anterior === null) return null;
    return round((($atual - $anterior) / $anterior) * 100, 1);
}

// Cálculo de lucro líquido e margem
$lucro_liquido = ($dadosAtuais['lucro_bruto'] ?? 0);
$receita_total = ($dadosAtuais['receita_total'] ?? 0);
$margem_lucro = $receita_total > 0 ? round(($lucro_liquido / $receita_total) * 100, 1) : null;

$lucro_anterior = ($dadosAnteriores['lucro_bruto'] ?? 0);
$receita_anterior = ($dadosAnteriores['receita_total'] ?? 0);
$margem_anterior = $receita_anterior > 0 ? round(($lucro_anterior / $receita_anterior) * 100, 1) : null;

// Retorna resposta formatada
$response = [
    'total_vendas' => (int)($dadosAtuais['total_vendas']),
    'receita_total' => number_format($dadosAtuais['receita_total'] ?? 0, 2, ',', '.'),
    'ticket_medio' => number_format($dadosAtuais['ticket_medio'] ?? 0, 2, ',', '.'),
    'lucro_bruto' => number_format($dadosAtuais['lucro_bruto'] ?? 0, 2, ',', '.'),
    'lucro_liquido' => number_format($lucro_liquido, 2, ',', '.'),
    'custos_totais' => number_format($custosAtuais['custo_total'] ?? 0, 2, ',', '.'),
    'margem_lucro' => $margem_lucro,
    'porcentagens' => [
        'total_vendas' => calcularPorcentagem($dadosAtuais['total_vendas'], $dadosAnteriores['total_vendas']),
        'receita_total' => calcularPorcentagem($dadosAtuais['receita_total'], $dadosAnteriores['receita_total']),
        'ticket_medio' => calcularPorcentagem($dadosAtuais['ticket_medio'], $dadosAnteriores['ticket_medio']),
        'lucro_bruto' => calcularPorcentagem($dadosAtuais['lucro_bruto'], $dadosAnteriores['lucro_bruto']),
        'lucro_liquido' => calcularPorcentagem($lucro_liquido, $lucro_anterior),
        'custos_totais' => calcularPorcentagem($custosAtuais['custo_total'], $custosAnteriores['custo_total']),
        'margem_lucro' => calcularPorcentagem($margem_lucro, $margem_anterior),
    ]
];

echo json_encode($response);
