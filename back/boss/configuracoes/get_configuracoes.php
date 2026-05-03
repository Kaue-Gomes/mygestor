<?php
require_once '../../conexao.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Verificar se a tabela de configurações existe
function criarTabelaConfiguracoes($pdo) {
    $sql = "CREATE TABLE IF NOT EXISTS configuracoes_sistema (
        id INT AUTO_INCREMENT PRIMARY KEY,
        alertas_colaboradores BOOLEAN DEFAULT TRUE,
        ranking_vendas BOOLEAN DEFAULT TRUE,
        valor_compra BOOLEAN DEFAULT TRUE,
        visualizacao_dados BOOLEAN DEFAULT TRUE,
        notificacoes_email BOOLEAN DEFAULT TRUE,
        notificacoes_push BOOLEAN DEFAULT TRUE,
        alertas_vendas BOOLEAN DEFAULT TRUE,
        relatorios_semanais BOOLEAN DEFAULT FALSE,
        autenticacao_2fatores BOOLEAN DEFAULT FALSE,
        sessao_automatica BOOLEAN DEFAULT TRUE,
        log_atividades BOOLEAN DEFAULT TRUE,
        tempo_sessao INT DEFAULT 30,
        data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    try {
        $pdo->exec($sql);
        
        // Verificar se já existe uma configuração
        $stmt = $pdo->query("SELECT COUNT(*) FROM configuracoes_sistema");
        $count = $stmt->fetchColumn();
        
        if ($count == 0) {
            // Inserir configuração padrão
            $sql = "INSERT INTO configuracoes_sistema (
                alertas_colaboradores, ranking_vendas, valor_compra, visualizacao_dados,
                notificacoes_email, notificacoes_push, alertas_vendas, relatorios_semanais,
                autenticacao_2fatores, sessao_automatica, log_atividades, tempo_sessao
            ) VALUES (TRUE, TRUE, TRUE, TRUE, TRUE, TRUE, TRUE, FALSE, FALSE, TRUE, TRUE, 30)";
            $pdo->exec($sql);
        }
        
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

try {
    // Criar tabela se não existir
    if (!criarTabelaConfiguracoes($pdo)) {
        throw new Exception('Erro ao criar tabela de configurações');
    }
    
    // Buscar configurações atuais
    $stmt = $pdo->query("SELECT * FROM configuracoes_sistema ORDER BY id DESC LIMIT 1");
    $configuracoes = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($configuracoes) {
        echo json_encode([
            'success' => true,
            'configuracoes' => $configuracoes
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Nenhuma configuração encontrada'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao carregar configurações: ' . $e->getMessage()
    ]);
}
?>
