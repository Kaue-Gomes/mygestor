<?php
session_start();
require_once 'conexao.php';

// Headers CORS para permitir requisições cross-origin
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Responder a requisições OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

function limpar($dado) {
    return htmlspecialchars(trim($dado));
}

function registrarLog($mensagem, $dados = []) {
    $data = date('[Y-m-d H:i:s]');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'IP desconhecido';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'User-Agent desconhecido';

    $logMsg = "$data - IP: $ip - $mensagem - User-Agent: $userAgent";

    if (!empty($dados)) {
        $logMsg .= " - Dados: " . json_encode($dados);
    }

    $logMsg .= PHP_EOL;

    file_put_contents(__DIR__ . '/logs/login_geral.log', $logMsg, FILE_APPEND);
}

function registrarErro($mensagem, $dados = [], $sql = '', $exception = null) {
    $data = date('[Y-m-d H:i:s]');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'IP desconhecido';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'User-Agent desconhecido';

    $logMsg = "$data - IP: $ip - ERRO: $mensagem - User-Agent: $userAgent";

    if (!empty($dados)) {
        $logMsg .= " - Dados: " . json_encode($dados);
    }

    if ($sql) {
        $logMsg .= " - SQL: " . $sql;
    }

    if ($exception) {
        $logMsg .= " - Exception: " . $exception->getMessage();
        $logMsg .= " - Stack Trace: " . $exception->getTraceAsString();
    }

    $logMsg .= PHP_EOL;

    file_put_contents(__DIR__ . '/logs/login_erro.log', $logMsg, FILE_APPEND);
    file_put_contents(__DIR__ . '/logs/login_geral.log', $logMsg, FILE_APPEND);
}

if (!is_dir(__DIR__ . '/logs')) {
    mkdir(__DIR__ . '/logs', 0777, true);
}

$rawInput = file_get_contents('php://input');
$input = json_decode($rawInput, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    registrarErro("Erro ao decodificar JSON", ['input' => $rawInput]);
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro no formato dos dados enviados.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    registrarErro("Método inválido", ['metodo' => $_SERVER['REQUEST_METHOD']]);
    echo json_encode(['status' => 'erro', 'mensagem' => 'Método inválido.']);
    exit;
}

$tipo = limpar($input['tipo'] ?? '');
$email = limpar($input['email'] ?? '');
$senha = $input['senha'] ?? '';

if (empty($email) || empty($senha)) {
    registrarErro("Campos obrigatórios ausentes", ['email' => $email, 'tipo' => $tipo]);
    echo json_encode(['status' => 'erro', 'mensagem' => 'Preencha todos os campos obrigatórios.']);
    exit;
}

try {
    switch ($tipo) {
        case 'boss':
            $sql = "SELECT * FROM boss WHERE email = :email";
            $query = $pdo->prepare($sql);
            break;
        case 'usuario':
            $sql = "SELECT * FROM usuario WHERE email = :email";
            $query = $pdo->prepare($sql);
            break;
        case 'administrador':
            $sql = "SELECT * FROM administrador WHERE email = :email";
            $query = $pdo->prepare($sql);
            break;
        default:
            registrarErro("Tipo inválido", ['tipo' => $tipo, 'email' => $email]);
            echo json_encode(['status' => 'erro', 'mensagem' => 'Tipo de usuário inválido.']);
            exit;
    }

    $query->bindValue(":email", $email);
    $query->execute();
    $user = $query->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $senhaHash = $user['senha'];

        if (password_verify($senha, $senhaHash)) {
            $_SESSION['usuario'] = $user['nome'] ?? $user['name'] ?? 'Usuário';
            $_SESSION['email'] = $user['email'];
            $_SESSION['id'] = $user['id'];

            registrarLog("Login bem-sucedido", ['tipo_usuario' => $tipo, 'user_id' => $user['id'], 'email' => $user['email']]);

            echo json_encode([
                'status' => 'sucesso',
                'mensagem' => 'Login efetuado com sucesso.',
                'tipo' => $tipo,
                'id_criptografado' => base64_encode($user['id'])
            ]);
        } else {
            registrarErro("Senha incorreta", ['email' => $email, 'tipo' => $tipo], $sql);
            echo json_encode(['status' => 'erro', 'mensagem' => 'Senha incorreta.']);
        }
    } else {
        registrarErro("Email não encontrado", ['email' => $email, 'tipo' => $tipo], $sql);
        echo json_encode(['status' => 'erro', 'mensagem' => 'Email não encontrado.']);
    }
} catch (PDOException $e) {
    registrarErro("Erro PDO ao consultar o banco de dados", ['email' => $email, 'tipo' => $tipo], $sql ?? 'SQL desconhecido', $e);
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro interno no servidor.']);
    exit;
} catch (Exception $e) {
    registrarErro("Erro geral", ['email' => $email, 'tipo' => $tipo], $sql ?? 'SQL desconhecido', $e);
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro inesperado.']);
    exit;
}
?>
