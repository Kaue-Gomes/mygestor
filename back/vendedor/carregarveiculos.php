<?php
// backend/veiculos.php

require_once '../conexao.php'; // Conexão com o banco de dados (PDO)

// Cabeçalho para retorno JSON e CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Ajuste conforme necessário

// Filtros opcionais
$tipo = $_GET['tipo'] ?? '';
$marca = $_GET['marca'] ?? '';
$ano = $_GET['ano'] ?? '';
$modelo = $_GET['modelo'] ?? '';

// Construção da query com filtros
$sql = "SELECT * FROM veiculo WHERE status = 'NAO VENDIDO'";
$params = [];

if ($tipo !== '') {
    $sql .= " AND tipo = :tipo";
    $params[':tipo'] = $tipo;
}
if ($marca !== '') {
    $sql .= " AND marca = :marca";
    $params[':marca'] = $marca;
}
if ($ano !== '') {
    $sql .= " AND ano = :ano";
    $params[':ano'] = $ano;
}
if ($modelo !== '') {
    $sql .= " AND modelo LIKE :modelo";
    $params[':modelo'] = "%$modelo%";
}

try {
    // Execução da query principal
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $veiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Estatísticas
    $stats = [
        'totalEstoque' => (int) $pdo->query("SELECT COUNT(*) FROM veiculo WHERE status = 'NAO VENDIDO'")->fetchColumn(),
        'carros' => (int) $pdo->query("SELECT COUNT(*) FROM veiculo WHERE tipo = 'carro' AND status = 'NAO VENDIDO'")->fetchColumn(),
        'motos' => (int) $pdo->query("SELECT COUNT(*) FROM veiculo WHERE tipo = 'moto' AND status = 'NAO VENDIDO'")->fetchColumn()
    ];

    // Filtros dinâmicos adicionais (marcas e anos disponíveis)
    $filtros = [];

    // Buscar marcas únicas filtrando por modelo e status
    $sqlMarcas = "SELECT DISTINCT marca FROM veiculo WHERE status = 'NAO VENDIDO'";
    $paramsFiltro = [];
    if ($modelo !== '') {
        $sqlMarcas .= " AND modelo LIKE :modelo";
        $paramsFiltro[':modelo'] = "%$modelo%";
    }
    $sqlMarcas .= " ORDER BY marca ASC";
    $stmtMarcas = $pdo->prepare($sqlMarcas);
    $stmtMarcas->execute($paramsFiltro);
    $filtros['marcas'] = $stmtMarcas->fetchAll(PDO::FETCH_COLUMN);

    // Buscar anos únicos com base no modelo e status
    $sqlAnos = "SELECT DISTINCT ano FROM veiculo WHERE status = 'NAO VENDIDO'";
    if ($modelo !== '') {
        $sqlAnos .= " AND modelo LIKE :modelo";
    }
    $sqlAnos .= " ORDER BY ano DESC";
    $stmtAnos = $pdo->prepare($sqlAnos);
    $stmtAnos->execute($paramsFiltro);
    $filtros['anos'] = $stmtAnos->fetchAll(PDO::FETCH_COLUMN);

    // Resposta
    echo json_encode([
        'status' => 'success',
        'veiculo' => $veiculos,
        'estatisticas' => $stats,
        'filtros' => $filtros
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'mensagem' => 'Erro ao buscar veículos: ' . $e->getMessage()
    ]);
}
?>
