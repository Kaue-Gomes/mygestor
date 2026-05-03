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
    
    // Receber dados JSON
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data) {
        throw new Exception('Dados inválidos recebidos');
    }
    
    // Validar e sanitizar dados
    $alertas_colaboradores = isset($data['alertas_colaboradores']) ? (bool)$data['alertas_colaboradores'] : true;
    $ranking_vendas = isset($data['ranking_vendas']) ? (bool)$data['ranking_vendas'] : true;
    $valor_compra = isset($data['valor_compra']) ? (bool)$data['valor_compra'] : true;
    $visualizacao_dados = isset($data['visualizacao_dados']) ? (bool)$data['visualizacao_dados'] : true;
    $notificacoes_email = isset($data['notificacoes_email']) ? (bool)$data['notificacoes_email'] : true;
    $notificacoes_push = isset($data['notificacoes_push']) ? (bool)$data['notificacoes_push'] : true;
    $alertas_vendas = isset($data['alertas_vendas']) ? (bool)$data['alertas_vendas'] : true;
    $relatorios_semanais = isset($data['relatorios_semanais']) ? (bool)$data['relatorios_semanais'] : false;
    $autenticacao_2fatores = isset($data['autenticacao_2fatores']) ? (bool)$data['autenticacao_2fatores'] : false;
    $sessao_automatica = isset($data['sessao_automatica']) ? (bool)$data['sessao_automatica'] : true;
    $log_atividades = isset($data['log_atividades']) ? (bool)$data['log_atividades'] : true;
    $tempo_sessao = isset($data['tempo_sessao']) ? (int)$data['tempo_sessao'] : 30;
    
    // Validar tempo de sessão
    if ($tempo_sessao < 5 || $tempo_sessao > 480) {
        $tempo_sessao = 30;
    }
    
    // Inserir nova configuração
    $sql = "INSERT INTO configuracoes_sistema (
        alertas_colaboradores, ranking_vendas, valor_compra, visualizacao_dados,
        notificacoes_email, notificacoes_push, alertas_vendas, relatorios_semanais,
        autenticacao_2fatores, sessao_automatica, log_atividades, tempo_sessao
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $alertas_colaboradores, $ranking_vendas, $valor_compra, $visualizacao_dados,
        $notificacoes_email, $notificacoes_push, $alertas_vendas, $relatorios_semanais,
        $autenticacao_2fatores, $sessao_automatica, $log_atividades, $tempo_sessao
    ]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Configurações salvas com sucesso'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao salvar configurações: ' . $e->getMessage()
    ]);
}
?>
