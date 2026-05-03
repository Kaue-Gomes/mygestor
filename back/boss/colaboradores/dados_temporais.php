<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido']);
    exit;
}

require_once '../../conexao.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);
$periodo = isset($data['periodo']) ? htmlspecialchars(strip_tags(trim($data['periodo']))) : '30dias';

try {
    if (!isset($pdo) || !$pdo instanceof PDO) {
        throw new Exception("Conexão PDO não está definida corretamente.");
    }

    // Dados temporais agrupados por período
    $temporalData = [];
    
    switch ($periodo) {
        case 'hoje':
            $query = "SELECT 
                        HOUR(data_venda) as periodo,
                        SUM(valor) as total
                      FROM vendas
                      WHERE DATE(data_venda) = CURDATE()
                      GROUP BY HOUR(data_venda)
                      ORDER BY periodo";
            break;
            
        case '7dias':
            $query = "SELECT 
                        DATE(data_venda) as periodo,
                        SUM(valor) as total
                      FROM vendas
                      WHERE data_venda >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                      GROUP BY DATE(data_venda)
                      ORDER BY periodo";
            break;
            
        case '15dias':
            $query = "SELECT 
                        DATE(data_venda) as periodo,
                        SUM(valor) as total
                      FROM vendas
                      WHERE data_venda >= DATE_SUB(CURDATE(), INTERVAL 15 DAY)
                      GROUP BY DATE(data_venda)
                      ORDER BY periodo";
            break;
            
        case '30dias':
            $query = "SELECT 
                        WEEK(data_venda, 1) as periodo,
                        SUM(valor) as total
                      FROM vendas
                      WHERE data_venda >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                      GROUP BY WEEK(data_venda, 1)
                      ORDER BY periodo";
            break;
            
        case 'ano':
            $query = "SELECT 
                        MONTH(data_venda) as periodo,
                        SUM(valor) as total
                      FROM vendas
                      WHERE YEAR(data_venda) = YEAR(CURDATE())
                      GROUP BY MONTH(data_venda)
                      ORDER BY periodo";
            break;
            
        default:
            throw new Exception("Período inválido");
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $temporalData = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Formatar os períodos para exibição
    $formattedData = [];
    foreach ($temporalData as $item) {
        switch ($periodo) {
            case 'hoje':
                $label = sprintf("%02d:00", $item['periodo']);
                break;
            case '7dias':
            case '15dias':
                $date = new DateTime($item['periodo']);
                $label = $date->format('d/m');
                break;
            case '30dias':
                $label = "Semana " . $item['periodo'];
                break;
            case 'ano':
                $label = DateTime::createFromFormat('!m', $item['periodo'])->format('F');
                break;
        }
        
        $formattedData[] = [
            'periodo' => $label,
            'total' => (float)$item['total']
        ];
    }

    // Consulta para desempenho por tempo de casa
    $tenureQuery = "
        SELECT 
            CASE 
                WHEN TIMESTAMPDIFF(MONTH, u.tempo_empresa, CURDATE()) < 7 THEN '0-6 meses'
                WHEN TIMESTAMPDIFF(MONTH, u.tempo_empresa, CURDATE()) BETWEEN 7 AND 12 THEN '7-12 meses'
                WHEN TIMESTAMPDIFF(YEAR, u.tempo_empresa, CURDATE()) BETWEEN 1 AND 2 THEN '1-2 anos'
                WHEN TIMESTAMPDIFF(YEAR, u.tempo_empresa, CURDATE()) BETWEEN 3 AND 4 THEN '3-4 anos'
                ELSE '5+ anos'
            END as tempo,
            SUM(v.valor) as total
        FROM vendas v
        JOIN usuario u ON v.id_vendedor = u.id
        GROUP BY tempo
        ORDER BY tempo;
    ";

    $tenureStmt = $pdo->prepare($tenureQuery);
    $tenureStmt->execute();
    $tenureData = $tenureStmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'temporal_data' => $formattedData,
        'periodo' => $periodo,
        'total_geral' => array_sum(array_column($formattedData, 'total')),
        'tenure_performance' => $tenureData
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Server error',
        'message' => $e->getMessage()
    ]);
}
