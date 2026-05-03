<?php
require_once '../../conexao.php';

/**
 * Função para carregar configurações do sistema
 * Esta função deve ser incluída em todas as páginas que precisam aplicar configurações
 */
function carregarConfiguracoesSistema($pdo) {
    try {
        // Verificar se a tabela existe
        $stmt = $pdo->query("SHOW TABLES LIKE 'configuracoes_sistema'");
        if ($stmt->rowCount() == 0) {
            // Criar tabela se não existir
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
            $pdo->exec($sql);
            
            // Inserir configuração padrão
            $sql = "INSERT INTO configuracoes_sistema (
                alertas_colaboradores, ranking_vendas, valor_compra, visualizacao_dados,
                notificacoes_email, notificacoes_push, alertas_vendas, relatorios_semanais,
                autenticacao_2fatores, sessao_automatica, log_atividades, tempo_sessao
            ) VALUES (TRUE, TRUE, TRUE, TRUE, TRUE, TRUE, TRUE, FALSE, FALSE, TRUE, TRUE, 30)";
            $pdo->exec($sql);
        }
        
        // Buscar configurações atuais
        $stmt = $pdo->query("SELECT * FROM configuracoes_sistema ORDER BY id DESC LIMIT 1");
        $configuracoes = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $configuracoes ?: [
            'alertas_colaboradores' => true,
            'ranking_vendas' => true,
            'valor_compra' => true,
            'visualizacao_dados' => true,
            'notificacoes_email' => true,
            'notificacoes_push' => true,
            'alertas_vendas' => true,
            'relatorios_semanais' => false,
            'autenticacao_2fatores' => false,
            'sessao_automatica' => true,
            'log_atividades' => true,
            'tempo_sessao' => 30
        ];
        
    } catch (Exception $e) {
        // Retornar configurações padrão em caso de erro
        return [
            'alertas_colaboradores' => true,
            'ranking_vendas' => true,
            'valor_compra' => true,
            'visualizacao_dados' => true,
            'notificacoes_email' => true,
            'notificacoes_push' => true,
            'alertas_vendas' => true,
            'relatorios_semanais' => false,
            'autenticacao_2fatores' => false,
            'sessao_automatica' => true,
            'log_atividades' => true,
            'tempo_sessao' => 30
        ];
    }
}

/**
 * Função para verificar se uma funcionalidade está habilitada
 */
function funcionalidadeHabilitada($configuracoes, $funcionalidade) {
    return isset($configuracoes[$funcionalidade]) ? (bool)$configuracoes[$funcionalidade] : true;
}

/**
 * Função para aplicar configurações em uma página específica
 */
function aplicarConfiguracoesNaPagina($configuracoes, $pagina) {
    $resultado = [];
    
    switch ($pagina) {
        case 'estoque':
            // Aplicar configurações específicas do estoque
            $resultado['mostrar_valor_compra'] = funcionalidadeHabilitada($configuracoes, 'valor_compra');
            $resultado['mostrar_ranking'] = funcionalidadeHabilitada($configuracoes, 'ranking_vendas');
            break;
            
        case 'colaboradores':
            // Aplicar configurações específicas dos colaboradores
            $resultado['mostrar_alertas'] = funcionalidadeHabilitada($configuracoes, 'alertas_colaboradores');
            $resultado['mostrar_ranking'] = funcionalidadeHabilitada($configuracoes, 'ranking_vendas');
            $resultado['visualizacao_completa'] = funcionalidadeHabilitada($configuracoes, 'visualizacao_dados');
            break;
            
        case 'dashboard':
            // Aplicar configurações específicas do dashboard
            $resultado['mostrar_ranking'] = funcionalidadeHabilitada($configuracoes, 'ranking_vendas');
            $resultado['mostrar_alertas'] = funcionalidadeHabilitada($configuracoes, 'alertas_vendas');
            $resultado['mostrar_relatorios'] = funcionalidadeHabilitada($configuracoes, 'relatorios_semanais');
            break;
            
        case 'vendedor':
            // Aplicar configurações específicas do vendedor
            $resultado['visualizacao_completa'] = funcionalidadeHabilitada($configuracoes, 'visualizacao_dados');
            $resultado['mostrar_ranking'] = funcionalidadeHabilitada($configuracoes, 'ranking_vendas');
            break;
            
        case 'administrador':
            // Aplicar configurações específicas do administrador
            $resultado['mostrar_alertas'] = funcionalidadeHabilitada($configuracoes, 'alertas_colaboradores');
            $resultado['mostrar_ranking'] = funcionalidadeHabilitada($configuracoes, 'ranking_vendas');
            $resultado['log_atividades'] = funcionalidadeHabilitada($configuracoes, 'log_atividades');
            break;
            
        default:
            // Configurações gerais para qualquer página
            $resultado['mostrar_alertas'] = funcionalidadeHabilitada($configuracoes, 'alertas_colaboradores');
            $resultado['mostrar_ranking'] = funcionalidadeHabilitada($configuracoes, 'ranking_vendas');
            $resultado['notificacoes_email'] = funcionalidadeHabilitada($configuracoes, 'notificacoes_email');
            $resultado['notificacoes_push'] = funcionalidadeHabilitada($configuracoes, 'notificacoes_push');
            $resultado['sessao_automatica'] = funcionalidadeHabilitada($configuracoes, 'sessao_automatica');
            $resultado['tempo_sessao'] = $configuracoes['tempo_sessao'] ?? 30;
            break;
    }
    
    return $resultado;
}

/**
 * Função para gerar JavaScript com as configurações aplicadas
 */
function gerarJavaScriptConfiguracoes($configuracoes, $pagina) {
    $configs = aplicarConfiguracoesNaPagina($configuracoes, $pagina);
    
    $js = "<script>\n";
    $js .= "// Configurações do sistema aplicadas automaticamente\n";
    $js .= "window.configuracoesSistema = " . json_encode($configs) . ";\n\n";
    
    // Aplicar configurações específicas baseadas na página
    switch ($pagina) {
        case 'estoque':
            if (!$configs['mostrar_valor_compra']) {
                $js .= "// Ocultar campo de valor de compra\n";
                $js .= "document.addEventListener('DOMContentLoaded', function() {\n";
                $js .= "    const valorCompraElements = document.querySelectorAll('[data-campo=\"valor_compra\"]');\n";
                $js .= "    valorCompraElements.forEach(el => el.style.display = 'none');\n";
                $js .= "});\n";
            }
            break;
            
        case 'colaboradores':
            if (!$configs['mostrar_ranking']) {
                $js .= "// Ocultar seções de ranking\n";
                $js .= "document.addEventListener('DOMContentLoaded', function() {\n";
                $js .= "    const rankingElements = document.querySelectorAll('[data-secao=\"ranking\"]');\n";
                $js .= "    rankingElements.forEach(el => el.style.display = 'none');\n";
                $js .= "});\n";
            }
            break;
            
        case 'dashboard':
            if (!$configs['mostrar_ranking']) {
                $js .= "// Ocultar gráficos de ranking\n";
                $js .= "document.addEventListener('DOMContentLoaded', function() {\n";
                $js .= "    const rankingCharts = document.querySelectorAll('[data-chart=\"ranking\"]');\n";
                $js .= "    rankingCharts.forEach(el => el.style.display = 'none');\n";
                $js .= "});\n";
            }
            break;
    }
    
    $js .= "</script>\n";
    
    return $js;
}

/**
 * Função para verificar se deve mostrar uma funcionalidade específica
 */
function deveMostrarFuncionalidade($configuracoes, $funcionalidade) {
    return funcionalidadeHabilitada($configuracoes, $funcionalidade);
}

// Exemplo de uso:
// $configuracoes = carregarConfiguracoesSistema($pdo);
// $configsPagina = aplicarConfiguracoesNaPagina($configuracoes, 'estoque');
// $jsConfig = gerarJavaScriptConfiguracoes($configuracoes, 'estoque');
?>
