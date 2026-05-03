<?php
/**
 * Inicialização de Segurança
 * Deve ser incluído no início de todos os endpoints
 */

// Configurações de segurança do PHP
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// Configurações de sessão seguras
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_strict_mode', 1);
ini_set('session.gc_maxlifetime', 3600);

// Headers de segurança básicos
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Remover headers que podem expor informações
header_remove('X-Powered-By');
header_remove('Server');

// Incluir classes de segurança
require_once __DIR__ . '/Firewall.php';
require_once __DIR__ . '/AuthManager.php';
require_once __DIR__ . '/SecurityMiddleware.php';

// Inicializar middleware de segurança
$securityMiddleware = SecurityMiddleware::getInstance();

// Processar requisição com segurança
try {
    $securityMiddleware->processRequest();
} catch (Exception $e) {
    // Log do erro
    error_log("Erro de segurança: " . $e->getMessage());
    
    // Resposta genérica para não expor informações
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => 'Erro interno do servidor'
    ]);
    exit;
}

// Função helper para validar entrada
function validateAndSanitizeInput($data, $rules = []) {
    global $securityMiddleware;
    
    $validation = $securityMiddleware->validateInput($data, $rules);
    if (!$validation['valid']) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'Dados inválidos',
            'errors' => $validation['errors']
        ]);
        exit;
    }
    
    return $securityMiddleware->sanitizeInput($data);
}

// Função helper para resposta segura
function secureResponse($data) {
    global $securityMiddleware;
    return $securityMiddleware->secureResponse($data);
}

// Função helper para validar upload
function validateFileUpload($file, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'], $maxSize = 5242880) {
    global $securityMiddleware;
    return $securityMiddleware->validateFileUpload($file, $allowedTypes, $maxSize);
}

// Função helper para log de atividade suspeita
function logSuspiciousActivity($activity, $data = []) {
    global $securityMiddleware;
    $securityMiddleware->logSuspiciousActivity($activity, $data);
}

// Verificar se é uma requisição AJAX
function isAjaxRequest() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}

// Verificar se é uma requisição POST
function isPostRequest() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

// Verificar se é uma requisição GET
function isGetRequest() {
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

// Obter dados JSON da requisição
function getJsonInput() {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'JSON inválido'
        ]);
        exit;
    }
    
    return $data;
}

// Gerar token CSRF
function generateCSRFToken() {
    global $securityMiddleware;
    return $securityMiddleware->firewall->generateCSRFToken();
}

// Verificar se usuário está autenticado
function isAuthenticated() {
    global $securityMiddleware;
    return $securityMiddleware->authManager->isAuthenticated();
}

// Obter usuário atual
function getCurrentUser() {
    global $securityMiddleware;
    return $securityMiddleware->authManager->getCurrentUser();
}

// Verificar permissão
function hasPermission($permission) {
    global $securityMiddleware;
    return $securityMiddleware->authManager->hasPermission($permission);
}

// Função para redirecionamento seguro
function secureRedirect($url) {
    // Validar URL
    if (!filter_var($url, FILTER_VALIDATE_URL) && !preg_match('/^[a-zA-Z0-9\/\-_\.]+$/', $url)) {
        $url = '/';
    }
    
    header("Location: $url");
    exit;
}

// Função para resposta JSON segura
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode(secureResponse($data));
    exit;
}

// Função para resposta de erro
function errorResponse($message, $statusCode = 400) {
    jsonResponse([
        'status' => 'error',
        'message' => $message
    ], $statusCode);
}

// Função para resposta de sucesso
function successResponse($data = [], $message = 'Operação realizada com sucesso') {
    jsonResponse([
        'status' => 'success',
        'message' => $message,
        'data' => $data
    ]);
}

// Configurações de timezone
date_default_timezone_set('America/Sao_Paulo');

// Configurações de locale
setlocale(LC_ALL, 'pt_BR.UTF-8', 'Portuguese_Brazil.1252');

// Função para limpar dados sensíveis da memória
function clearSensitiveData(&$data) {
    if (is_array($data)) {
        foreach ($data as $key => &$value) {
            if (in_array($key, ['senha', 'password', 'token', 'secret'])) {
                $value = '***REDACTED***';
            } else {
                clearSensitiveData($value);
            }
        }
    }
}

// Registrar função para limpar dados sensíveis no final da execução
register_shutdown_function(function() {
    // Limpar variáveis sensíveis
    unset($_POST['senha']);
    unset($_POST['password']);
    unset($_GET['token']);
    unset($_REQUEST['secret']);
});

// Log de início de requisição
if (function_exists('logSuspiciousActivity')) {
    logSuspiciousActivity('REQUEST_START', [
        'method' => $_SERVER['REQUEST_METHOD'] ?? 'Unknown',
        'uri' => $_SERVER['REQUEST_URI'] ?? 'Unknown',
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown'
    ]);
}
