<?php
/**
 * Sistema de Firewall para Proteção da Aplicação
 * Implementa múltiplas camadas de segurança
 */

class Firewall {
    private static $instance = null;
    private $blockedIPs = [];
    private $rateLimitData = [];
    private $securityLogFile;
    private $maxRequestsPerMinute = 60;
    private $maxRequestsPerHour = 1000;
    
    private function __construct() {
        $this->securityLogFile = __DIR__ . '/../logs/security.log';
        $this->loadBlockedIPs();
        $this->initSecurityHeaders();
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Inicializa headers de segurança
     */
    private function initSecurityHeaders() {
        // Headers de segurança
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Content-Security-Policy: default-src \'self\'; script-src \'self\' \'unsafe-inline\' https://cdnjs.cloudflare.com; style-src \'self\' \'unsafe-inline\' https://cdnjs.cloudflare.com https://fonts.googleapis.com; font-src \'self\' https://fonts.gstatic.com; img-src \'self\' data: https:; connect-src \'self\';');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
        
        // Remover headers que podem expor informações
        header_remove('X-Powered-By');
        header_remove('Server');
    }
    
    /**
     * Verifica se a requisição é segura
     */
    public function checkRequest() {
        $this->logSecurityEvent('REQUEST_START', [
            'ip' => $this->getClientIP(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
            'method' => $_SERVER['REQUEST_METHOD'],
            'uri' => $_SERVER['REQUEST_URI']
        ]);
        
        // Verificar IP bloqueado
        if ($this->isIPBlocked($this->getClientIP())) {
            $this->logSecurityEvent('BLOCKED_IP_ACCESS', ['ip' => $this->getClientIP()]);
            $this->denyAccess('IP bloqueado por atividades suspeitas');
        }
        
        // Rate limiting
        if (!$this->checkRateLimit()) {
            $this->logSecurityEvent('RATE_LIMIT_EXCEEDED', ['ip' => $this->getClientIP()]);
            $this->denyAccess('Muitas requisições. Tente novamente em alguns minutos.');
        }
        
        // Verificar ataques comuns
        $this->checkForAttacks();
        
        // Verificar método HTTP
        $this->validateHTTPMethod();
        
        // Sanitizar entrada
        $this->sanitizeInput();
    }
    
    /**
     * Verifica ataques comuns
     */
    private function checkForAttacks() {
        $input = file_get_contents('php://input');
        $headers = getallheaders();
        
        // Verificar SQL Injection
        $sqlPatterns = [
            '/\b(union|select|insert|update|delete|drop|create|alter)\b/i',
            '/\b(or|and)\s+\d+\s*=\s*\d+/i',
            '/\b(union|select).*from/i',
            '/\b(union|select).*where/i'
        ];
        
        foreach ($sqlPatterns as $pattern) {
            if (preg_match($pattern, $input) || preg_match($pattern, $_SERVER['REQUEST_URI'])) {
                $this->logSecurityEvent('SQL_INJECTION_ATTEMPT', [
                    'ip' => $this->getClientIP(),
                    'pattern' => $pattern,
                    'input' => substr($input, 0, 200)
                ]);
                $this->blockIP($this->getClientIP());
                $this->denyAccess('Tentativa de ataque detectada');
            }
        }
        
        // Verificar XSS
        $xssPatterns = [
            '/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/i',
            '/javascript:/i',
            '/on\w+\s*=/i',
            '/<iframe/i',
            '/<object/i'
        ];
        
        foreach ($xssPatterns as $pattern) {
            if (preg_match($pattern, $input)) {
                $this->logSecurityEvent('XSS_ATTEMPT', [
                    'ip' => $this->getClientIP(),
                    'pattern' => $pattern,
                    'input' => substr($input, 0, 200)
                ]);
                $this->blockIP($this->getClientIP());
                $this->denyAccess('Tentativa de XSS detectada');
            }
        }
        
        // Verificar Directory Traversal
        if (strpos($_SERVER['REQUEST_URI'], '..') !== false || 
            strpos($_SERVER['REQUEST_URI'], '\\') !== false ||
            strpos($_SERVER['REQUEST_URI'], '//') !== false) {
            $this->logSecurityEvent('DIRECTORY_TRAVERSAL_ATTEMPT', [
                'ip' => $this->getClientIP(),
                'uri' => $_SERVER['REQUEST_URI']
            ]);
            $this->blockIP($this->getClientIP());
            $this->denyAccess('Tentativa de directory traversal detectada');
        }
        
        // Verificar File Inclusion
        $fileInclusionPatterns = [
            '/include\s*\(/i',
            '/require\s*\(/i',
            '/include_once\s*\(/i',
            '/require_once\s*\(/i'
        ];
        
        foreach ($fileInclusionPatterns as $pattern) {
            if (preg_match($pattern, $input)) {
                $this->logSecurityEvent('FILE_INCLUSION_ATTEMPT', [
                    'ip' => $this->getClientIP(),
                    'pattern' => $pattern,
                    'input' => substr($input, 0, 200)
                ]);
                $this->blockIP($this->getClientIP());
                $this->denyAccess('Tentativa de file inclusion detectada');
            }
        }
    }
    
    /**
     * Valida método HTTP
     */
    private function validateHTTPMethod() {
        $allowedMethods = ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'];
        $method = $_SERVER['REQUEST_METHOD'];
        
        if (!in_array($method, $allowedMethods)) {
            $this->logSecurityEvent('INVALID_HTTP_METHOD', [
                'ip' => $this->getClientIP(),
                'method' => $method
            ]);
            $this->denyAccess('Método HTTP não permitido');
        }
    }
    
    /**
     * Sanitiza entrada
     */
    private function sanitizeInput() {
        // Sanitizar $_GET
        foreach ($_GET as $key => $value) {
            $_GET[$key] = $this->sanitizeValue($value);
        }
        
        // Sanitizar $_POST
        foreach ($_POST as $key => $value) {
            $_POST[$key] = $this->sanitizeValue($value);
        }
        
        // Sanitizar $_REQUEST
        foreach ($_REQUEST as $key => $value) {
            $_REQUEST[$key] = $this->sanitizeValue($value);
        }
    }
    
    /**
     * Sanitiza um valor
     */
    private function sanitizeValue($value) {
        if (is_array($value)) {
            return array_map([$this, 'sanitizeValue'], $value);
        }
        
        // Remover caracteres perigosos
        $value = str_replace(['<script>', '</script>', 'javascript:', 'vbscript:'], '', $value);
        $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        
        return $value;
    }
    
    /**
     * Verifica rate limiting
     */
    private function checkRateLimit() {
        $ip = $this->getClientIP();
        $currentTime = time();
        
        if (!isset($this->rateLimitData[$ip])) {
            $this->rateLimitData[$ip] = [
                'requests' => [],
                'hourly_requests' => 0,
                'last_reset' => $currentTime
            ];
        }
        
        // Reset contadores a cada hora
        if ($currentTime - $this->rateLimitData[$ip]['last_reset'] >= 3600) {
            $this->rateLimitData[$ip]['requests'] = [];
            $this->rateLimitData[$ip]['hourly_requests'] = 0;
            $this->rateLimitData[$ip]['last_reset'] = $currentTime;
        }
        
        // Adicionar requisição atual
        $this->rateLimitData[$ip]['requests'][] = $currentTime;
        $this->rateLimitData[$ip]['hourly_requests']++;
        
        // Remover requisições antigas (mais de 1 minuto)
        $this->rateLimitData[$ip]['requests'] = array_filter(
            $this->rateLimitData[$ip]['requests'],
            function($time) use ($currentTime) {
                return $currentTime - $time < 60;
            }
        );
        
        // Verificar limites
        if (count($this->rateLimitData[$ip]['requests']) > $this->maxRequestsPerMinute) {
            return false;
        }
        
        if ($this->rateLimitData[$ip]['hourly_requests'] > $this->maxRequestsPerHour) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Obtém IP do cliente
     */
    public function getClientIP() {
        $ipKeys = ['HTTP_CF_CONNECTING_IP', 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR'];
        
        foreach ($ipKeys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                        return $ip;
                    }
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
    
    /**
     * Verifica se IP está bloqueado
     */
    private function isIPBlocked($ip) {
        return in_array($ip, $this->blockedIPs);
    }
    
    /**
     * Bloqueia um IP
     */
    private function blockIP($ip) {
        if (!in_array($ip, $this->blockedIPs)) {
            $this->blockedIPs[] = $ip;
            $this->saveBlockedIPs();
        }
    }
    
    /**
     * Carrega IPs bloqueados
     */
    private function loadBlockedIPs() {
        $blockedFile = __DIR__ . '/blocked_ips.txt';
        if (file_exists($blockedFile)) {
            $this->blockedIPs = file($blockedFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        }
    }
    
    /**
     * Salva IPs bloqueados
     */
    private function saveBlockedIPs() {
        $blockedFile = __DIR__ . '/blocked_ips.txt';
        file_put_contents($blockedFile, implode("\n", $this->blockedIPs));
    }
    
    /**
     * Registra evento de segurança
     */
    private function logSecurityEvent($event, $data = []) {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'event' => $event,
            'ip' => $this->getClientIP(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
            'uri' => $_SERVER['REQUEST_URI'] ?? '',
            'method' => $_SERVER['REQUEST_METHOD'] ?? '',
            'data' => $data
        ];
        
        $logMessage = json_encode($logEntry) . PHP_EOL;
        
        if (!file_exists(dirname($this->securityLogFile))) {
            mkdir(dirname($this->securityLogFile), 0755, true);
        }
        
        file_put_contents($this->securityLogFile, $logMessage, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Nega acesso
     */
    private function denyAccess($message) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'Acesso negado',
            'details' => $message
        ]);
        exit;
    }
    
    /**
     * Valida token JWT
     */
    public function validateToken($token) {
        if (empty($token)) {
            return false;
        }
        
        try {
            require_once __DIR__ . '/../vendor/autoload.php';
            $decoded = \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key('196328KGYR12#!', 'HS256'));
            return true;
        } catch (Exception $e) {
            $this->logSecurityEvent('INVALID_TOKEN', [
                'token' => substr($token, 0, 20) . '...',
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
    
    /**
     * Gera token CSRF
     */
    public function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Valida token CSRF
     */
    public function validateCSRFToken($token) {
        if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
            $this->logSecurityEvent('CSRF_ATTEMPT', [
                'provided_token' => substr($token, 0, 20) . '...',
                'expected_token' => isset($_SESSION['csrf_token']) ? substr($_SESSION['csrf_token'], 0, 20) . '...' : 'none'
            ]);
            return false;
        }
        return true;
    }
}
