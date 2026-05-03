<?php
require_once '../../conexao.php';
require_once 'filtros_util.php';

header('Content-Type: application/json');

$dados = json_decode(file_get_contents('php://input'), true);
if (!$dados) {
    echo json_encode(['erro' => 'Dados inválidos']);
    exit;
}

$filtros = construirFiltros($dados);
$where = $filtros['whereAtual'];
$params = $filtros['paramsAtual'];

$query = "
    SELECT 
        v.id AS id_venda,
        DATE_FORMAT(v.data_venda, '%d/%m/%Y') AS data,
        CONCAT(ve.marca, ' ', ve.modelo, ' ', ve.ano) AS veiculo,
        c.nome AS clientes,
        u.nome AS vendedor,
        v.valor AS valor_venda,
        ve.valor_compra,
        (v.valor - ve.valor_compra) AS lucro,
        ROUND(((v.valor - ve.valor_compra) / v.valor) * 100, 1) AS margem,
        v.status
    FROM vendas v
    JOIN veiculo ve ON ve.id = v.id_veiculo
    JOIN clientes c ON c.id = v.id_cliente
    JOIN usuario u ON u.id = v.id_vendedor
    $where
    ORDER BY v.data_venda DESC
";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($dados);
