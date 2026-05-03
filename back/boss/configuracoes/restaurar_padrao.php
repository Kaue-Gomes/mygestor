<?php
require_once '../../conexao.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

try {
    // Limpar todas as configurações existentes
    $sql = "DELETE FROM configuracoes_sistema";
    $pdo->exec($sql);
    
    // Inserir configuração padrão
    $sql = "INSERT INTO configuracoes_sistema (
        alertas_colaboradores, ranking_vendas, valor_compra, visualizacao_dados,
        notificacoes_email, notificacoes_push, alertas_vendas, relatorios_semanais,
        autenticacao_2fatores, sessao_automatica, log_atividades, tempo_sessao
    ) VALUES (TRUE, TRUE, TRUE, TRUE, TRUE, TRUE, TRUE, FALSE, FALSE, TRUE, TRUE, 30)";
    
    $pdo->exec($sql);
    
    echo json_encode([
        'success' => true,
        'message' => 'Configurações restauradas para o padrão'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao restaurar configurações: ' . $e->getMessage()
    ]);
}
?>
