<?php
header('Content-Type: application/json');
require_once '../../conexao.php';

// Função para registrar logs
function logError($message) {
    $logFile = __DIR__ . '/error_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message" . PHP_EOL;
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

$data = json_decode(file_get_contents("php://input"), true);
$periodo = $data['periodo'] ?? 'ano';

$where = "";
switch ($periodo) {
    case 'hoje':
        $where = "WHERE DATE(data_venda) = CURDATE()";
        break;
    case '7dias':
        $where = "WHERE data_venda >= CURDATE() - INTERVAL 7 DAY";
        break;
    case '30dias':
        $where = "WHERE data_venda >= CURDATE() - INTERVAL 30 DAY";
        break;
    case 'ano':
        $where = "WHERE YEAR(data_venda) = YEAR(CURDATE())";
        break;
    default:
        $errorMsg = 'Período inválido: ' . $periodo;
        logError($errorMsg);
        echo json_encode(['status' => 'error', 'message' => 'Período inválido']);
        exit;
}

try {
    // Consulta para obter todos os colaboradores com informações de vendas
    $stmt = $pdo->prepare("
        SELECT 
            u.id,
            u.nome AS name,
            u.status,
            DATE_FORMAT(u.tempo_empresa, '%d/%m/%Y') AS admission_date,
            TIMESTAMPDIFF(MONTH, u.tempo_empresa, CURDATE()) AS tenure_months,
            COUNT(v.id) AS sales,
            COALESCE(SUM(v.valor), 0) AS revenue,
            CASE 
                WHEN COUNT(v.id) > 0 THEN COALESCE(SUM(v.valor) / COUNT(v.id), 0)
                ELSE 0
            END AS avg_ticket
        FROM usuario u
        LEFT JOIN vendas v ON v.id_vendedor = u.id
        $where
        GROUP BY u.id, u.nome, u.status, u.tempo_empresa
        ORDER BY u.nome ASC
    ");
    $stmt->execute();
    $colaboradores = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Formatar os dados para o frontend
    $result = array_map(function($c) {
        return [
            'id' => $c['id'],
            'name' => $c['name'],
            'tenure' => $c['tenure_months'] . ' meses',
            'sales' => $c['sales'],
            'revenue' => $c['revenue'],
            'avgTicket' => $c['avg_ticket'],
            'status' => strtolower($c['status'])
        ];
    }, $colaboradores);

    echo json_encode($result);
} catch (PDOException $e) {
    $errorMsg = 'Erro ao buscar dados dos colaboradores: ' . $e->getMessage();
    logError($errorMsg);
    echo json_encode([
        'status' => 'error', 
        'message' => 'Erro ao buscar dados dos colaboradores',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    $errorMsg = 'Erro geral: ' . $e->getMessage();
    logError($errorMsg);
    echo json_encode([
        'status' => 'error', 
        'message' => 'Ocorreu um erro inesperado',
        'error' => $e->getMessage()
    ]);
}
