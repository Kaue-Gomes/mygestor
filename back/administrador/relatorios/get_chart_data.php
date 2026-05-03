<?php
require_once '../../conexao.php';
require_once 'filtros_util.php';

header('Content-Type: application/json');

$dados = json_decode(file_get_contents("php://input"), true);
if (!$dados) {
    echo json_encode(['erro' => 'Dados inválidos']);
    exit;
}

$filtros = construirFiltros($dados);
$where = $filtros['whereAtual'];
$params = $filtros['paramsAtual'];

// ================================
// GRÁFICO: VENDAS / RECEITA SEMANAL
// ================================
$query = "
    SELECT 
        WEEK(v.data_venda, 1) AS semana,
        SUM(v.valor) AS receita,
        COUNT(v.id) AS total_vendas
    FROM vendas v
    INNER JOIN veiculo ve ON ve.id = v.id_veiculo
    $where
    GROUP BY WEEK(v.data_venda, 1)
    ORDER BY semana
";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

$labels = [];
$vendas = [];
$receita = [];

foreach ($result as $linha) {
    $labels[] = 'Semana ' . $linha['semana'];
    $vendas[] = (int)$linha['total_vendas'];
    $receita[] = (float)$linha['receita'];
}

// ================================
// GRÁFICO: VENDAS POR CATEGORIA
// ================================
$queryCat = "
    SELECT ve.categoria, COUNT(v.id) AS total
    FROM vendas v
    INNER JOIN veiculo ve ON ve.id = v.id_veiculo
    $where
    GROUP BY ve.categoria
    ORDER BY total DESC
";

$stmt = $pdo->prepare($queryCat);
$stmt->execute($params);
$resultCat = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categorias = [];
$valoresCat = [];

foreach ($resultCat as $linha) {
    $categorias[] = $linha['categoria'];
    $valoresCat[] = (int)$linha['total'];
}

// ================================
// GRÁFICO: FLUXO DE CAIXA (RECEITA X CUSTO POR SEMANA)
// ================================
$queryFluxo = "
    SELECT 
        WEEK(v.data_venda, 1) AS semana,
        SUM(v.valor) AS receita,
        SUM(COALESCE(ve.valor_compra, 0)) AS custo
    FROM vendas v
    INNER JOIN veiculo ve ON ve.id = v.id_veiculo
    $where
    GROUP BY WEEK(v.data_venda, 1)
    ORDER BY semana
";

$stmt = $pdo->prepare($queryFluxo);
$stmt->execute($params);
$resultFluxo = $stmt->fetchAll(PDO::FETCH_ASSOC);

$fluxoReceita = [];
$fluxoCusto = [];

foreach ($resultFluxo as $linha) {
    $fluxoReceita[] = (float)$linha['receita'];
    $fluxoCusto[] = (float)$linha['custo'];
}

// ================================
// GRÁFICO: ANÁLISE DE CUSTOS (POR CATEGORIA)
// ================================
$queryCustos = "
    SELECT ve.categoria, SUM(COALESCE(ve.valor_compra, 0)) AS total_custo
    FROM vendas v
    INNER JOIN veiculo ve ON ve.id = v.id_veiculo
    $where
    GROUP BY ve.categoria
    ORDER BY total_custo DESC
";

$stmt = $pdo->prepare($queryCustos);
$stmt->execute($params);
$resultCusto = $stmt->fetchAll(PDO::FETCH_ASSOC);

$custoCategorias = [];
$valoresCusto = [];

foreach ($resultCusto as $linha) {
    $custoCategorias[] = $linha['categoria'];
    $valoresCusto[] = (float)$linha['total_custo'];
}

// ================================
// RETORNA TUDO
// ================================
echo json_encode([
    'labels' => $labels,
    'vendas' => $vendas,
    'receita' => $receita,
    'categorias' => $categorias,
    'valoresCategoria' => $valoresCat,
    'fluxoReceita' => $fluxoReceita,
    'fluxoCusto' => $fluxoCusto,
    'custoCategorias' => $custoCategorias,
    'valoresCusto' => $valoresCusto
]);
