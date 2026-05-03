<?php
header('Content-Type: application/json');
require_once '../../conexao.php';

try {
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
            throw new Exception('Período inválido');
    }

    // Consulta para obter os top vendedores - VERSÃO CORRIGIDA
    $stmt = $pdo->prepare("
        SELECT 
            ve.nome AS nome_vendedor,
            COUNT(v.id) AS total_vendas,
            SUM(v.valor) AS valor_total
        FROM 
            vendas v
        JOIN 
            usuario ve ON v.id_vendedor = ve.id
        WHERE 
            v.data_venda BETWEEN :inicio AND :hoje
        GROUP BY 
            v.id_vendedor, ve.nome
        ORDER BY 
            total_vendas DESC
        LIMIT 5
    ");
    
    $stmt->execute([':inicio' => $inicio, ':hoje' => $hoje]);
    $vendedores = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'vendedores' => $vendedores,
        'periodo_selecionado' => $periodo
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['erro' => $e->getMessage()]);
}
