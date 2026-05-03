<?php
require_once '../../conexao.php';

// ===========================================
// UTILITÁRIO PARA CONSTRUIR FILTROS DINÂMICOS
// ===========================================

function carregarOpcoesFiltros($pdo) {
    $stmtVendedores = $pdo->prepare("SELECT id, nome FROM usuario");
    $stmtVendedores->execute();
    $vendedores = $stmtVendedores->fetchAll(PDO::FETCH_ASSOC);

    $stmtCategorias = $pdo->prepare("SELECT DISTINCT categoria FROM veiculo WHERE categoria IS NOT NULL AND categoria != ''");
    $stmtCategorias->execute();
    $categorias = $stmtCategorias->fetchAll(PDO::FETCH_COLUMN);

    return [
        'vendedores' => $vendedores,
        'categorias' => $categorias
    ];
}

function construirFiltros($dados) {
    $periodo = $dados['periodo'] ?? 30;
    $vendedor = $dados['vendedor'] ?? 'all';
    $categoria = $dados['categoria'] ?? 'all';

    $dias = (int)$periodo;
    $dias_anterior = $dias * 2;

    $where = ["v.data_venda >= DATE_SUB(CURDATE(), INTERVAL :dias DAY)"];
    $params = [':dias' => $dias];

    if ($vendedor !== 'all') {
        $where[] = "v.id_vendedor = :vendedor";
        $params[':vendedor'] = $vendedor;
    }

    if ($categoria !== 'all') {
        $where[] = "ve.categoria = :categoria";
        $params[':categoria'] = $categoria;
    }

    $whereAtual = 'WHERE ' . implode(' AND ', $where);

    $whereAnterior = [
        "v.data_venda BETWEEN DATE_SUB(CURDATE(), INTERVAL :dias_anterior DAY) AND DATE_SUB(CURDATE(), INTERVAL :dias_atual DAY)"
    ];
    $paramsAnterior = [
        ':dias_anterior' => $dias_anterior,
        ':dias_atual' => $dias
    ];

    if ($vendedor !== 'all') {
        $whereAnterior[] = "v.id_vendedor = :vendedor";
        $paramsAnterior[':vendedor'] = $vendedor;
    }

    if ($categoria !== 'all') {
        $whereAnterior[] = "ve.categoria = :categoria";
        $paramsAnterior[':categoria'] = $categoria;
    }

    $whereAnt = 'WHERE ' . implode(' AND ', $whereAnterior);

    return [
        'whereAtual' => $whereAtual,
        'paramsAtual' => $params,
        'whereAnterior' => $whereAnt,
        'paramsAnterior' => $paramsAnterior,
        'periodoDias' => $dias
    ];
}

// Executa somente se for chamado diretamente
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    header('Content-Type: application/json');
    try {
        echo json_encode(carregarOpcoesFiltros($pdo));
    } catch (Exception $e) {
        echo json_encode([
            'erro' => 'Erro ao carregar filtros',
            'detalhes' => $e->getMessage()
        ]);
    }
}

