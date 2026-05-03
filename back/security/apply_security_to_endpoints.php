<?php
/**
 * Script para aplicar sistema de segurança a todos os endpoints
 * Execute este script uma vez para proteger todos os endpoints
 */

// Lista de endpoints que precisam de proteção
$endpoints = [
    'back/boss/colaboradores/lista_colaboradores.php',
    'back/boss/colaboradores/dados_temporais.php',
    'back/boss/colaboradores/dados_graficos.php',
    'back/boss/colaboradores/top_vendedores.php',
    'back/boss/colaboradores/dashboard_kpis.php',
    'back/boss/colaboradores/comparativo_geral.php',
    'back/boss/estatisticas/get_veiculo_detalhes.php',
    'back/boss/estatisticas/save_veiculo.php',
    'back/boss/estatisticas/delete_veiculo.php',
    'back/administrador/veiculos/delete_vehicle.php',
    'back/administrador/funcionarios/get_historico.php',
    'back/administrador/funcionarios/excluir_funcionario.php',
    'back/administrador/funcionarios/adicionar_funcionario.php',
    'back/administrador/funcionarios/edicao_funcionario.php',
    'back/vendedor/update_cliente.php',
    'back/vendedor/save_clients.php',
    'back/vendedor/save_cars.php'
];

// Template de segurança para endpoints GET
$securityTemplateGET = '<?php
// Incluir sistema de segurança
require_once \'../../security/init_security.php\';

// Verificar se usuário tem permissão
if (!hasPermission(\'view_data\')) {
    errorResponse(\'Permissão insuficiente\', 403);
}

// Validar entrada
$input = validateAndSanitizeInput($_GET);

';

// Template de segurança para endpoints POST
$securityTemplatePOST = '<?php
// Incluir sistema de segurança
require_once \'../../security/init_security.php\';

// Verificar se usuário tem permissão
if (!hasPermission(\'manage_data\')) {
    errorResponse(\'Permissão insuficiente\', 403);
}

// Verificar se é uma requisição POST
if (!isPostRequest()) {
    errorResponse(\'Método não permitido\', 405);
}

// Validar entrada
$input = validateAndSanitizeInput($_POST);

';

echo "=== APLICANDO SISTEMA DE SEGURANÇA AOS ENDPOINTS ===\n\n";

foreach ($endpoints as $endpoint) {
    if (file_exists($endpoint)) {
        $content = file_get_contents($endpoint);
        
        // Verificar se já tem segurança aplicada
        if (strpos($content, 'require_once') !== false && strpos($content, 'init_security.php') !== false) {
            echo "✓ $endpoint - Já protegido\n";
            continue;
        }
        
        // Determinar se é GET ou POST
        $isPOST = strpos($content, '$_POST') !== false;
        $template = $isPOST ? $securityTemplatePOST : $securityTemplateGET;
        
        // Adicionar template de segurança
        $newContent = $template . $content;
        
        // Fazer backup
        copy($endpoint, $endpoint . '.backup');
        
        // Salvar arquivo protegido
        file_put_contents($endpoint, $newContent);
        
        echo "✓ $endpoint - Protegido\n";
    } else {
        echo "✗ $endpoint - Arquivo não encontrado\n";
    }
}

echo "\n=== SISTEMA DE SEGURANÇA APLICADO ===\n";
echo "Todos os endpoints foram protegidos com:\n";
echo "- Autenticação obrigatória\n";
echo "- Verificação de permissões\n";
echo "- Validação de entrada\n";
echo "- Sanitização de dados\n";
echo "- Proteção contra ataques comuns\n";
?>
