<?php
require_once '../../conexao.php';

header('Content-Type: application/json');

// Função para escrever no arquivo de log
function writeLog($message) {
    $logDir = '../../log';
    if (!file_exists($logDir)) {
        mkdir($logDir, 0755, true);
    }
    $logFile = $logDir . '/veiculos_delete.log';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message" . PHP_EOL;
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

if (!isset($_POST['id'])) {
    writeLog("Tentativa de exclusão sem fornecer ID do veículo");
    echo json_encode(['success' => false, 'message' => 'ID do veículo não fornecido.']);
    exit;
}

$id = intval($_POST['id']);
writeLog("Iniciando processo de exclusão para veículo ID: $id");

try {
    // Verifica se há vendas associadas a esse veículo
    $sqlCheck = "SELECT COUNT(*) FROM vendas WHERE id_veiculo = :id";
    writeLog("Preparando SQL: $sqlCheck com parâmetro id=$id");
    
    $check = $pdo->prepare($sqlCheck);
    $check->bindParam(':id', $id, PDO::PARAM_INT);
    $check->execute();

    $count = $check->fetchColumn();
    writeLog("Resultado da verificação de vendas: $count venda(s) encontrada(s) para o veículo ID $id");
    
    if ($count > 0) {
        // Exclui as vendas relacionadas primeiro
        $sqlDeleteVendas = "DELETE FROM vendas WHERE id_veiculo = :id";
        writeLog("Excluindo $count venda(s) relacionada(s) ao veículo ID $id");
        
        $deleteVendas = $pdo->prepare($sqlDeleteVendas);
        $deleteVendas->bindParam(':id', $id, PDO::PARAM_INT);
        $deleteVendas->execute();
        
        $rowsVendas = $deleteVendas->rowCount();
        writeLog("Venda(s) excluída(s) com sucesso: $rowsVendas linha(s)");
    }

    // Agora exclui o veículo
    $sqlDelete = "DELETE FROM veiculo WHERE id = :id";
    writeLog("Preparando SQL de exclusão do veículo: $sqlDelete com parâmetro id=$id");
    
    $stmt = $pdo->prepare($sqlDelete);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        $rowsAffected = $stmt->rowCount();
        writeLog("SUCESSO - Veículo ID $id excluído. Linhas afetadas: $rowsAffected");
        echo json_encode([
            'success' => true,
            'message' => 'Veículo e vendas associadas excluídos com sucesso.'
        ]);
    } else {
        writeLog("FALHA - Erro ao executar DELETE para veículo ID $id");
        echo json_encode([
            'success' => false,
            'message' => 'Erro ao excluir o veículo.'
        ]);
    }
} catch (PDOException $e) {
    $errorCode = $e->getCode();
    $errorMsg = $e->getMessage();
    writeLog("ERRO PDO ao tentar excluir veículo ID $id - Código: $errorCode - Mensagem: $errorMsg");
    
    if ($e->getCode() == 23000) {
        writeLog("ERRO DE INTEGRIDADE - Veículo ID $id está vinculado a outras informações no sistema");
        echo json_encode([
            'success' => false,
            'message' => 'Não é possível excluir o veículo pois está vinculado a outra informação no sistema.'
        ]);
    } else {
        writeLog("ERRO INESPERADO - Veículo ID $id - Detalhes: $errorMsg");
        echo json_encode([
            'success' => false,
            'message' => 'Erro inesperado: ' . $e->getMessage()
        ]);
    }
}
