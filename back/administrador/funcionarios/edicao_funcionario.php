<?php
require_once '../../conexao.php';
header('Content-Type: application/json');

// Configuração de caminhos
$baseDir = realpath(__DIR__ . '/../../');
$logDirectory = $baseDir . '/log';
$log_dir = '../log';
if (!is_dir($log_dir)) {
    mkdir($log_dir, 0777, true);
}
$uploadDirectory = $baseDir . '/uploads/';
$uploadUrlBase = 'https://mygestorexample.codesky.com.br/back/uploads/';

// Criar diretórios se não existirem
foreach ([$logDirectory, $uploadDirectory] as $dir) {
    if (!file_exists($dir) && !mkdir($dir, 0777, true)) {
        die(json_encode(['success' => false, 'message' => "Falha ao criar diretório: $dir"]));
    }
}

if (!is_writable($uploadDirectory)) {
    die(json_encode(['success' => false, 'message' => 'Diretório de uploads sem permissão de escrita']));
}

// Função de log
function registrarLogEdicao($msg) {
    global $logDirectory;
    $file = $logDirectory . '/edicao_funcionario.log';
    $logMessage = "[" . date('Y-m-d H:i:s') . "] " . $msg . PHP_EOL;
    file_put_contents($file, $logMessage, FILE_APPEND | LOCK_EX);
}

// Somente POST permitido
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    registrarLogEdicao("Erro: Método não permitido - " . $_SERVER['REQUEST_METHOD']);
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

// Validar ID
$id = intval($_POST['id'] ?? 0);
if ($id <= 0) {
    registrarLogEdicao("Erro: ID inválido recebido - $id");
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

registrarLogEdicao("Iniciando processamento para edição do funcionário ID: $id");

try {
    $pdo->beginTransaction();
    $fotoUrl = null;

    // Upload de foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        registrarLogEdicao("Processando upload de foto para funcionário ID: $id");

        $tmpPath = $_FILES['foto']['tmp_name'];
        $originalName = basename($_FILES['foto']['name']);
        $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($fileExt, $allowedExt)) {
            throw new Exception('Apenas imagens nos formatos JPG, PNG, GIF ou WEBP são permitidas.');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $tmpPath);
        finfo_close($finfo);

        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {
            throw new Exception('Tipo de arquivo inválido.');
        }

        $safeName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
        $finalFileName = $safeName . '_' . time() . '.' . $fileExt;
        $destPath = $uploadDirectory . $finalFileName;

        if (!move_uploaded_file($tmpPath, $destPath)) {
            throw new Exception('Falha ao salvar a imagem.');
        }

        $fotoUrl = $uploadUrlBase . $finalFileName;
        registrarLogEdicao("Upload de foto concluído com sucesso. URL: $fotoUrl");
    }

    // Atualizar endereço
    registrarLogEdicao("Processando endereço para funcionário ID: $id");
    $stmtEndereco = $pdo->prepare("SELECT id_endereco FROM usuario WHERE id = :id");
    $stmtEndereco->execute(['id' => $id]);
    $id_endereco = $stmtEndereco->fetchColumn();

    $enderecoParams = [
        'cep' => preg_replace('/[^0-9]/', '', $_POST['cep'] ?? ''),
        'rua' => substr($_POST['rua'] ?? '', 0, 255),
        'numero' => substr($_POST['numero'] ?? '', 0, 20),
        'referencia' => substr($_POST['referencia'] ?? '', 0, 255),
        'bairro' => substr($_POST['bairro'] ?? '', 0, 100),
        'cidade' => substr($_POST['cidade'] ?? '', 0, 100),
        'uf' => substr(strtoupper($_POST['uf'] ?? ''), 0, 2)
    ];

    if ($id_endereco) {
        registrarLogEdicao("Atualizando endereço existente ID: $id_endereco");
        $sqlEndereco = "UPDATE endereco SET 
                            cep = :cep, 
                            rua = :rua, 
                            numero = :numero, 
                            referencia = :referencia, 
                            bairro = :bairro, 
                            cidade = :cidade, 
                            uf = :uf 
                        WHERE id = :id_endereco";
        $enderecoParams['id_endereco'] = $id_endereco;
        $pdo->prepare($sqlEndereco)->execute($enderecoParams);
    } else {
        registrarLogEdicao("Criando novo endereço");
        $sqlEndereco = "INSERT INTO endereco 
                        (cep, rua, numero, referencia, bairro, cidade, uf) 
                        VALUES 
                        (:cep, :rua, :numero, :referencia, :bairro, :cidade, :uf)";
        $pdo->prepare($sqlEndereco)->execute($enderecoParams);
        $id_endereco = $pdo->lastInsertId();

        $pdo->prepare("UPDATE usuario SET id_endereco = :id_endereco WHERE id = :id")
            ->execute(['id_endereco' => $id_endereco, 'id' => $id]);
    }

    // Corrigindo o problema: Se tempo_empresa vier vazio, buscar o valor atual
    $tempo_empresa = $_POST['tempo_empresa'] ?? null;

    if (empty($tempo_empresa)) {
        $stmtAtual = $pdo->prepare("SELECT tempo_empresa FROM usuario WHERE id = :id");
        $stmtAtual->execute(['id' => $id]);
        $tempo_empresa = $stmtAtual->fetchColumn();
    }

    // Atualizar dados do usuário
    registrarLogEdicao("Atualizando dados principais do funcionário ID: $id");

    $userParams = [
        'nome' => substr($_POST['nome'] ?? '', 0, 100),
        'email' => filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL),
        'telefone' => preg_replace('/[^0-9]/', '', $_POST['telefone'] ?? ''),
        'departamento' => substr($_POST['departamento'] ?? '', 0, 50),
        'status' => in_array($_POST['status'] ?? '', ['ativo', 'inativo', 'ferias']) ? $_POST['status'] : 'ativo',
        'cpf' => preg_replace('/[^0-9]/', '', $_POST['cpf'] ?? ''),
        'rg' => substr($_POST['rg'] ?? '', 0, 20),
        'data_nascimento' => $_POST['data_nascimento'] ?? null,
        'tempo_empresa' => $tempo_empresa,
        'id' => $id
    ];

    if (!empty($userParams['cpf']) && strlen($userParams['cpf']) !== 11) {
        throw new Exception('CPF inválido. Deve conter 11 dígitos.');
    }

    $sqlUser = "UPDATE usuario SET 
                nome = :nome, 
                email = :email, 
                telefone = :telefone, 
                departamento = :departamento, 
                status = :status, 
                cpf = :cpf, 
                rg = :rg, 
                tempo_empresa = :tempo_empresa,
                data_nascimento = :data_nascimento";

    if ($fotoUrl) {
        $sqlUser .= ", foto = :foto";
        $userParams['foto'] = $fotoUrl;
    }

    $sqlUser .= " WHERE id = :id";

    $stmtUser = $pdo->prepare($sqlUser);
    $stmtUser->execute($userParams);

    $pdo->commit();
    registrarLogEdicao("Edição concluída com sucesso para funcionário ID: $id");

    echo json_encode([
        'success' => true,
        'message' => 'Funcionário atualizado com sucesso.',
        'fotoUrl' => $fotoUrl
    ]);

} catch (Exception $e) {
    $pdo->rollBack();
    registrarLogEdicao("ERRO na edição do funcionário ID: $id - " . $e->getMessage());
    registrarLogEdicao("StackTrace: " . $e->getTraceAsString());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao atualizar funcionário',
        'error' => $e->getMessage()
    ]);
}
?>
