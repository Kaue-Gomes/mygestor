<?php
date_default_timezone_set('America/Sao_Paulo'); // Ajuste conforme seu fuso horário

// Cria o diretório de logs, se não existir
$logDir = __DIR__ . '/logs';
if (!file_exists($logDir)) {
    mkdir($logDir, 0755, true);
}

// Cria o arquivo de log (um por dia)
$logFile = $logDir . '/erro_' . date('Y-m-d') . '.log';

// Captura os dados
$erro = isset($_POST['erro']) ? $_POST['erro'] : 'Erro não especificado';
$origem = isset($_POST['origem']) ? $_POST['origem'] : 'Origem desconhecida';
$dataHora = date('Y-m-d H:i:s');

// Monta a linha de log
$linhaLog = "[$dataHora] Origem: $origem - Erro: $erro\n";

// Grava o erro no arquivo
file_put_contents($logFile, $linhaLog, FILE_APPEND);

// Retorna status para frontend (opcional)
http_response_code(200);
echo json_encode(['status' => 'logged']);
$linhaLog = "[$dataHora] Origem: $origem - Erro: $erro\nPOST: " . print_r($_POST, true) . "\n\n";
