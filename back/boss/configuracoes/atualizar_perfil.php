<?php
require_once '../../conexao.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

try {
    // Receber dados JSON
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data) {
        throw new Exception('Dados inválidos recebidos');
    }
    
    // Validar dados obrigatórios
    if (empty($data['nome']) || empty($data['email'])) {
        throw new Exception('Nome e email são obrigatórios');
    }
    
    // Sanitizar dados
    $nome = trim($data['nome']);
    $email = trim($data['email']);
    $telefone = isset($data['telefone']) ? trim($data['telefone']) : '';
    $departamento = isset($data['departamento']) ? trim($data['departamento']) : '';
    $senha_atual = isset($data['senha_atual']) ? $data['senha_atual'] : '';
    $nova_senha = isset($data['nova_senha']) ? $data['nova_senha'] : '';
    
    // Validar email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Email inválido');
    }
    
    // Verificar se o email já existe (exceto para o usuário atual)
    $sql = "SELECT id FROM boss WHERE email = ? AND id != 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        throw new Exception('Email já está em uso');
    }
    
    // Se uma nova senha foi fornecida, validar a senha atual
    if (!empty($nova_senha)) {
        if (empty($senha_atual)) {
            throw new Exception('Senha atual é obrigatória para alterar a senha');
        }
        
        // Verificar senha atual
        $sql = "SELECT senha FROM boss WHERE id = 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$usuario || !password_verify($senha_atual, $usuario['senha'])) {
            throw new Exception('Senha atual incorreta');
        }
        
        // Hash da nova senha
        $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
        
        // Atualizar com nova senha
        $sql = "UPDATE boss SET nome = ?, email = ?, telefone = ?, departamento = ?, senha = ? WHERE id = 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $email, $telefone, $departamento, $senha_hash]);
    } else {
        // Atualizar sem alterar senha
        $sql = "UPDATE boss SET nome = ?, email = ?, telefone = ?, departamento = ? WHERE id = 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $email, $telefone, $departamento]);
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Perfil atualizado com sucesso'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao atualizar perfil: ' . $e->getMessage()
    ]);
}
?>
