<?php
require_once __DIR__ . '/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Auth {
    private static $secretKey = '196328KGYR12#!';
    private static $encryptAlgorithm = 'HS256';
    private static $logFile = __DIR__ . '/logs/auth.log';
    
    public static function generateToken($userId, $userEmail) {
        $issuedAt = time();
        $expirationTime = $issuedAt + (60 * 60); // 1 hora de validade
        
        $payload = [
            'iat' => $issuedAt,
            'exp' => $expirationTime,
            'sub' => $userId,
            'email' => $userEmail
        ];
        
        return JWT::encode($payload, self::$secretKey, self::$encryptAlgorithm);
    }
    
    public static function verifyToken($token) {
        try {
            $decoded = JWT::decode($token, new Key(self::$secretKey, self::$encryptAlgorithm));
            return [
                'status' => 'success',
                'data' => (array)$decoded
            ];
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    private static function logAuthAttempt($message) {
        if (!file_exists(dirname(self::$logFile))) {
            mkdir(dirname(self::$logFile), 0755, true);
        }
        file_put_contents(self::$logFile, date('[Y-m-d H:i:s] ') . $message . PHP_EOL, FILE_APPEND);
    }

    public static function handleRequest() {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            exit(0);
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Método não permitido']);
            exit;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $action = $data['action'] ?? '';
        
        self::logAuthAttempt("Ação solicitada: " . $action);
        
        switch ($action) {
            case 'verify':
                self::handleTokenVerification();
                break;
                
            case 'generate':
                self::handleTokenGeneration($data);
                break;
                
            default:
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Ação inválida']);
                exit;
        }
    }
    
    private static function handleTokenVerification() {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? '';
        
        if (empty($authHeader) || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Token não fornecido']);
            exit;
        }
        
        $jwt = $matches[1];
        $verification = self::verifyToken($jwt);
        
        if ($verification['status'] === 'success') {
            self::logAuthAttempt("Token verificado com sucesso para: " . $verification['data']['email']);
            echo json_encode($verification);
        } else {
            self::logAuthAttempt("Falha na verificação do token: " . $verification['message']);
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Token inválido']);
        }
    }
    
    private static function handleTokenGeneration($data) {
        if (empty($data['userId']) || empty($data['userEmail'])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Dados do usuário incompletos']);
            exit;
        }
        
        try {
            $token = self::generateToken($data['userId'], $data['userEmail']);
            self::logAuthAttempt("Token gerado para: " . $data['userEmail']);
            
            echo json_encode([
                'status' => 'success',
                'token' => $token,
                'expires_in' => 3600 // 1 hora em segundos
            ]);
        } catch (Exception $e) {
            self::logAuthAttempt("Erro ao gerar token: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Erro ao gerar token']);
        }
    }
}

// Tratamento da requisição
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    Auth::handleRequest();
}
