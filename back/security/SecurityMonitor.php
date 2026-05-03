<?php
/**
 * Sistema de Monitoramento de Segurança
 * Detecta e registra atividades suspeitas em tempo real
 */

require_once __DIR__ . '/config.php';

class SecurityMonitor {
    private static $instance = null;
    private $logFile;
    private $alertThresholds;
    private $suspiciousPatterns;
    
    private function __construct() {
        $this->logFile = getSecurityConfig('logging.security_log');
        $this->loadAlertThresholds();
        $this->loadSuspiciousPatterns();
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Carrega limiares de alerta
     */
    private function loadAlertThresholds() {
        $this->alertThresholds = [
            'failed_logins_per_hour' => 10,
            'failed_logins_per_ip' => 5,
            'requests_per_minute' => 100,
            'suspicious_activities_per_hour' => 20,
            'sql_injection_attempts_per_hour' => 3,
            'xss_attempts_per_hour' => 3
        ];
    }
    
    /**
     * Carrega padrões suspeitos
     */
    private function loadSuspiciousPatterns() {
        $this->suspiciousPatterns = [
            'sql_injection' => [
                '/\b(union|select|insert|update|delete|drop|create|alter)\b/i',
                '/\b(or|and)\s+\d+\s*=\s*\d+/i',
                '/\b(union|select).*from/i',
                '/\b(union|select).*where/i',
                '/\b(union|select).*information_schema/i',
                '/\b(union|select).*mysql/i'
            ],
            'xss' => [
                '/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/i',
                '/javascript:/i',
                '/on\w+\s*=/i',
                '/<iframe/i',
                '/<object/i',
                '/<embed/i',
                '/<form/i'
            ],
            'file_inclusion' => [
                '/include\s*\(/i',
                '/require\s*\(/i',
                '/include_once\s*\(/i',
                '/require_once\s*\(/i',
                '/file_get_contents\s*\(/i',
                '/file_put_contents\s*\(/i'
            ],
            'directory_traversal' => [
                '/\.\./',
                '/\\\\/',
                '/\/\//',
                '/\.\.\\/',
                '/\\\.\./'
            ],
            'command_injection' => [
                '/\b(exec|system|shell_exec|passthru|eval|assert)\s*\(/i',
                '/\b(cmd|command|powershell|bash|sh)\s+/i',
                '/\b(wget|curl|nc|netcat)\s+/i'
            ],
            'path_traversal' => [
                '/\.\.\/\.\./',
                '/\.\.\\\.\./',
                '/\/etc\/passwd/',
                '/\/etc\/shadow/',
                '/\/proc\/version/',
                '/\/proc\/cpuinfo/'
            ]
        ];
    }
    
    /**
     * Monitora atividade em tempo real
     */
    public function monitorActivity($activity, $data = []) {
        $ip = $this->getClientIP();
        $timestamp = time();
        
        // Registrar atividade
        $this->logActivity($activity, $data);
        
        // Verificar padrões suspeitos
        $suspiciousLevel = $this->checkSuspiciousPatterns($data);
        
        // Verificar limiares de alerta
        $this->checkAlertThresholds($ip, $activity, $timestamp);
        
        // Tomar ação se necessário
        if ($suspiciousLevel > 0) {
            $this->takeAction($ip, $activity, $suspiciousLevel);
        }
        
        return $suspiciousLevel;
    }
    
    /**
     * Verifica padrões suspeitos
     */
    private function checkSuspiciousPatterns($data) {
        $suspiciousLevel = 0;
        $input = is_array($data) ? json_encode($data) : (string)$data;
        
        foreach ($this->suspiciousPatterns as $type => $patterns) {
            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $input)) {
                    $suspiciousLevel++;
                    $this->logSuspiciousPattern($type, $pattern, $input);
                }
            }
        }
        
        return $suspiciousLevel;
    }
    
    /**
     * Verifica limiares de alerta
     */
    private function checkAlertThresholds($ip, $activity, $timestamp) {
        $hourAgo = $timestamp - 3600;
        $minuteAgo = $timestamp - 60;
        
        // Contar atividades por IP
        $activities = $this->getActivitiesByIP($ip, $hourAgo);
        
        foreach ($this->alertThresholds as $threshold => $limit) {
            $count = $this->countActivities($activities, $threshold);
            
            if ($count >= $limit) {
                $this->triggerAlert($ip, $threshold, $count, $limit);
            }
        }
    }
    
    /**
     * Obtém atividades por IP
     */
    private function getActivitiesByIP($ip, $since) {
        $activities = [];
        
        if (file_exists($this->logFile)) {
            $lines = file($this->logFile, FILE_IGNORE_NEW_LINES);
            
            foreach ($lines as $line) {
                $data = json_decode($line, true);
                if ($data && $data['ip'] === $ip && $data['timestamp'] >= $since) {
                    $activities[] = $data;
                }
            }
        }
        
        return $activities;
    }
    
    /**
     * Conta atividades específicas
     */
    private function countActivities($activities, $type) {
        $count = 0;
        
        foreach ($activities as $activity) {
            if (strpos($activity['event'], $type) !== false) {
                $count++;
            }
        }
        
        return $count;
    }
    
    /**
     * Dispara alerta
     */
    private function triggerAlert($ip, $threshold, $count, $limit) {
        $alert = [
            'timestamp' => date('Y-m-d H:i:s'),
            'type' => 'ALERT',
            'threshold' => $threshold,
            'ip' => $ip,
            'count' => $count,
            'limit' => $limit,
            'message' => "Limite de $threshold excedido para IP $ip"
        ];
        
        $this->logAlert($alert);
        $this->blockIP($ip);
    }
    
    /**
     * Toma ação baseada na atividade suspeita
     */
    private function takeAction($ip, $activity, $level) {
        switch ($level) {
            case 1:
                // Log da atividade
                $this->logSuspiciousActivity($activity, ['level' => $level]);
                break;
                
            case 2:
                // Log + alerta
                $this->logSuspiciousActivity($activity, ['level' => $level]);
                $this->triggerAlert($ip, 'suspicious_activity', 1, 1);
                break;
                
            case 3:
            default:
                // Bloqueio imediato
                $this->logSuspiciousActivity($activity, ['level' => $level]);
                $this->blockIP($ip);
                $this->triggerAlert($ip, 'critical_attack', 1, 1);
                break;
        }
    }
    
    /**
     * Bloqueia IP
     */
    private function blockIP($ip) {
        $blockedFile = getSecurityConfig('firewall.blocked_ips_file');
        if (!$blockedFile || !is_string($blockedFile)) {
            $blockedFile = __DIR__ . '/blocked_ips.txt';
        }
        
        $blockedIPs = [];
        
        if (file_exists($blockedFile)) {
            $blockedIPs = file($blockedFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        }
        
        if (!in_array($ip, $blockedIPs)) {
            $blockedIPs[] = $ip;
            file_put_contents($blockedFile, implode("\n", $blockedIPs));
            
            $this->logAlert([
                'timestamp' => date('Y-m-d H:i:s'),
                'type' => 'IP_BLOCKED',
                'ip' => $ip,
                'reason' => 'Atividade suspeita detectada'
            ]);
        }
    }
    
    /**
     * Registra atividade
     */
    private function logActivity($activity, $data = []) {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'event' => $activity,
            'ip' => $this->getClientIP(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
            'uri' => $_SERVER['REQUEST_URI'] ?? '',
            'method' => $_SERVER['REQUEST_METHOD'] ?? '',
            'data' => $data
        ];
        
        $logMessage = json_encode($logEntry) . PHP_EOL;
        
        if (!file_exists(dirname($this->logFile))) {
            mkdir(dirname($this->logFile), 0755, true);
        }
        
        file_put_contents($this->logFile, $logMessage, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Registra padrão suspeito
     */
    private function logSuspiciousPattern($type, $pattern, $input) {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'type' => 'SUSPICIOUS_PATTERN',
            'pattern_type' => $type,
            'pattern' => $pattern,
            'input' => substr($input, 0, 200),
            'ip' => $this->getClientIP()
        ];
        
        $suspiciousLog = getSecurityConfig('logging.suspicious_log');
        $logMessage = json_encode($logEntry) . PHP_EOL;
        
        if (!file_exists(dirname($suspiciousLog))) {
            mkdir(dirname($suspiciousLog), 0755, true);
        }
        
        file_put_contents($suspiciousLog, $logMessage, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Registra atividade suspeita
     */
    private function logSuspiciousActivity($activity, $data = []) {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'type' => 'SUSPICIOUS_ACTIVITY',
            'activity' => $activity,
            'ip' => $this->getClientIP(),
            'data' => $data
        ];
        
        $suspiciousLog = getSecurityConfig('logging.suspicious_log');
        $logMessage = json_encode($logEntry) . PHP_EOL;
        
        if (!file_exists(dirname($suspiciousLog))) {
            mkdir(dirname($suspiciousLog), 0755, true);
        }
        
        file_put_contents($suspiciousLog, $logMessage, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Registra alerta
     */
    private function logAlert($alert) {
        $alertLog = __DIR__ . '/../logs/security_alerts.log';
        $logMessage = json_encode($alert) . PHP_EOL;
        
        if (!file_exists(dirname($alertLog))) {
            mkdir(dirname($alertLog), 0755, true);
        }
        
        file_put_contents($alertLog, $logMessage, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Obtém IP do cliente
     */
    private function getClientIP() {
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
     * Gera relatório de segurança
     */
    public function generateSecurityReport($hours = 24) {
        $since = time() - ($hours * 3600);
        $report = [
            'period' => $hours . ' horas',
            'total_activities' => 0,
            'suspicious_activities' => 0,
            'blocked_ips' => 0,
            'alerts' => 0,
            'top_suspicious_ips' => [],
            'top_attack_types' => []
        ];
        
        // Ler logs de segurança
        if (file_exists($this->logFile)) {
            $lines = file($this->logFile, FILE_IGNORE_NEW_LINES);
            $ipCounts = [];
            $attackCounts = [];
            
            foreach ($lines as $line) {
                $data = json_decode($line, true);
                if ($data && strtotime($data['timestamp']) >= $since) {
                    $report['total_activities']++;
                    
                    if (strpos($data['event'], 'SUSPICIOUS') !== false) {
                        $report['suspicious_activities']++;
                    }
                    
                    // Contar por IP
                    $ip = $data['ip'];
                    $ipCounts[$ip] = ($ipCounts[$ip] ?? 0) + 1;
                    
                    // Contar tipos de ataque
                    $event = $data['event'];
                    $attackCounts[$event] = ($attackCounts[$event] ?? 0) + 1;
                }
            }
            
            // Top IPs suspeitos
            arsort($ipCounts);
            $report['top_suspicious_ips'] = array_slice($ipCounts, 0, 10, true);
            
            // Top tipos de ataque
            arsort($attackCounts);
            $report['top_attack_types'] = array_slice($attackCounts, 0, 10, true);
        }
        
        // Contar IPs bloqueados
        $blockedFile = getSecurityConfig('firewall.blocked_ips_file');
        if (file_exists($blockedFile)) {
            $blockedIPs = file($blockedFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $report['blocked_ips'] = count($blockedIPs);
        }
        
        // Contar alertas
        $alertLog = __DIR__ . '/../logs/security_alerts.log';
        if (file_exists($alertLog)) {
            $lines = file($alertLog, FILE_IGNORE_NEW_LINES);
            foreach ($lines as $line) {
                $data = json_decode($line, true);
                if ($data && strtotime($data['timestamp']) >= $since) {
                    $report['alerts']++;
                }
            }
        }
        
        return $report;
    }
}
