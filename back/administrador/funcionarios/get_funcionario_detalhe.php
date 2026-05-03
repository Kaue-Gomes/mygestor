<?php
require_once '../../conexao.php';

header('Content-Type: application/json');

// Configuração do log
$logDirectory = '../logs';
$logFile = $logDirectory . '/get_modal.log';

// Verifica e cria o diretório de logs se não existir
if (!file_exists($logDirectory)) {
    mkdir($logDirectory, 0777, true);
}

// Função para registrar logs
function logMessage($message) {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message" . PHP_EOL;
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

logMessage("Iniciando requisição para obter dados do funcionário");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    $errorMessage = 'ID inválido recebido: ' . $id;
    logMessage($errorMessage);
    echo json_encode(['success' => false, 'message' => 'ID inválido.']);
    exit;
}

logMessage("Buscando funcionário com ID: $id");

try {
    $sql = "SELECT u.id, u.nome, u.email, u.telefone, u.departamento, u.cpf, u.rg, u.status, u.foto, u.data_nascimento, u.id_endereco, u.tempo_empresa, 
               e.rua, e.numero, e.referencia, e.cep, e.bairro, e.cidade, e.uf
        FROM usuario u
        LEFT JOIN endereco e ON u.id_endereco = e.id
        WHERE u.id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    if ($stmt->rowCount() == 0) {
        $errorMessage = "Funcionário não encontrado com ID: $id";
        logMessage($errorMessage);
        echo json_encode(['success' => false, 'message' => 'Funcionário não encontrado.']);
        exit;
    }
    $endereco = 
    ($funcionario['rua'] ?? 'Sem rua') . ', ' . 
    ($funcionario['numero'] ?? 'S/N') . ' - ' . 
    ($funcionario['cidade'] ?? 'Cidade não informada') . '/' . 
    ($funcionario['uf'] ?? '--');
$funcionario['endereco'] = $endereco;

    $funcionario = $stmt->fetch(PDO::FETCH_ASSOC);
    logMessage("Funcionário encontrado: " . json_encode($funcionario));

    // Definir cargo conforme departamento
    if (strtolower($funcionario['departamento']) === 'vendas') {
        $funcionario['cargo'] = 'Desenvolvedor';
    } elseif (strtolower($funcionario['departamento']) === 'administração') {
        $funcionario['cargo'] = 'Administrador';
    } else {
        $funcionario['cargo'] = 'Outro';
    }

    // Montar endereço completo
    $endereco = ($funcionario['rua'] ?? '') . ', ' . ($funcionario['numero'] ?? '') . ' - ' . ($funcionario['cidade'] ?? '') . '/' . ($funcionario['uf'] ?? '');
    $funcionario['endereco'] = $endereco;

    logMessage("Dados do funcionário preparados para resposta: " . json_encode($funcionario));
    echo json_encode(['success' => true, 'data' => $funcionario]);

} catch (Exception $e) {
    $errorMessage = "Erro ao buscar funcionário: " . $e->getMessage();
    logMessage($errorMessage);
    echo json_encode(['success' => false, 'message' => 'Erro ao buscar funcionário.', 'error' => $e->getMessage()]);
}

logMessage("Requisição finalizada");
?>
