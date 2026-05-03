<?php
require_once '../conexao.php';

header('Content-Type: application/json');

// Função para registrar logs
function registrarLog($mensagem, $tipo = 'erro') {
    $logDir = __DIR__ . '/../logs';
    if (!file_exists($logDir)) {
        mkdir($logDir, 0777, true);
    }
    $logFile = $logDir . '/' . $tipo . '.log';
    $dataHora = date('Y-m-d H:i:s');
    $mensagemCompleta = "[{$dataHora}] {$mensagem}\n";
    file_put_contents($logFile, $mensagemCompleta, FILE_APPEND);
}

// Verifica se a requisição é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $msg = 'Método não permitido. Requisição deve ser POST';
    registrarLog($msg);
    echo json_encode([
        'success' => false,
        'message' => $msg
    ]);
    http_response_code(405);
    exit;
}

// Verifica se o ID foi fornecido
if (!isset($_POST['id']) || empty($_POST['id'])) {
    $msg = 'ID do cliente não fornecido';
    registrarLog($msg);
    echo json_encode([
        'success' => false,
        'message' => $msg
    ]);
    http_response_code(400);
    exit;
}

$id = filter_var($_POST['id'], FILTER_VALIDATE_INT);

if ($id === false) {
    $msg = 'ID do cliente inválido: ' . $_POST['id'];
    registrarLog($msg);
    echo json_encode([
        'success' => false,
        'message' => 'ID do cliente inválido'
    ]);
    http_response_code(400);
    exit;
}

// Validação dos dados recebidos
$camposObrigatorios = ['nome', 'email', 'cpf', 'telefone'];
$dadosFaltantes = [];

foreach ($camposObrigatorios as $campo) {
    if (!isset($_POST[$campo])) { // <-- Correção feita aqui
        $dadosFaltantes[] = $campo;
    }
}

if (!empty($dadosFaltantes)) {
    $msg = 'Campos obrigatórios faltando: ' . implode(', ', $dadosFaltantes);
    registrarLog($msg);
    echo json_encode([
        'success' => false,
        'message' => 'Preencha todos os campos obrigatórios',
        'missing_fields' => $dadosFaltantes
    ]);
    http_response_code(400);
    exit;
}


// Sanitização dos dados
$dadosCliente = [
    ':id' => $id,
    ':nome' => filter_var($_POST['nome'], FILTER_SANITIZE_STRING),
    ':email' => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
    ':cpf' => preg_replace('/[^0-9]/', '', $_POST['cpf']),
    ':rg' => isset($_POST['rg']) ? preg_replace('/[^0-9]/', '', $_POST['rg']) : null,
    ':telefone' => preg_replace('/[^0-9]/', '', $_POST['telefone']),
    ':avaliacao' => isset($_POST['avaliacao']) ? filter_var($_POST['avaliacao'], FILTER_VALIDATE_INT) : null,
    ':como_conheceu' => isset($_POST['como_conheceu']) ? filter_var($_POST['como_conheceu'], FILTER_SANITIZE_STRING) : null
];

try {
    // Inicia transação
    $pdo->beginTransaction();

    // Atualiza dados básicos do cliente
    $sqlCliente = "
        UPDATE clientes SET
            nome = :nome,
            email = :email,
            cpf = :cpf,
            rg = :rg,
            numero = :telefone,
            avaliacao = :avaliacao,
            como_conheceu = :como_conheceu,
            data_atualizacao = NOW()
        WHERE id = :id
    ";

    $stmtCliente = $pdo->prepare($sqlCliente);
    $stmtCliente->execute($dadosCliente);

    // Verifica se o cliente foi atualizado
    if ($stmtCliente->rowCount() === 0) {
        throw new Exception("Nenhum cliente encontrado com ID {$id} para atualização");
    }

    // Atualiza endereço se os dados foram fornecidos
    if (isset($_POST['endereco']) && is_array($_POST['endereco'])) {
        $endereco = $_POST['endereco'];
        $dadosEndereco = [
            ':rua' => filter_var($endereco['rua'] ?? '', FILTER_SANITIZE_STRING),
            ':bairro' => filter_var($endereco['bairro'] ?? '', FILTER_SANITIZE_STRING),
            ':numero' => filter_var($endereco['numero'] ?? '', FILTER_SANITIZE_STRING),
            ':referencia' => filter_var($endereco['referencia'] ?? '', FILTER_SANITIZE_STRING),
            ':cep' => preg_replace('/[^0-9]/', '', $endereco['cep'] ?? ''),
            ':id_cliente' => $id
        ];

        // Verifica se o cliente já tem endereço cadastrado
        $sqlVerificaEndereco = "SELECT id_endereco FROM clientes WHERE id = :id";
        $stmtVerifica = $pdo->prepare($sqlVerificaEndereco);
        $stmtVerifica->execute([':id' => $id]);
        $resultado = $stmtVerifica->fetch(PDO::FETCH_ASSOC);

        if ($resultado && $resultado['id_endereco']) {
            // Atualiza endereço existente
            $sqlEndereco = "
                UPDATE endereco SET
                    rua = :rua,
                    bairro = :bairro,
                    numero = :numero,
                    referencia = :referencia,
                    cep = :cep
                WHERE id = :id_endereco
            ";
            $dadosEndereco[':id_endereco'] = $resultado['id_endereco'];
        } else {
            // Insere novo endereço
            $sqlEndereco = "
                INSERT INTO endereco (rua, bairro, numero, referencia, cep)
                VALUES (:rua, :bairro, :numero, :referencia, :cep)
            ";
        }

        $stmtEndereco = $pdo->prepare($sqlEndereco);
        $stmtEndereco->execute($dadosEndereco);

        // Se for um novo endereço, atualiza o ID no cliente
        if (!$resultado || !$resultado['id_endereco']) {
            $idEndereco = $pdo->lastInsertId();
            $sqlAtualizaEndereco = "UPDATE clientes SET id_endereco = :id_endereco WHERE id = :id";
            $stmtAtualiza = $pdo->prepare($sqlAtualizaEndereco);
            $stmtAtualiza->execute([':id_endereco' => $idEndereco, ':id' => $id]);
        }
    }

    // Confirma a transação
    $pdo->commit();

    // Registra log de sucesso
    registrarLog("Cliente ID {$id} atualizado com sucesso", 'info');

    echo json_encode([
        'success' => true,
        'message' => 'Cliente atualizado com sucesso',
        'data' => [
            'id' => $id,
            'nome' => $dadosCliente[':nome'],
            'email' => $dadosCliente[':email']
        ]
    ]);

} catch (PDOException $e) {
    $pdo->rollBack();
    registrarLog("PDOException: {$e->getMessage()} | ID: {$id} | SQL: " . ($sqlCliente ?? 'N/A'));
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao atualizar cliente no banco de dados'
    ]);
    http_response_code(500);
} catch (Exception $e) {
    $pdo->rollBack();
    registrarLog("Exception: {$e->getMessage()} | ID: {$id}");
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
    http_response_code(500);
}
