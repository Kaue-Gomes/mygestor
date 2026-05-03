<?php
/**
 * Configurações de Segurança
 * Centraliza todas as configurações de segurança do sistema
 */

// Configurações de segurança
define('SECURITY_CONFIG', [
    // Configurações de sessão
    'session' => [
        'timeout' => 3600, // 1 hora
        'regeneration_interval' => 300, // 5 minutos
        'cookie_httponly' => true,
        'cookie_secure' => true,
        'cookie_samesite' => 'Strict'
    ],
    
    // Configurações de rate limiting
    'rate_limit' => [
        'requests_per_minute' => 60,
        'requests_per_hour' => 1000,
        'login_attempts' => 5,
        'lockout_duration' => 900 // 15 minutos
    ],
    
    // Configurações de upload
    'upload' => [
        'max_file_size' => 5242880, // 5MB
        'allowed_types' => ['jpg', 'jpeg', 'png', 'gif'],
        'max_files' => 5
    ],
    
    // Configurações de senha
    'password' => [
        'min_length' => 8,
        'require_uppercase' => true,
        'require_lowercase' => true,
        'require_numbers' => true,
        'require_special' => true,
        'hash_algorithm' => PASSWORD_ARGON2ID,
        'hash_options' => [
            'memory_cost' => 65536,
            'time_cost' => 4,
            'threads' => 3
        ]
    ],
    
    // Configurações de JWT
    'jwt' => [
        'secret_key' => getenv('JWT_SECRET_KEY') ?: bin2hex(random_bytes(32)),
        'algorithm' => 'HS256',
        'expiration' => 3600 // 1 hora
    ],
    
    // Configurações de logs
    'logging' => [
        'security_log' => __DIR__ . '/../logs/security.log',
        'auth_log' => __DIR__ . '/../logs/auth_security.log',
        'suspicious_log' => __DIR__ . '/../logs/suspicious_activity.log',
        'error_log' => __DIR__ . '/../logs/php_errors.log'
    ],
    
    // Configurações de firewall
    'firewall' => [
        'blocked_ips_file' => __DIR__ . '/blocked_ips.txt',
        'max_requests_per_minute' => 60,
        'max_requests_per_hour' => 1000,
        'sql_injection_patterns' => [
            '/\b(union|select|insert|update|delete|drop|create|alter)\b/i',
            '/\b(or|and)\s+\d+\s*=\s*\d+/i',
            '/\b(union|select).*from/i',
            '/\b(union|select).*where/i'
        ],
        'xss_patterns' => [
            '/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/i',
            '/javascript:/i',
            '/on\w+\s*=/i',
            '/<iframe/i',
            '/<object/i'
        ],
        'file_inclusion_patterns' => [
            '/include\s*\(/i',
            '/require\s*\(/i',
            '/include_once\s*\(/i',
            '/require_once\s*\(/i'
        ]
    ],
    
    // Configurações de permissões
    'permissions' => [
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
    ],
    
    // Configurações de endpoints
    'endpoints' => [
        'public' => [
            '/back/auth.php',
            '/back/loginback.php',
            '/back/logout.php'
        ],
        'protected' => [
            '/back/boss/estatisticas/get_estoque_data.php' => 'view_estoque',
            '/back/boss/estatisticas/get_veiculo_detalhes.php' => 'view_estoque',
            '/back/boss/estatisticas/save_veiculo.php' => 'manage_estoque',
            '/back/boss/estatisticas/delete_veiculo.php' => 'manage_estoque',
            '/back/boss/colaboradores/get_colaborador_detalhes.php' => 'view_colaboradores',
            '/back/boss/colaboradores/save_colaborador.php' => 'manage_colaboradores',
            '/back/vendedor/add_vendas.php' => 'view_sales',
            '/back/vendedor/buscar_clientes.php' => 'manage_clients',
            '/back/vendedor/carregarveiculos.php' => 'view_vehicles',
            '/back/administrador/dashboard/add_vendas.php' => 'view_sales',
            '/back/administrador/funcionarios/adicionar_funcionario.php' => 'manage_users',
            '/back/administrador/veiculos/editar_veiculos.php' => 'manage_system'
        ]
    ],
    
    // Configurações de headers de segurança
    'security_headers' => [
        'X-Content-Type-Options' => 'nosniff',
        'X-Frame-Options' => 'DENY',
        'X-XSS-Protection' => '1; mode=block',
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        'Content-Security-Policy' => "default-src 'self'; script-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https:; connect-src 'self';",
        'Permissions-Policy' => 'geolocation=(), microphone=(), camera=()'
    ],
    
    // Configurações de banco de dados
    'database' => [
        'host' => 'localhost',
        'dbname' => 'mygestor_example',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    ]
]);

// Função para obter configuração
function getSecurityConfig($key = null) {
    if ($key === null) {
        return SECURITY_CONFIG;
    }
    
    $keys = explode('.', $key);
    $config = SECURITY_CONFIG;
    
    foreach ($keys as $k) {
        if (!isset($config[$k])) {
            return null;
        }
        $config = $config[$k];
    }
    
    return $config;
}

// Função para validar configuração
function validateSecurityConfig() {
    $requiredKeys = [
        'session.timeout',
        'rate_limit.requests_per_minute',
        'jwt.secret_key',
        'database.host',
        'database.dbname',
        'database.username',
        'database.password'
    ];
    
    $errors = [];
    
    foreach ($requiredKeys as $key) {
        if (getSecurityConfig($key) === null) {
            $errors[] = "Configuração obrigatória não encontrada: $key";
        }
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors
    ];
}

// Validar configuração na inicialização
$configValidation = validateSecurityConfig();
if (!$configValidation['valid']) {
    error_log("Erro na configuração de segurança: " . implode(', ', $configValidation['errors']));
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Erro na configuração de segurança'
    ]);
    exit();
}
