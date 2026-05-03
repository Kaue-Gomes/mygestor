<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Configurações de erro
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

require('../../conexao.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

function logError($message) {
    file_put_contents('error_log.txt', date('Y-m-d H:i:s') . " - " . $message . "\n", FILE_APPEND);
}

function calcularMetaTempo($criado_em, $periodo) {
    try {
        $data = new DateTime(date('Y-m-d', strtotime($criado_em)));
        
        // Se o período for vazio ou inválido, usar 30 dias como padrão
        if (empty($periodo) || !is_string($periodo)) {
            $data->modify("+30 days");
            return $data;
        }

        // Tentar fazer o match do regex
        if (preg_match('/^(\d+)\s*(dia|dias|mês|mes|meses|ano|anos)$/i', trim($periodo), $matches)) {
            $quantidade = (int)$matches[1];
            $unidade = strtolower($matches[2]);

            switch ($unidade) {
                case 'dia':
                case 'dias':
                    $data->modify("+{$quantidade} days");
                    break;
                case 'mês':
                case 'mes':
                case 'meses':
                    $data->modify("+{$quantidade} months");
                    break;
                case 'ano':
                case 'anos':
                    $data->modify("+{$quantidade} years");
                    break;
            }
        } else {
            // Se não conseguir fazer o match, usar 30 dias como padrão
            $data->modify("+30 days");
        }

        return $data;
    } catch (Exception $e) {
        logError("Error in calcularMetaTempo: " . $e->getMessage());
        // Em caso de erro, retornar data atual + 30 dias
        $data = new DateTime();
        $data->modify("+30 days");
        return $data;
    }
}

try {
    if (!$pdo) {
        throw new Exception("Erro na conexão com o banco de dados");
    }

    $input = json_decode(file_get_contents("php://input"), true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Erro ao decodificar JSON: " . json_last_error_msg());
    }

    $periodo_input = $input['periodo'] ?? '30dias';
    
    $hoje = date('Y-m-d');

    switch ($periodo_input) {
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
            throw new Exception('Período inválido. Use: hoje, 7dias, 30dias ou ano');
    }

    $params = [':inicio' => $inicio, ':hoje' => $hoje];

    $stmt = $pdo->prepare("SELECT * FROM metas ORDER BY criado_em DESC LIMIT 1");
    if (!$stmt->execute()) {
        throw new Exception("Erro ao buscar metas: " . implode(", ", $stmt->errorInfo()));
    }

    $meta = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Se não há meta, usar valores padrão
    if (!$meta) {
        $meta_vendas = 100; // Meta padrão de 100 vendas
        $meta_receita = 100000; // Meta padrão de R$ 100.000
        $meta_tempo = 30; // Meta padrão de 30 dias
    } else {
        $criado_em = $meta['criado_em'] ?? date('Y-m-d');
        $periodo_meta = $meta['periodo'] ?? '30 dias';
        $data_final_meta = calcularMetaTempo($criado_em, $periodo_meta);

        $data_inicio_meta = new DateTime(date('Y-m-d', strtotime($criado_em)));
        $meta_tempo = $data_inicio_meta->diff($data_final_meta)->days;

        $meta_vendas = (int)($meta['meta_vendas'] ?? 100);
        $meta_receita = (float)($meta['meta_receita'] ?? 100000);
    }

    $stats = [
        'receita_total' => 0,
        'vendas_finalizadas' => 0,
        'ticket_medio' => 0,
        'ticket_anterior' => 0,
        'tempo_medio' => 0,
        'margem_bruta' => 0
    ];

    $stmt = $pdo->prepare("SELECT SUM(valor) FROM vendas WHERE data_venda BETWEEN :inicio AND :hoje");
    $stmt->execute($params);
    $stats['receita_total'] = (float)$stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM vendas WHERE data_venda BETWEEN :inicio AND :hoje");
    $stmt->execute($params);
    $stats['vendas_finalizadas'] = (int)$stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT AVG(valor) FROM vendas WHERE data_venda BETWEEN :inicio AND :hoje");
    $stmt->execute($params);
    $stats['ticket_medio'] = (float)$stmt->fetchColumn();

    $intervalo_segundos = strtotime($hoje) - strtotime($inicio);
    $data_inicio_anterior = date('Y-m-d', strtotime("$inicio -$intervalo_segundos seconds"));
    $data_fim_anterior = date('Y-m-d', strtotime("$inicio -1 day"));

    $stmt = $pdo->prepare("SELECT AVG(valor) FROM vendas WHERE data_venda BETWEEN :inicio_ant AND :fim_ant");
    $stmt->execute([':inicio_ant' => $data_inicio_anterior, ':fim_ant' => $data_fim_anterior]);
    $stats['ticket_anterior'] = (float)$stmt->fetchColumn();

    $stmt = $pdo->prepare("
        SELECT AVG(DATEDIFF(ve.data_cadastro, v.data_venda)) 
        FROM vendas v
        JOIN veiculo ve ON ve.id = v.id_veiculo
        WHERE v.data_venda BETWEEN :inicio AND :hoje
    ");
    $stmt->execute($params);
    $stats['tempo_medio'] = (float)$stmt->fetchColumn();

    $stmt = $pdo->prepare("
        SELECT AVG((v.valor - ve.valor_compra) / ve.valor_compra * 100) as margem_media
        FROM vendas v
        JOIN veiculo ve ON ve.id = v.id_veiculo
        WHERE v.data_venda BETWEEN :inicio AND :hoje
    ");
    $stmt->execute($params);
    $stats['margem_bruta'] = (float)$stmt->fetchColumn();

    $percentuais = [
        'receita_percentual' => $meta_receita > 0 ? round(($stats['receita_total'] / $meta_receita) * 100) : 0,
        'vendas_percentual' => $meta_vendas > 0 ? round(($stats['vendas_finalizadas'] / $meta_vendas) * 100) : 0,
        'ticket_percentual' => $stats['ticket_anterior'] > 0 ? round(($stats['ticket_medio'] / $stats['ticket_anterior']) * 100) : 0,
        'tempo_percentual' => $meta_tempo > 0 ? round((1 - ($stats['tempo_medio'] / $meta_tempo)) * 100 + 50) : 0
    ];

    function variacao($atual, $anterior) {
        if ($anterior == 0) return 0;
        return round((($atual - $anterior) / $anterior) * 100, 1);
    }

    $variacoes = [
        'variacao_receita' => variacao($stats['receita_total'], $meta_receita),
        'variacao_vendas' => variacao($stats['vendas_finalizadas'], $meta_vendas),
        'variacao_ticket' => variacao($stats['ticket_medio'], $stats['ticket_anterior']),
        'variacao_tempo' => $stats['tempo_medio'] - $meta_tempo
    ];

    $response = array_merge(
        [
            'success' => true,
            'receita_total' => number_format($stats['receita_total'], 0, ',', '.'),
            'meta_receita' => number_format($meta_receita, 0, ',', '.'),
            'vendas_finalizadas' => $stats['vendas_finalizadas'],
            'meta_vendas' => $meta_vendas,
            'ticket_medio' => number_format($stats['ticket_medio'], 0, ',', '.'),
            'ticket_anterior' => number_format($stats['ticket_anterior'], 0, ',', '.'),
            'tempo_medio' => round($stats['tempo_medio'], 1),
            'meta_tempo' => $meta_tempo,
            'margem_bruta' => round($stats['margem_bruta'], 1),
            // Campos adicionais que podem estar sendo esperados pelo JavaScript
            'leads_qualificados' => 0,
            'taxa_conversao' => 0,
            'margem_setor' => 15.0
        ],
        $percentuais,
        $variacoes
    );

    echo json_encode($response);

} catch (PDOException $e) {
    logError("PDOException: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'erro' => 'Erro no banco de dados',
        'detalhes' => $e->getMessage()
    ]);
    exit;
} catch (Exception $e) {
    logError("Exception: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'erro' => $e->getMessage()
    ]);
    exit;
}
