<?php
// Incluir sistema de segurança
require_once '../../security/init_security.php';

// Verificar se usuário tem permissão
if (!hasPermission('manage_colaboradores')) {
    errorResponse('Permissão insuficiente', 403);
}

// Verificar se é uma requisição POST
if (!isPostRequest()) {
    errorResponse('Método não permitido', 405);
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verificar se é uma edição ou novo colaborador
    $id = $_POST['id'] ?? null;
    $isEdit = !empty($id);

    // Validar dados obrigatórios
    $requiredFields = ['nome', 'email', 'telefone', 'departamento', 'dataNascimento', 'tempoEmpresa', 'cpf', 'status'];
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            errorResponse("Campo obrigatório não preenchido: $field", 400);
        }
    }

    // Validar e sanitizar dados
    $dados = [
        'nome' => filter_var($_POST['nome'], FILTER_SANITIZE_STRING),
        'email' => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
        'telefone' => preg_replace('/[^0-9]/', '', $_POST['telefone']),
        'departamento' => filter_var($_POST['departamento'], FILTER_SANITIZE_STRING),
        'data_nascimento' => $_POST['dataNascimento'],
        'tempo_empresa' => $_POST['tempoEmpresa'],
        'rg' => filter_var($_POST['rg'] ?? '', FILTER_SANITIZE_STRING),
        'cpf' => preg_replace('/[^0-9]/', '', $_POST['cpf']),
        'status' => in_array($_POST['status'], ['ativo', 'inativo']) ? $_POST['status'] : 'ativo'
    ];

    // Processar upload de foto se houver
    $foto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploadValidation = validateFileUpload($_FILES['foto'], ['jpg', 'jpeg', 'png', 'gif'], 5242880);
        
        if (!$uploadValidation['valid']) {
            errorResponse($uploadValidation['message'], 400);
        }

        $uploadDir = '../../uploads/';
        $fileExtension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $fileName = 'colaborador_' . uniqid() . '.' . $fileExtension;
        $uploadPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadPath)) {
            $foto = 'https://mygestorexample.codesky.com.br/back/uploads/' . $fileName;
        } else {
            errorResponse('Erro ao fazer upload da imagem', 500);
        }
    }

    // Processar senha
    if (!empty($_POST['senha'])) {
        $dados['senha'] = password_hash($_POST['senha'], PASSWORD_ARGON2ID);
    }

    if ($isEdit) {
        // Atualizar colaborador existente
        $sql = "UPDATE usuario SET 
                nome = :nome,
                email = :email,
                telefone = :telefone,
                departamento = :departamento,
                data_nascimento = :data_nascimento,
                tempo_empresa = :tempo_empresa,
                rg = :rg,
                cpf = :cpf,
                status = :status";

        // Adicionar senha apenas se foi fornecida
        if (isset($dados['senha'])) {
            $sql .= ", senha = :senha";
        }

        // Adicionar foto apenas se foi enviada
        if ($foto) {
            $sql .= ", foto = :foto";
            $dados['foto'] = $foto;
        }

        $sql .= " WHERE id = :id";
        $dados['id'] = $id;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($dados);
        
        $message = 'Colaborador atualizado com sucesso';
    } else {
        // Inserir novo colaborador
        $sql = "INSERT INTO usuario (nome, email, telefone, departamento, data_nascimento, tempo_empresa, rg, cpf, status";
        $values = "VALUES (:nome, :email, :telefone, :departamento, :data_nascimento, :tempo_empresa, :rg, :cpf, :status";
        
        if (isset($dados['senha'])) {
            $sql .= ", senha";
            $values .= ", :senha";
        }
        
        if ($foto) {
            $sql .= ", foto";
            $values .= ", :foto";
            $dados['foto'] = $foto;
        }
        
        $sql .= ") " . $values . ")";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($dados);
        
        $message = 'Colaborador adicionado com sucesso';
    }

    successResponse(['message' => $message]);

} catch (PDOException $e) {
    error_log("Erro na operação de colaborador: " . $e->getMessage());
    errorResponse('Erro interno do servidor', 500);
} catch (Exception $e) {
    error_log("Erro geral na operação de colaborador: " . $e->getMessage());
    errorResponse('Erro interno do servidor', 500);
}
?>
