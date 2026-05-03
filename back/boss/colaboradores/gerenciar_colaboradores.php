<?php
// Ativar exibição de erros para debug (comentado para produção)
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Criar conexão mysqli
$host = 'localhost';
$dbname = 'mygestor_example';
$username = 'root';
$password = '';

$conexao = new mysqli($host, $username, $password, $dbname);

if ($conexao->connect_error) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Erro na conexão com o banco de dados: ' . $conexao->connect_error
    ]);
    exit;
}



// Verificar se é uma requisição OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    $acao = $_POST['acao'] ?? '';
    
    switch ($acao) {
        case 'adicionar':
            adicionarColaborador($conexao);
            break;
        case 'editar':
            editarColaborador($conexao);
            break;
        case 'excluir':
            excluirColaborador($conexao);
            break;
        case 'listar':
            listarColaboradores($conexao);
            break;
        case 'detalhes':
            getDetalhesColaborador($conexao);
            break;
        default:
            throw new Exception('Ação não especificada');
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

function adicionarColaborador($conexao) {
    // Validar campos obrigatórios
    $camposObrigatorios = ['nome', 'email', 'departamento', 'tipo', 'status', 'dataAdmissao'];
    foreach ($camposObrigatorios as $campo) {
        if (empty($_POST[$campo])) {
            throw new Exception("Campo obrigatório não preenchido: $campo");
        }
    }
    
    // Validar CPF se fornecido
    if (!empty($_POST['cpf'])) {
        $cpf = preg_replace('/[^0-9]/', '', $_POST['cpf']);
        if (strlen($cpf) !== 11) {
            throw new Exception('CPF deve conter 11 dígitos');
        }
    }
    
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone'] ?? '');
    $departamento = trim($_POST['departamento']);
    $tipo = trim($_POST['tipo']);
    $status = trim($_POST['status']);
    $dataAdmissao = $_POST['dataAdmissao'];
    $dataNascimento = trim($_POST['dataNascimento'] ?? '');
    $rg = trim($_POST['rg'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    
    // Garantir que data_nascimento tenha um valor válido (campo NOT NULL)
    if (empty($dataNascimento)) {
        $dataNascimento = '1990-01-01'; // Data padrão se não fornecida
    }
    
    // Processar upload de foto
    $foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $foto = processarUploadFoto($_FILES['foto']);
    }
    
    // Decidir em qual tabela inserir baseado no tipo
    if ($tipo === 'administrador') {
        // Validar email único na tabela administrador
        $stmt = $conexao->prepare("SELECT id FROM administrador WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception('Email já cadastrado no sistema');
        }
        
        // Validar senha obrigatória para administradores
        if (empty($senha)) {
            throw new Exception('Senha é obrigatória para administradores');
        }
        
        // Preparar query de INSERT para administrador
        $insertFields = "nome, email, telefone, tempo_empresa, rg, cpf, senha";
        $insertValues = "?, ?, ?, ?, ?, ?, ?";
        $params = [$nome, $email, (int)preg_replace('/[^0-9]/', '', $telefone), $dataAdmissao, $rg, $cpf, password_hash($senha, PASSWORD_DEFAULT)];
        $types = "sssssss";
        
        // Adicionar foto se fornecida
        if ($foto) {
            $insertFields .= ", foto";
            $insertValues .= ", ?";
            $params[] = $foto;
            $types .= "s";
        }
        
        $stmt = $conexao->prepare("INSERT INTO administrador ($insertFields) VALUES ($insertValues)");
        $stmt->bind_param($types, ...$params);
    } else {
        // Validar email único na tabela usuario
        $stmt = $conexao->prepare("SELECT id FROM usuario WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception('Email já cadastrado no sistema');
        }
        
        // Inserir na tabela usuario
        $stmt = $conexao->prepare("
            INSERT INTO usuario (nome, email, telefone, departamento, status, tempo_empresa, foto, data_nascimento, rg, cpf)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->bind_param("ssssssssss", $nome, $email, $telefone, $departamento, $status, $dataAdmissao, $foto, $dataNascimento, $rg, $cpf);
    }
    
    if (!$stmt->execute()) {
        throw new Exception('Erro ao adicionar colaborador: ' . $stmt->error);
    }
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Colaborador adicionado com sucesso!',
        'id' => $conexao->insert_id
    ]);
}

function editarColaborador($conexao) {
    if (empty($_POST['id'])) {
        throw new Exception('ID do colaborador não fornecido');
    }
    
    // Validar CPF se fornecido
    if (!empty($_POST['cpf'])) {
        $cpf = preg_replace('/[^0-9]/', '', $_POST['cpf']);
        if (strlen($cpf) !== 11) {
            throw new Exception('CPF deve conter 11 dígitos');
        }
    }
    
    $id = $_POST['id'];
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone'] ?? '');
    $departamento = trim($_POST['departamento']);
    $tipo = trim($_POST['tipo']);
    $status = trim($_POST['status']);
    $dataAdmissao = $_POST['dataAdmissao'];
    $dataNascimento = trim($_POST['dataNascimento'] ?? '');
    $rg = trim($_POST['rg'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    
    // Garantir que data_nascimento tenha um valor válido (campo NOT NULL)
    if (empty($dataNascimento)) {
        $dataNascimento = '1990-01-01'; // Data padrão se não fornecida
    }
    
    // Processar upload de foto
    $foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $foto = processarUploadFoto($_FILES['foto']);
    }
    
    // Verificar se é um administrador (tem prefixo admin_)
    if (strpos($id, 'admin_') === 0) {
        $adminId = (int)str_replace('admin_', '', $id);
        
        // Validar email único na tabela administrador
        $stmt = $conexao->prepare("SELECT id FROM administrador WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $adminId);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception('Email já cadastrado no sistema');
        }
        
        // Preparar query de UPDATE para administrador
        $updateFields = "nome = ?, email = ?, telefone = ?, tempo_empresa = ?, rg = ?, cpf = ?";
        $params = [$nome, $email, (int)preg_replace('/[^0-9]/', '', $telefone), $dataAdmissao, $rg, $cpf];
        $types = "ssssss";
        
        // Adicionar senha se fornecida
        if (!empty($senha)) {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $updateFields .= ", senha = ?";
            $params[] = $senhaHash;
            $types .= "s";
        }
        
        // Adicionar foto se fornecida
        if ($foto) {
            $updateFields .= ", foto = ?";
            $params[] = $foto;
            $types .= "s";
        }
        
        $updateFields .= " WHERE id = ?";
        $params[] = $adminId;
        $types .= "i";
        
        $stmt = $conexao->prepare("UPDATE administrador SET $updateFields");
        $stmt->bind_param($types, ...$params);
    } else {
        // É um usuário (vendedor)
        $userId = (int)$id;
        
        // Validar email único na tabela usuario
        $stmt = $conexao->prepare("SELECT id FROM usuario WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $userId);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception('Email já cadastrado no sistema');
        }
        
        // Atualizar na tabela usuario
        $stmt = $conexao->prepare("
            UPDATE usuario 
            SET nome = ?, email = ?, telefone = ?, departamento = ?, status = ?, tempo_empresa = ?, data_nascimento = ?, rg = ?, cpf = ?
            WHERE id = ?
        ");
        
        $stmt->bind_param("sssssssssi", $nome, $email, $telefone, $departamento, $status, $dataAdmissao, $dataNascimento, $rg, $cpf, $userId);
    }
    
    if (!$stmt->execute()) {
        throw new Exception('Erro ao editar colaborador: ' . $stmt->error);
    }
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Colaborador atualizado com sucesso!'
    ]);
}

function excluirColaborador($conexao) {
    if (empty($_POST['id'])) {
        throw new Exception('ID do colaborador não fornecido');
    }
    
    $id = $_POST['id'];
    
    // Verificar se é um administrador (tem prefixo admin_)
    if (strpos($id, 'admin_') === 0) {
        $adminId = (int)str_replace('admin_', '', $id);
        
        // Verificar se o administrador existe
        $stmt = $conexao->prepare("SELECT id, foto FROM administrador WHERE id = ?");
        $stmt->bind_param("i", $adminId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            throw new Exception('Colaborador não encontrado');
        }
        
        $colaborador = $result->fetch_assoc();
        
        // Excluir foto se existir
        if (!empty($colaborador['foto'])) {
            $caminhoFoto = '../../uploads/' . $colaborador['foto'];
            if (file_exists($caminhoFoto)) {
                unlink($caminhoFoto);
            }
        }
        
        // Excluir administrador
        $stmt = $conexao->prepare("DELETE FROM administrador WHERE id = ?");
        $stmt->bind_param("i", $adminId);
    } else {
        // É um usuário (vendedor)
        $userId = (int)$id;
        
        // Verificar se o usuário existe
        $stmt = $conexao->prepare("SELECT id, foto FROM usuario WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            throw new Exception('Colaborador não encontrado');
        }
        
        $colaborador = $result->fetch_assoc();
        
        // Excluir foto se existir
        if (!empty($colaborador['foto'])) {
            $caminhoFoto = '../../uploads/' . $colaborador['foto'];
            if (file_exists($caminhoFoto)) {
                unlink($caminhoFoto);
            }
        }
        
        // Excluir usuário
        $stmt = $conexao->prepare("DELETE FROM usuario WHERE id = ?");
        $stmt->bind_param("i", $userId);
    }
    
    if (!$stmt->execute()) {
        throw new Exception('Erro ao excluir colaborador: ' . $stmt->error);
    }
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Colaborador excluído com sucesso!'
    ]);
}

function listarColaboradores($conexao) {
    $stmt = $conexao->prepare("
        SELECT id, nome, email, telefone, departamento, tipo, status, data_admissao, foto, data_criacao
        FROM funcionarios 
        ORDER BY nome ASC
    ");
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $colaboradores = [];
    while ($row = $result->fetch_assoc()) {
        $colaboradores[] = [
            'id' => $row['id'],
            'nome' => $row['nome'],
            'email' => $row['email'],
            'telefone' => $row['telefone'],
            'departamento' => $row['departamento'],
            'tipo' => $row['tipo'],
            'status' => $row['status'],
            'data_admissao' => $row['data_admissao'],
            'foto' => $row['foto'] ? 'https://mygestorexample.codesky.com.br/back/uploads/' . $row['foto'] : null,
            'data_criacao' => $row['data_criacao']
        ];
    }
    
    echo json_encode([
        'status' => 'success',
        'colaboradores' => $colaboradores
    ]);
}

function getDetalhesColaborador($conexao) {
    if (empty($_POST['id'])) {
        throw new Exception('ID do colaborador não fornecido');
    }
    
    $id = (int)$_POST['id'];
    
    $stmt = $conexao->prepare("
        SELECT id, nome, email, telefone, departamento, tipo, status, data_admissao, foto, data_criacao
        FROM funcionarios 
        WHERE id = ?
    ");
    
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('Colaborador não encontrado');
    }
    
    $colaborador = $result->fetch_assoc();
    $colaborador['foto'] = $colaborador['foto'] ? 'https://mygestorexample.codesky.com.br/back/uploads/' . $colaborador['foto'] : null;
    
    echo json_encode([
        'status' => 'success',
        'colaborador' => $colaborador
    ]);
}

function processarUploadFoto($arquivo) {
    $diretorioUpload = '../../uploads/';
    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'gif'];
    $tamanhoMaximo = 5 * 1024 * 1024; // 5MB
    
    // Verificar se o diretório existe
    if (!is_dir($diretorioUpload)) {
        mkdir($diretorioUpload, 0755, true);
    }
    
    // Validar extensão
    $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
    if (!in_array($extensao, $extensoesPermitidas)) {
        throw new Exception('Tipo de arquivo não permitido. Use apenas: ' . implode(', ', $extensoesPermitidas));
    }
    
    // Validar tamanho
    if ($arquivo['size'] > $tamanhoMaximo) {
        throw new Exception('Arquivo muito grande. Tamanho máximo: 5MB');
    }
    
    // Gerar nome único
    $nomeArquivo = 'func_' . time() . '_' . uniqid() . '.' . $extensao;
    $caminhoCompleto = $diretorioUpload . $nomeArquivo;
    
    // Mover arquivo
    if (!move_uploaded_file($arquivo['tmp_name'], $caminhoCompleto)) {
        throw new Exception('Erro ao fazer upload do arquivo');
    }
    
    return $nomeArquivo;
}
?>
