<?php
require_once '../conexao.php';

header('Content-Type: application/json');

// Função para registrar logs
function registrarLogErro($mensagem) {
    $logDir = __DIR__ . '/../logs';
    if (!file_exists($logDir)) {
        mkdir($logDir, 0777, true);
    }
    $logFile = $logDir . '/erros.log';
    $dataHora = date('Y-m-d H:i:s');
    $mensagemCompleta = "[{$dataHora}] {$mensagem}\n";
    file_put_contents($logFile, $mensagemCompleta, FILE_APPEND);
}

// Verifica se o ID foi fornecido
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $msg = 'ID do cliente não fornecido';
    registrarLogErro($msg);
    echo json_encode([
        'success' => false,
        'message' => $msg
    ]);
    http_response_code(400);
    exit;
}

$id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

if ($id === false) {
    $msg = 'ID do cliente inválido: ' . $_GET['id'];
    registrarLogErro($msg);
    echo json_encode([
        'success' => false,
        'message' => 'ID do cliente inválido'
    ]);
    http_response_code(400);
    exit;
}

try {
    $sql = "
        SELECT 
            c.id,
            c.nome,
            c.rg,
            c.cpf,
            c.email,
            c.numero AS telefone,
            c.avaliacao,
            c.como_conheceu,
            c.data_cadastro,
            c.id_endereco,
            e.rua,
            e.bairro,
            e.numero AS endereco_numero,
            e.referencia,
            e.cep
        FROM clientes c
        LEFT JOIN endereco e ON e.id = c.id_endereco
        WHERE c.id = :id
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$cliente) {
        $msg = "Cliente com ID {$id} não encontrado";
        registrarLogErro($msg);
        echo json_encode([
            'success' => false,
            'message' => 'Cliente não encontrado'
        ]);
        http_response_code(404);
        exit;
    }

    $endereco = null;
    if ($cliente['id_endereco']) {
        $endereco = [
            'id' => $cliente['id_endereco'],
            'rua' => $cliente['rua'],
            'bairro' => $cliente['bairro'],
            'numero' => $cliente['endereco_numero'],
            'referencia' => $cliente['referencia'],
            'cep' => $cliente['cep']
        ];
    }

    $response = [
        'success' => true,
        'data' => [
            'id' => $cliente['id'],
            'nome' => $cliente['nome'],
            'rg' => $cliente['rg'],
            'cpf' => $cliente['cpf'],
            'email' => $cliente['email'],
            'telefone' => $cliente['telefone'],
            'avaliacao' => $cliente['avaliacao'],
            'como_conheceu' => $cliente['como_conheceu'],
            'data_cadastro' => $cliente['data_cadastro'],
            'endereco' => $endereco
        ]
    ];

    echo json_encode($response);

} catch (PDOException $e) {
    registrarLogErro("PDOException: {$e->getMessage()} | SQL: {$sql} | ID: {$id}");
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno no servidor'
    ]);
    http_response_code(500);
} catch (Exception $e) {
    registrarLogErro("Exception: {$e->getMessage()} | ID: {$id}");
    echo json_encode([
        'success' => false,
        'message' => 'Ocorreu um erro inesperado'
    ]);
    http_response_code(500);
}
