<?php
/**
 * Middleware de Segurança
 * Protege todos os endpoints da aplicação
 */

require_once __DIR__ . '/Firewall.php';
require_once __DIR__ . '/AuthManager.php';

class SecurityMiddleware {
    private static $instance = null;
    private $firewall;
    private $authManager;
    private $protectedEndpoints = [];
    private $publicEndpoints = [
        '/back/auth.php',
        '/back/loginback.php',
        '/back/logout.php'
    ];
    
    private function __construct() {
        $this->firewall = Firewall::getInstance();
        $this->authManager = AuthManager::getInstance();
        $this->loadProtectedEndpoints();
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Carrega lista de endpoints protegidos
     */
    private function loadProtectedEndpoints() {
        $this->protectedEndpoints = [
            // Endpoints do Boss
            '/back/boss/estatisticas/get_estoque_data.php',
            '/back/boss/estatisticas/get_veiculo_detalhes.php',
            '/back/boss/estatisticas/save_veiculo.php',
            '/back/boss/estatisticas/delete_veiculo.php',
            '/back/boss/colaboradores/get_colaborador_detalhes.php',
            '/back/boss/colaboradores/save_colaborador.php',
            
            // Endpoints do Vendedor
            '/back/vendedor/add_vendas.php',
            '/back/vendedor/buscar_clientes.php',
            '/back/vendedor/carregarveiculos.php',
            
            // Endpoints do Administrador
            '/back/administrador/dashboard/add_vendas.php',
            '/back/administrador/funcionarios/adicionar_funcionario.php',
            '/back/administrador/veiculos/editar_veiculos.php'
        ];
    }
    
    /**
     * Processa requisição com segurança
     */
    public function processRequest() {
        // Verificar firewall
        $this->firewall->checkRequest();
        
        // Obter caminho da requisição
        $requestPath = $_SERVER['REQUEST_URI'] ?? '';
        
        // Verificar se é endpoint público
        if ($this->isPublicEndpoint($requestPath)) {
            return true;
        }
        
        // Verificar se é endpoint protegido
        if ($this->isProtectedEndpoint($requestPath)) {
            return $this->validateProtectedEndpoint($requestPath);
        }
        
        // Para outros endpoints, verificar autenticação básica
        return $this->validateBasicAuth();
    }
    
    /**
     * Verifica se é endpoint público
     */
    private function isPublicEndpoint($path) {
        foreach ($this->publicEndpoints as $endpoint) {
            if (strpos($path, $endpoint) !== false) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Verifica se é endpoint protegido
     */
    private function isProtectedEndpoint($path) {
        foreach ($this->protectedEndpoints as $endpoint) {
            if (strpos($path, $endpoint) !== false) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Valida endpoint protegido
     */
    private function validateProtectedEndpoint($path) {
        // Verificar autenticação
        if (!$this->authManager->isAuthenticated()) {
            $this->denyAccess('Usuário não autenticado');
            return false;
        }
        
        // Verificar permissões baseadas no endpoint
        $permission = $this->getRequiredPermission($path);
        if ($permission && !$this->authManager->hasPermission($permission)) {
            $this->denyAccess('Permissão insuficiente');
            return false;
        }
        
        // Verificar token CSRF para requisições POST/PUT/DELETE
        if (in_array($_SERVER['REQUEST_METHOD'], ['POST', 'PUT', 'DELETE'])) {
            $csrfToken = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
            if (!$this->firewall->validateCSRFToken($csrfToken)) {
                $this->denyAccess('Token CSRF inválido');
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Valida autenticação básica
     */
    private function validateBasicAuth() {
        if (!$this->authManager->isAuthenticated()) {
            $this->denyAccess('Acesso negado');
            return false;
        }
        return true;
    }
    
    /**
     * Obtém permissão necessária para o endpoint
     */
    private function getRequiredPermission($path) {
        $permissions = [
            // Estoque
            'get_estoque_data.php' => 'view_estoque',
            'get_veiculo_detalhes.php' => 'view_estoque',
            'save_veiculo.php' => 'manage_estoque',
            'delete_veiculo.php' => 'manage_estoque',
            
            // Colaboradores
            'get_colaborador_detalhes.php' => 'view_colaboradores',
            'save_colaborador.php' => 'manage_colaboradores',
            
            // Vendas
            'add_vendas.php' => 'view_sales',
            'buscar_clientes.php' => 'manage_clients',
            'carregarveiculos.php' => 'view_vehicles',
            
            // Administração
            'adicionar_funcionario.php' => 'manage_users',
            'editar_veiculos.php' => 'manage_system'
        ];
        
        foreach ($permissions as $endpoint => $permission) {
            if (strpos($path, $endpoint) !== false) {
                return $permission;
            }
        }
        
        return null;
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
     * Valida entrada de dados
     */
    public function validateInput($data, $rules = []) {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            if (!isset($data[$field])) {
                if (strpos($rule, 'required') !== false) {
                    $errors[] = "Campo '$field' é obrigatório";
                }
                continue;
            }
            
            $value = $data[$field];
            
            // Validar tipo
            if (strpos($rule, 'email') !== false) {
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = "Campo '$field' deve ser um email válido";
                }
            }
            
            if (strpos($rule, 'int') !== false) {
                if (!is_numeric($value) || (int)$value != $value) {
                    $errors[] = "Campo '$field' deve ser um número inteiro";
                }
            }
            
            if (strpos($rule, 'float') !== false) {
                if (!is_numeric($value)) {
                    $errors[] = "Campo '$field' deve ser um número";
                }
            }
            
            // Validar tamanho
            if (preg_match('/min:(\d+)/', $rule, $matches)) {
                $min = (int)$matches[1];
                if (strlen($value) < $min) {
                    $errors[] = "Campo '$field' deve ter pelo menos $min caracteres";
                }
            }
            
            if (preg_match('/max:(\d+)/', $rule, $matches)) {
                $max = (int)$matches[1];
                if (strlen($value) > $max) {
                    $errors[] = "Campo '$field' deve ter no máximo $max caracteres";
                }
            }
            
            // Validar formato
            if (strpos($rule, 'date') !== false) {
                if (!strtotime($value)) {
                    $errors[] = "Campo '$field' deve ser uma data válida";
                }
            }
            
            if (strpos($rule, 'url') !== false) {
                if (!filter_var($value, FILTER_VALIDATE_URL)) {
                    $errors[] = "Campo '$field' deve ser uma URL válida";
                }
            }
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
    
    /**
     * Sanitiza dados de entrada
     */
    public function sanitizeInput($data) {
        if (is_array($data)) {
            return array_map([$this, 'sanitizeInput'], $data);
        }
        
        // Remover tags HTML
        $data = strip_tags($data);
        
        // Converter caracteres especiais
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        
        // Remover caracteres de controle
        $data = preg_replace('/[\x00-\x1F\x7F]/', '', $data);
        
        return trim($data);
    }
    
    /**
     * Valida upload de arquivo
     */
    public function validateFileUpload($file, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'], $maxSize = 5242880) {
        $errors = [];
        
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Erro no upload do arquivo';
            return ['valid' => false, 'errors' => $errors];
        }
        
        // Verificar tamanho
        if ($file['size'] > $maxSize) {
            $errors[] = 'Arquivo muito grande. Tamanho máximo: ' . ($maxSize / 1024 / 1024) . 'MB';
        }
        
        // Verificar tipo
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedTypes)) {
            $errors[] = 'Tipo de arquivo não permitido. Tipos permitidos: ' . implode(', ', $allowedTypes);
        }
        
        // Verificar conteúdo real do arquivo
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        $allowedMimes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif'
        ];
        
        if (!in_array($mimeType, $allowedMimes)) {
            $errors[] = 'Tipo de arquivo inválido detectado';
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
    
    /**
     * Gera resposta segura
     */
    public function secureResponse($data) {
        // Remover informações sensíveis
        unset($data['senha']);
        unset($data['password']);
        unset($data['token']);
        
        // Sanitizar dados de saída
        return $this->sanitizeOutput($data);
    }
    
    /**
     * Sanitiza dados de saída
     */
    private function sanitizeOutput($data) {
        if (is_array($data)) {
            return array_map([$this, 'sanitizeOutput'], $data);
        }
        
        if (is_string($data)) {
            return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        }
        
        return $data;
    }
    
    /**
     * Registra atividade suspeita
     */
    public function logSuspiciousActivity($activity, $data = []) {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'activity' => $activity,
            'ip' => $this->firewall->getClientIP(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
            'uri' => $_SERVER['REQUEST_URI'] ?? '',
            'method' => $_SERVER['REQUEST_METHOD'] ?? '',
            'data' => $data
        ];
        
        $logFile = __DIR__ . '/../logs/suspicious_activity.log';
        $logMessage = json_encode($logEntry) . PHP_EOL;
        
        if (!file_exists(dirname($logFile))) {
            mkdir(dirname($logFile), 0755, true);
        }
        
        file_put_contents($logFile, $logMessage, FILE_APPEND | LOCK_EX);
    }
}
