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
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verificar se as colunas existem
    $stmt = $pdo->prepare("SHOW COLUMNS FROM metas");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $hasTipoMeta = in_array('tipo_meta', $columns);
    $hasTempoMedioEstoque = in_array('tempo_medio_estoque', $columns);
    $hasTempoMedio = in_array('tempo_medio', $columns);
    
    // Total de metas
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM metas");
    $stmt->execute();
    $totalMetas = $stmt->fetchColumn();
    
    // Metas ativas (considerando todas como ativas por enquanto)
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM metas");
    $stmt->execute();
    $metasAtivas = $stmt->fetchColumn();
    
    // Meta de vendas atual (média das metas de vendas)
    $stmt = $pdo->prepare("SELECT AVG(meta_vendas) as media FROM metas");
    $stmt->execute();
    $metaVendasAtual = round($stmt->fetchColumn(), 0);
    
    // Meta de receita atual (soma das metas de receita)
    $stmt = $pdo->prepare("SELECT SUM(meta_receita) as total FROM metas");
    $stmt->execute();
    $metaReceitaAtual = $stmt->fetchColumn();
    
    // Tempo médio de estoque (média dos tempos definidos)
    if ($hasTempoMedioEstoque) {
        $stmt = $pdo->prepare("SELECT AVG(tempo_medio_estoque) as media FROM metas WHERE tempo_medio_estoque IS NOT NULL");
        $stmt->execute();
        $tempoMedioEstoque = round($stmt->fetchColumn(), 1);
    } elseif ($hasTempoMedio) {
        $stmt = $pdo->prepare("SELECT AVG(tempo_medio) as media FROM metas WHERE tempo_medio IS NOT NULL");
        $stmt->execute();
        $tempoMedioEstoque = round($stmt->fetchColumn(), 1);
    } else {
        $tempoMedioEstoque = null;
    }
    
    // Distribuição por tipo de meta
    if ($hasTipoMeta) {
        $stmt = $pdo->prepare("
            SELECT tipo_meta, COUNT(*) as quantidade
            FROM metas
            GROUP BY tipo_meta
            ORDER BY quantidade DESC
        ");
        $stmt->execute();
        $distribuicaoTipo = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $distribuicaoTipo = [['tipo_meta' => 'individual', 'quantidade' => $totalMetas]];
    }
    
    // Distribuição por período
    $stmt = $pdo->prepare("
        SELECT periodo, COUNT(*) as quantidade
        FROM metas
        GROUP BY periodo
        ORDER BY quantidade DESC
    ");
    $stmt->execute();
    $distribuicaoPeriodo = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Top vendedores com metas (apenas metas individuais)
    if ($hasTipoMeta) {
        $stmt = $pdo->prepare("
            SELECT 
                u.nome as nome_vendedor,
                COUNT(m.id) as total_metas,
                AVG(m.meta_vendas) as media_vendas,
                SUM(m.meta_receita) as total_receita,
                AVG(" . ($hasTempoMedioEstoque ? 'm.tempo_medio_estoque' : ($hasTempoMedio ? 'm.tempo_medio' : 'NULL')) . ") as tempo_medio_estoque
            FROM metas m
            LEFT JOIN usuario u ON m.id_vendedor = u.id
            WHERE m.tipo_meta = 'individual'
            GROUP BY m.id_vendedor, u.nome
            ORDER BY total_metas DESC, total_receita DESC
            LIMIT 5
        ");
    } else {
        $stmt = $pdo->prepare("
            SELECT 
                u.nome as nome_vendedor,
                COUNT(m.id) as total_metas,
                AVG(m.meta_vendas) as media_vendas,
                SUM(m.meta_receita) as total_receita,
                AVG(" . ($hasTempoMedioEstoque ? 'm.tempo_medio_estoque' : ($hasTempoMedio ? 'm.tempo_medio' : 'NULL')) . ") as tempo_medio_estoque
            FROM metas m
            LEFT JOIN usuario u ON m.id_vendedor = u.id
            GROUP BY m.id_vendedor, u.nome
            ORDER BY total_metas DESC, total_receita DESC
            LIMIT 5
        ");
    }
    $stmt->execute();
    $topVendedores = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Metas globais
    if ($hasTipoMeta) {
        $stmt = $pdo->prepare("
            SELECT 
                periodo,
                meta_vendas,
                meta_receita,
                " . ($hasTempoMedioEstoque ? 'tempo_medio_estoque' : ($hasTempoMedio ? 'tempo_medio as tempo_medio_estoque' : 'NULL as tempo_medio_estoque')) . ",
                criado_em
            FROM metas
            WHERE tipo_meta = 'global'
            ORDER BY criado_em DESC
        ");
        $stmt->execute();
        $metasGlobais = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $metasGlobais = [];
    }
    
    $estatisticas = [
        'totalMetas' => $totalMetas,
        'metasAtivas' => $metasAtivas,
        'metaVendasAtual' => $metaVendasAtual,
        'metaReceitaAtual' => $metaReceitaAtual,
        'tempoMedioEstoque' => $tempoMedioEstoque,
        'distribuicaoTipo' => $distribuicaoTipo,
        'distribuicaoPeriodo' => $distribuicaoPeriodo,
        'topVendedores' => $topVendedores,
        'metasGlobais' => $metasGlobais
    ];
    
    echo json_encode([
        'success' => true,
        'data' => $estatisticas,
        'message' => 'Estatísticas carregadas com sucesso'
    ]);
    
} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao carregar estatísticas: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor'
    ]);
}
?>
