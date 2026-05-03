<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once '../../conexao.php';

try {
    // Verificar se é uma requisição POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método não permitido');
    }

    // Validar campos obrigatórios
    $camposObrigatorios = ['tipo', 'titulo', 'conteudo', 'destinatarios', 'periodo', 'data_inicio'];
    foreach ($camposObrigatorios as $campo) {
        if (!isset($_POST[$campo]) || empty($_POST[$campo])) {
            throw new Exception("Campo {$campo} é obrigatório");
        }
    }

    $tipo = $_POST['tipo'];
    $titulo = trim($_POST['titulo']);
    $conteudo = trim($_POST['conteudo']);
    $destinatarios = $_POST['destinatarios'];
    $periodo = $_POST['periodo'];
    $dataInicio = $_POST['data_inicio'];
    $dataFim = null;
    $ativa = isset($_POST['ativa']) ? 1 : 0;

    // Validar tipo de mensagem
    $tiposValidos = ['aniversario', 'geral', 'promocao', 'manutencao'];
    if (!in_array($tipo, $tiposValidos)) {
        throw new Exception('Tipo de mensagem inválido');
    }

    // Validar destinatários
    $destinatariosValidos = ['todos', 'clientes', 'vendedores', 'administradores'];
    if (!in_array($destinatarios, $destinatariosValidos)) {
        throw new Exception('Destinatários inválidos');
    }

    // Calcular data de fim se não for permanente
    if ($periodo !== 'permanente') {
        $dataInicioObj = new DateTime($dataInicio);
        $dias = intval($periodo);
        $dataInicioObj->add(new DateInterval("P{$dias}D"));
        $dataFim = $dataInicioObj->format('Y-m-d');
    }

    // Inserir mensagem no banco
    $sql = "INSERT INTO mensagens (tipo, titulo, conteudo, destinatarios, periodo, data_inicio, data_fim, ativa, data_criacao) 
            VALUES (:tipo, :titulo, :conteudo, :destinatarios, :periodo, :data_inicio, :data_fim, :ativa, NOW())";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':tipo' => $tipo,
        ':titulo' => $titulo,
        ':conteudo' => $conteudo,
        ':destinatarios' => $destinatarios,
        ':periodo' => $periodo,
        ':data_inicio' => $dataInicio,
        ':data_fim' => $dataFim,
        ':ativa' => $ativa
    ]);

    $mensagemId = $pdo->lastInsertId();

    echo json_encode([
        'success' => true,
        'message' => 'Mensagem salva com sucesso',
        'id' => $mensagemId
    ]);

} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao salvar mensagem: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
