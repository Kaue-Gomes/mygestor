<?php
// Inicia a sessão (se ainda não estiver ativa)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Destrói todos os dados da sessão
$_SESSION = array(); // Limpa os dados da sessão

// Se deseja matar a sessão completamente, apague também o cookie de sessão
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destrói a sessão
session_destroy();

// Limpa cookies adicionais (opcional, caso seu sistema use cookies específicos)
// Exemplo: remover um cookie chamado "remember_token"
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

// Resposta para o frontend (pode ser um JSON se for uma API)
header('Content-Type: application/json');
echo json_encode(['success' => true, 'message' => 'Logout realizado com sucesso']);
exit;
