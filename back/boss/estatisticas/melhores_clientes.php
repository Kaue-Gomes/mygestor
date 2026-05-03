<?php
header('Content-Type: application/json');
require_once '../../conexao.php';

// Recebe JSON com período (ex: hoje, 7dias, 30dias, ano)
$input = json_decode(file_get_contents('php://input'), true);
$periodo = $input['periodo'] ?? '30dias';

$hoje = date('Y-m-d');
$inicio = '';

switch ($periodo) {
    case 'hoje':
        $inicio = $hoje;
        break;
    case '7dias':
        $inicio = date('Y-m-d', strtotime('-7 days'));
        break;
    case '30dias':
        $inicio = date('Y-m-d', strtotime('-30 days'));
        break;
    case 'ano':
        $inicio = date('Y-01-01');
        break;
    default:
        echo json_encode(['status' => 'error', 'message' => 'Período inválido. Use: hoje, 7dias, 30dias ou ano']);
        exit;
}

$mostrarTodos = isset($input['mostrar_todos']) && $input['mostrar_todos'] ? true : false;

try {
    $stmt = $pdo->prepare("
        SELECT 
            c.id,
            c.nome,
            c.email,
            COUNT(v.id) AS total_compras,
            SUM(v.valor) AS valor_total,
            MAX(v.data_venda) AS ultima_compra
        FROM clientes c
        JOIN vendas v ON v.id_cliente = c.id
        WHERE v.data_venda BETWEEN :inicio AND :hoje
        GROUP BY c.id
        ORDER BY valor_total DESC
        ".($mostrarTodos ? "" : "LIMIT 5")."
    ");
    $stmt->execute([
        ':inicio' => $inicio,
        ':hoje' => $hoje
    ]);

    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($clientes as &$cliente) {
        $cliente['valor_total_formatado'] = 'R$ ' . number_format($cliente['valor_total'], 2, ',', '.');
        $cliente['ultima_compra_formatada'] = date('d/m/Y', strtotime($cliente['ultima_compra']));
        $nome = explode(' ', $cliente['nome']);
        $iniciais = strtoupper(substr($nome[0], 0, 1) . (isset($nome[1]) ? substr($nome[1], 0, 1) : ''));
        $cliente['iniciais'] = $iniciais;
    }

    echo json_encode([
        'status' => 'success',
        'data' => $clientes,
        'periodo' => $periodo
    ]);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
