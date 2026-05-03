<?php
/**
 * Sistema de Autenticação Melhorado
 * Implementa múltiplas camadas de segurança para autenticação
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/Firewall.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthManager {
    private static $instance = null;
    private $firewall;
    private $maxLoginAttempts = 5;
    private $lockoutDuration = 900; // 15 minutos
    private $sessionTimeout = 3600; // 1 hora
    private $authLogFile;
    
    private function __construct() {
        $this->firewall = Firewall::getInstance();
        $this->authLogFile = __DIR__ . '/../logs/auth_security.log';
        $this->initSession();
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Inicializa sessão com configurações seguras
     */
    private function initSession() {
        // Configurações seguras de sessão
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 1);
        ini_set('session.cookie_samesite', 'Strict');
        ini_set('session.use_strict_mode', 1);
        ini_set('session.cookie_lifetime', 0);
        ini_set('session.gc_maxlifetime', $this->sessionTimeout);
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Regenerar ID de sessão periodicamente
        if (!isset($_SESSION['last_regeneration']) || 
            time() - $_SESSION['last_regeneration'] > 300) {
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        }
    }
    
    /**
     * Autentica usuário
     */
    public function authenticate($email, $password, $userType = 'boss') {
        // Verificar firewall primeiro
        $this->firewall->checkRequest();
        
        // Verificar tentativas de login
        if ($this->isAccountLocked($email)) {
            $this->logAuthEvent('LOGIN_ATTEMPT_LOCKED_ACCOUNT', [
                'email' => $email,
                'ip' => $this->firewall->getClientIP()
            ]);
            return [
                'status' => 'error',
                'message' => 'Conta temporariamente bloqueada. Tente novamente em 15 minutos.'
            ];
        }
        
        try {
            // Conectar ao banco
            require_once __DIR__ . '/../conexao.php';
            global $pdo;
            
            // Determinar tabela baseada no tipo de usuário
            $table = $this->getUserTable($userType);
            
            // Buscar usuário
            $stmt = $pdo->prepare("SELECT * FROM $table WHERE email = ? AND status != 'inativo'");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user) {
                $this->incrementLoginAttempts($email);
                $this->logAuthEvent('LOGIN_FAILED_INVALID_EMAIL', [
                    'email' => $email,
                    'ip' => $this->firewall->getClientIP()
                ]);
                return [
                    'status' => 'error',
                    'message' => 'Credenciais inválidas'
                ];
            }
            
            // Verificar senha
            if (!password_verify($password, $user['senha'])) {
                $this->incrementLoginAttempts($email);
                $this->logAuthEvent('LOGIN_FAILED_INVALID_PASSWORD', [
                    'email' => $email,
                    'ip' => $this->firewall->getClientIP()
                ]);
                return [
                    'status' => 'error',
                    'message' => 'Credenciais inválidas'
                ];
            }
            
            // Login bem-sucedido
            $this->resetLoginAttempts($email);
            $this->logAuthEvent('LOGIN_SUCCESS', [
                'email' => $email,
                'user_id' => $user['id'],
                'ip' => $this->firewall->getClientIP()
            ]);
            
            // Gerar token JWT
            $token = $this->generateSecureToken($user);
            
            // Criar sessão segura
            $this->createSecureSession($user, $userType);
            
            return [
                'status' => 'success',
                'message' => 'Login realizado com sucesso',
                'token' => $token,
                'user' => [
                    'id' => $user['id'],
                    'nome' => $user['nome'],
                    'email' => $user['email'],
                    'tipo' => $userType
                ]
            ];
            
        } catch (Exception $e) {
            $this->logAuthEvent('LOGIN_ERROR', [
                'email' => $email,
                'error' => $e->getMessage(),
                'ip' => $this->firewall->getClientIP()
            ]);
            return [
                'status' => 'error',
                'message' => 'Erro interno do servidor'
            ];
        }
    }
    
    /**
     * Verifica se usuário está autenticado
     */
    public function isAuthenticated() {
        // Verificar sessão
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['last_activity'])) {
            return false;
        }
        
        // Verificar timeout de sessão
        if (time() - $_SESSION['last_activity'] > $this->sessionTimeout) {
            $this->logout();
            return false;
        }
        
        // Atualizar última atividade
        $_SESSION['last_activity'] = time();
        
        return true;
    }
    
    /**
     * Verifica permissões do usuário
     */
    public function hasPermission($permission) {
        if (!$this->isAuthenticated()) {
            return false;
        }
        
        $userType = $_SESSION['user_type'] ?? '';
        $permissions = $this->getUserPermissions($userType);
        
        return in_array($permission, $permissions);
    }
    
    /**
     * Gera token JWT seguro
     */
    private function generateSecureToken($user) {
        $issuedAt = time();
        $expirationTime = $issuedAt + $this->sessionTimeout;
        
        $payload = [
            'iat' => $issuedAt,
            'exp' => $expirationTime,
            'sub' => $user['id'],
            'email' => $user['email'],
            'jti' => bin2hex(random_bytes(16)) // JWT ID único
        ];
        
        return JWT::encode($payload, '196328KGYR12#!', 'HS256');
    }
    
    /**
     * Cria sessão segura
     */
    private function createSecureSession($user, $userType) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['nome'];
        $_SESSION['user_type'] = $userType;
        $_SESSION['last_activity'] = time();
        $_SESSION['login_time'] = time();
        $_SESSION['session_id'] = session_id();
        
        // Gerar token CSRF
        $this->firewall->generateCSRFToken();
    }
    
    /**
     * Faz logout
     */
    public function logout() {
        if (isset($_SESSION['user_email'])) {
            $this->logAuthEvent('LOGOUT', [
                'email' => $_SESSION['user_email'],
                'ip' => $this->firewall->getClientIP()
            ]);
        }
        
        // Limpar sessão
        session_unset();
        session_destroy();
        
        // Remover cookies de sessão
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
    }
    
    /**
     * Verifica se conta está bloqueada
     */
    private function isAccountLocked($email) {
        $lockFile = __DIR__ . '/../logs/login_attempts.json';
        
        if (!file_exists($lockFile)) {
            return false;
        }
        
        $attempts = json_decode(file_get_contents($lockFile), true) ?: [];
        
        if (!isset($attempts[$email])) {
            return false;
        }
        
        $attempt = $attempts[$email];
        
        // Verificar se ainda está bloqueado
        if (time() - $attempt['last_attempt'] < $this->lockoutDuration) {
            return $attempt['count'] >= $this->maxLoginAttempts;
        }
        
        // Remover tentativas antigas
        unset($attempts[$email]);
        file_put_contents($lockFile, json_encode($attempts));
        
        return false;
    }
    
    /**
     * Incrementa tentativas de login
     */
    private function incrementLoginAttempts($email) {
        $lockFile = __DIR__ . '/../logs/login_attempts.json';
        $attempts = json_decode(file_get_contents($lockFile), true) ?: [];
        
        if (!isset($attempts[$email])) {
            $attempts[$email] = [
                'count' => 0,
                'last_attempt' => time()
            ];
        }
        
        $attempts[$email]['count']++;
        $attempts[$email]['last_attempt'] = time();
        
        file_put_contents($lockFile, json_encode($attempts));
    }
    
    /**
     * Reseta tentativas de login
     */
    private function resetLoginAttempts($email) {
        $lockFile = __DIR__ . '/../logs/login_attempts.json';
        $attempts = json_decode(file_get_contents($lockFile), true) ?: [];
        
        unset($attempts[$email]);
        file_put_contents($lockFile, json_encode($attempts));
    }
    
    /**
     * Obtém tabela de usuário baseada no tipo
     */
    private function getUserTable($userType) {
        $tables = [
            'boss' => 'boss',
            'vendedor' => 'usuario',
            'administrador' => 'administrador'
        ];
        
        return $tables[$userType] ?? 'usuario';
    }
    
    /**
     * Obtém permissões do usuário
     */
    private function getUserPermissions($userType) {
        $permissions = [
            'boss' => [
                'view_dashboard',
                'view_statistics',
                'view_colaboradores',
                'view_estoque',
                'manage_colaboradores',
                'manage_estoque',
                'view_reports',
                'manage_financial'
            ],
            'vendedor' => [
                'view_dashboard',
                'view_sales',
                'manage_clients',
                'view_vehicles'
            ],
            'administrador' => [
                'view_dashboard',
                'manage_users',
                'manage_system',
                'view_logs'
            ]
        ];
        
        return $permissions[$userType] ?? [];
    }
    
    /**
     * Registra evento de autenticação
     */
    private function logAuthEvent($event, $data = []) {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'event' => $event,
            'ip' => $this->firewall->getClientIP(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
            'data' => $data
        ];
        
        $logMessage = json_encode($logEntry) . PHP_EOL;
        
        if (!file_exists(dirname($this->authLogFile))) {
            mkdir(dirname($this->authLogFile), 0755, true);
        }
        
        file_put_contents($this->authLogFile, $logMessage, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Valida token JWT
     */
    public function validateToken($token) {
        return $this->firewall->validateToken($token);
    }
    
    /**
     * Gera hash seguro de senha
     */
    public function hashPassword($password) {
        return password_hash($password, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536,
            'time_cost' => 4,
            'threads' => 3
        ]);
    }
    
    /**
     * Verifica força da senha
     */
    public function validatePasswordStrength($password) {
        $errors = [];
        
        if (strlen($password) < 8) {
            $errors[] = 'A senha deve ter pelo menos 8 caracteres';
        }
        
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'A senha deve conter pelo menos uma letra maiúscula';
        }
        
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'A senha deve conter pelo menos uma letra minúscula';
        }
        
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'A senha deve conter pelo menos um número';
        }
        
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors[] = 'A senha deve conter pelo menos um caractere especial';
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
    
    /**
     * Obtém informações do usuário atual
     */
    public function getCurrentUser() {
        if (!$this->isAuthenticated()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'email' => $_SESSION['user_email'],
            'name' => $_SESSION['user_name'],
            'type' => $_SESSION['user_type']
        ];
    }
}
