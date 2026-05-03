<?php 
require_once '../../conexao.php';
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

$logFile = __DIR__ . '/../logs/log_erros_config.txt';

function logError($message) {
    global $logFile;
    $data = date('[Y-m-d H:i:s] ') . $message . PHP_EOL;
    file_put_contents($logFile, $data, FILE_APPEND);
}

function decryptId($encryptedId) {
    return base64_decode($encryptedId);
}

try {
    $encryptedId = $_POST['user_id'] ?? $_GET['id'] ?? null;

    if (!$encryptedId) {
        logError('ID do administrador não enviado.');
        echo json_encode(['success' => false, 'message' => 'ID do administrador não enviado']);
        exit;
    }

    $userId = decryptId($encryptedId);

    if (!is_numeric($userId)) {
        logError('ID inválido após descriptografia: ' . $userId);
        echo json_encode(['success' => false, 'message' => 'ID inválido']);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $stmt = $pdo->prepare("SELECT nome, email, telefone, foto FROM administrador WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode(['success' => true, 'user' => $user]);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action == 'update_info') {
            $nome = $_POST['nome'] ?? '';
            $email = $_POST['email'] ?? '';
            $telefone = $_POST['telefone'] ?? '';

            $stmt = $pdo->prepare("UPDATE administrador SET nome = ?, email = ?, telefone = ? WHERE id = ?");
            if ($stmt->execute([$nome, $email, $telefone, $userId])) {
                echo json_encode(['success' => true, 'message' => 'Informações atualizadas com sucesso']);
            } else {
                logError('Falha ao atualizar informações: ' . implode(' | ', $stmt->errorInfo()));
                echo json_encode(['success' => false, 'message' => 'Erro ao atualizar informações']);
            }
            exit;
        }

        if ($action == 'update_password') {
            $senhaAtual = $_POST['senhaAtual'] ?? '';
            $novaSenha = $_POST['novaSenha'] ?? '';
            $confirmarSenha = $_POST['confirmarSenha'] ?? '';

            $stmt = $pdo->prepare("SELECT senha FROM administrador WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user || !password_verify($senhaAtual, $user['senha'])) {
                logError('Senha atual incorreta para administrador_id: ' . $userId);
                echo json_encode(['success' => false, 'message' => 'Senha atual incorreta']);
                exit;
            }

            if ($novaSenha !== $confirmarSenha) {
                logError('Senhas novas não conferem para administrador_id: ' . $userId);
                echo json_encode(['success' => false, 'message' => 'As senhas não conferem']);
                exit;
            }

            $novaSenhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE administrador SET senha = ? WHERE id = ?");
            if ($stmt->execute([$novaSenhaHash, $userId])) {
                echo json_encode(['success' => true, 'message' => 'Senha alterada com sucesso']);
            } else {
                logError('Erro ao atualizar senha: ' . implode(' | ', $stmt->errorInfo()));
                echo json_encode(['success' => false, 'message' => 'Erro ao atualizar senha']);
            }
            exit;
        }

        if ($action == 'update_photo' && isset($_FILES['photo'])) {
            $file = $_FILES['photo'];
            $allowedTypes = ['image/jpeg', 'image/png'];

            if (!in_array($file['type'], $allowedTypes) || $file['size'] > 2 * 1024 * 1024) {
                logError('Upload de foto inválido. Tipo: ' . $file['type'] . ' | Tamanho: ' . $file['size']);
                echo json_encode(['success' => false, 'message' => 'Arquivo inválido (Apenas JPG/PNG até 2MB)']);
                exit;
            }

            $targetDir = __DIR__ . '/uploads/';
            if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

            $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = 'admin_' . $userId . '_' . time() . '.' . $fileExtension;
            $targetFile = $targetDir . $fileName;

            if (move_uploaded_file($file['tmp_name'], $targetFile)) {
                // URL pública
                $publicUrl = 'https://mygestorexample.codesky.com.br/back/administrador/config/uploads/' . $fileName;

                // Salva a URL no banco
                $stmt = $pdo->prepare("UPDATE administrador SET foto = ? WHERE id = ?");
                $stmt->execute([$publicUrl, $userId]);

                echo json_encode([
                    'success' => true,
                    'message' => 'Foto atualizada com sucesso',
                    'newPhotoUrl' => $publicUrl
                ]);
            } else {
                logError('Falha ao mover o arquivo para: ' . $targetFile);
                echo json_encode(['success' => false, 'message' => 'Falha ao fazer upload da foto']);
            }
            exit;
        }

        logError('Ação POST não reconhecida: ' . $action);
        echo json_encode(['success' => false, 'message' => 'Ação não reconhecida']);
    }
} catch (Exception $e) {
    logError('Erro geral: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erro no servidor: ' . $e->getMessage()]);
}
?>
