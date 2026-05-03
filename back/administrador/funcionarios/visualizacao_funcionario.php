<?php
require_once '../../conexao.php';
header('Content-Type: application/json');

// Diretório de logs
$baseDir = realpath(__DIR__ . '/../../'); 
$logDirectory = $baseDir . '/logs';

// Cria diretório de logs se não existir
if (!file_exists($logDirectory)) {
    if (!mkdir($logDirectory, 0777, true)) {
        die(json_encode(['success' => false, 'message' => "Falha ao criar diretório de logs: $logDirectory"]));
    }
}

// Função para registrar logs com data/hora e detalhamento
function registrarLogVisualizacao($mensagem) {
    global $logDirectory;
    $file = $logDirectory . '/visualizacao_funcionario.log';
    $log = "[" . date('Y-m-d H:i:s') . "] " . $mensagem . PHP_EOL;
    file_put_contents($file, $log, FILE_APPEND | LOCK_EX);
}

// Apenas método GET permitido
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    registrarLogVisualizacao("ERRO 405 - Método inválido: {$_SERVER['REQUEST_METHOD']}");
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

// Validar ID recebido
$id = intval($_GET['id'] ?? 0);
registrarLogVisualizacao("Requisição recebida. ID informado: $id");

if ($id <= 0) {
    registrarLogVisualizacao("ERRO: ID inválido ou ausente.");
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

try {
    registrarLogVisualizacao("Iniciando consulta no banco de dados para ID: $id");

    $sql = "SELECT 
                u.id, u.nome, u.email, u.telefone, u.departamento, 
                u.status, u.cpf, u.rg, u.data_nascimento, u.foto, u.tempo_empresa,
                e.cep, e.rua, e.numero, e.referencia, e.bairro, e.cidade, e.uf
            FROM usuario u 
            LEFT JOIN endereco e ON u.id_endereco = e.id 
            WHERE u.id = :id";

    registrarLogVisualizacao("SQL Preparado: $sql | Parametros: id=$id");

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        registrarLogVisualizacao("ERRO: Nenhum funcionário encontrado para o ID $id");
        echo json_encode(['success' => false, 'message' => 'Funcionário não encontrado']);
        exit;
    }

    // Log de resumo dos dados encontrados (sem dados sensíveis completos)
    $dadosResumo = [
        'id' => $data['id'],
        'nome' => $data['nome'],
        'email' => $data['email'],
        'departamento' => $data['departamento'],
        'status' => $data['status']
    ];
    registrarLogVisualizacao("Funcionário encontrado: " . json_encode($dadosResumo));

    // Formatação de campos sensíveis
    if (!empty($data['cpf'])) {
        $data['cpf_formatado'] = substr($data['cpf'], 0, 3) . '.***.***-' . substr($data['cpf'], -2);
    }
    if (!empty($data['rg'])) {
        $data['rg_formatado'] = substr($data['rg'], 0, 2) . '.***.***-' . substr($data['rg'], -1);
    }

    registrarLogVisualizacao("Finalizando com sucesso para ID: $id");
    echo json_encode([
        'success' => true,
        'data' => $data,
        'message' => 'Dados do funcionário recuperados com sucesso'
    ]);

} catch (Exception $e) {
    registrarLogVisualizacao("ERRO na consulta para ID: $id - " . $e->getMessage());
    registrarLogVisualizacao("Stack Trace: " . $e->getTraceAsString());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro na consulta',
        'error' => $e->getMessage()
    ]);
}
?>
