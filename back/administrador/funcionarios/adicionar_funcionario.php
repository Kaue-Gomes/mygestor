<?php
require_once '../../conexao.php';
header('Content-Type: application/json');

$baseDir = realpath(__DIR__ . '/../../');
$logDirectory = $baseDir . '/log';
$uploadDirectory = $baseDir . '/uploads/';
$uploadUrlBase = 'https://mygestorexample.codesky.com.br/back/uploads/';

// Cria diretórios se não existirem
foreach ([$logDirectory, $uploadDirectory] as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }
}

function registrarLogCriacao($msg) {
    global $logDirectory;
    $file = $logDirectory . '/adicionar_funcionario.log';
    $logMessage = "[" . date('Y-m-d H:i:s') . "] " . $msg . PHP_EOL;
    file_put_contents($file, $logMessage, FILE_APPEND | LOCK_EX);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    registrarLogCriacao("Erro: Método não permitido - " . $_SERVER['REQUEST_METHOD']);
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

try {
    $pdo->beginTransaction();

    // Define imagem padrão
    $fotoUrl = 'https://mygestorexample.codesky.com.br/back/uploads/semfoto.png';

    // Upload de Foto (opcional - substitui a imagem padrão se enviada corretamente)
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $tmpPath = $_FILES['foto']['tmp_name'];
        $originalName = basename($_FILES['foto']['name']);
        $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($fileExt, $allowedExt)) {
            throw new Exception('Formato de imagem inválido.');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $tmpPath);
        finfo_close($finfo);

        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {
            throw new Exception('Tipo MIME inválido.');
        }

        $safeName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
        $finalFileName = $safeName . '_' . time() . '.' . $fileExt;
        $destPath = $uploadDirectory . $finalFileName;

        if (!move_uploaded_file($tmpPath, $destPath)) {
            throw new Exception('Falha ao mover o arquivo de imagem.');
        }

        $fotoUrl = $uploadUrlBase . $finalFileName;
    }

    // Se endereço foi preenchido
    $id_endereco = null;
    if (!empty($_POST['cep']) || !empty($_POST['rua']) || !empty($_POST['numero'])) {
        $enderecoParams = [
            'cep' => preg_replace('/[^0-9]/', '', $_POST['cep'] ?? ''),
            'rua' => substr($_POST['rua'] ?? '', 0, 255),
            'numero' => substr($_POST['numero'] ?? '', 0, 20),
            'referencia' => substr($_POST['referencia'] ?? '', 0, 255),
            'bairro' => substr($_POST['bairro'] ?? '', 0, 100),
            'cidade' => substr($_POST['cidade'] ?? '', 0, 100),
            'uf' => substr(strtoupper($_POST['uf'] ?? ''), 0, 2)
        ];

        $sqlEndereco = "INSERT INTO endereco (cep, rua, numero, referencia, bairro, cidade, uf) 
                        VALUES (:cep, :rua, :numero, :referencia, :bairro, :cidade, :uf)";
        $stmtEndereco = $pdo->prepare($sqlEndereco);
        $stmtEndereco->execute($enderecoParams);
        $id_endereco = $pdo->lastInsertId();
    }

    // Hash da senha
    $senha = $_POST['senha'] ?? '';
    if (strlen($senha) < 8) {
        throw new Exception('A senha deve ter pelo menos 8 caracteres.');
    }
    $hashSenha = password_hash($senha, PASSWORD_DEFAULT);

    // Parâmetros do usuário (com RG e foto opcionais)
    $userParams = [
        'nome' => substr($_POST['nome'] ?? '', 0, 100),
        'email' => filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL),
        'telefone' => preg_replace('/[^0-9]/', '', $_POST['telefone'] ?? ''),
        'departamento' => substr($_POST['departamento'] ?? '', 0, 50),
        'status' => $_POST['status'] ?? 'ativo',  
        'cpf' => preg_replace('/[^0-9]/', '', $_POST['cpf'] ?? ''),
        'rg' => !empty($_POST['rg']) ? substr($_POST['rg'], 0, 20) : null,
        'tempo_empresa' => $_POST['tempo_empresa'] ?? null,
        'data_nascimento' => $_POST['data_nascimento'] ?? null,
        'senha' => $hashSenha,
        'id_endereco' => $id_endereco,
        'foto' => $fotoUrl
    ];

    // SQL de inserção
    $sqlUser = "INSERT INTO usuario 
        (nome, email, telefone, departamento, status, cpf, rg, tempo_empresa, data_nascimento, senha, id_endereco, foto)
        VALUES 
        (:nome, :email, :telefone, :departamento, :status, :cpf, :rg, :tempo_empresa, :data_nascimento, :senha, :id_endereco, :foto)";
    
    $stmtUser = $pdo->prepare($sqlUser);
    $stmtUser->execute($userParams);

    $pdo->commit();
    registrarLogCriacao("Novo funcionario adicionado com sucesso: Email=" . $userParams['email']);

    echo json_encode(['success' => true, 'message' => 'Funcionário adicionado com sucesso.']);

} catch (Exception $e) {
    $pdo->rollBack();
    registrarLogCriacao("Erro ao adicionar funcionario: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao adicionar funcionario.',
        'error' => $e->getMessage()
    ]);
}
?>
