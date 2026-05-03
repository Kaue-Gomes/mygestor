<?php
require_once '../../conexao.php';
header('Content-Type: application/json');

// Diretórios de log
$baseDir = realpath(__DIR__ . '/../../');
$logDirectory = $baseDir . '/log';

// Cria diretório de log se não existir
if (!file_exists($logDirectory)) {
    mkdir($logDirectory, 0777, true);
}

// Função para registrar logs
function registrarLogEstatisticas($msg) {
    global $logDirectory;
    $file = $logDirectory . '/estatisticas_funcionarios.log';
    $logMessage = "[" . date('Y-m-d H:i:s') . "] " . $msg . PHP_EOL;
    file_put_contents($file, $logMessage, FILE_APPEND | LOCK_EX);
}

try {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Total de funcionários
    $stmtTotal = $pdo->query("SELECT COUNT(*) AS total FROM usuario");
    $total = $stmtTotal->fetch()['total'] ?? 0;

    // Funcionários ativos
    $stmtAtivos = $pdo->query("SELECT COUNT(*) AS ativos FROM usuario WHERE status = 'ativo'");
    $ativos = $stmtAtivos->fetch()['ativos'] ?? 0;

    // Funcionários de férias
    $stmtFerias = $pdo->query("SELECT COUNT(*) AS ferias FROM usuario WHERE status = 'ferias'");
    $ferias = $stmtFerias->fetch()['ferias'] ?? 0;

    // Novos contratados na última semana
    $stmtNovos = $pdo->query("SELECT COUNT(*) AS novos FROM usuario WHERE tempo_empresa >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
    $novos = $stmtNovos->fetch()['novos'] ?? 0;

    // Resposta JSON
    echo json_encode([
        'success' => true,
        'data' => [
            'total' => (int)$total,
            'ativos' => (int)$ativos,
            'ferias' => (int)$ferias,
            'novos' => (int)$novos
        ]
    ]);

    registrarLogEstatisticas("Estatísticas carregadas com sucesso. Total: $total, Ativos: $ativos, Férias: $ferias, Novos: $novos");

} catch (Exception $e) {
    registrarLogEstatisticas("Erro ao carregar estatísticas: " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao buscar estatísticas.',
        'error' => $e->getMessage()
    ]);
}
