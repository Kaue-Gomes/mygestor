<?php
header('Content-Type: application/json');

define('LOG_DIR',  __DIR__ . '/../logs');
define('LOG_FILE', LOG_DIR . '/logsEdit.log');
define('UPLOAD_DIR', __DIR__ . '/../uploads');

require_once '../conexao.php';

function registrar_log($msg) {
    if (!is_dir(LOG_DIR)) mkdir(LOG_DIR, 0777, true);
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'IP';
    file_put_contents(
        LOG_FILE,
        sprintf("[%s] [%s] %s\n", date('Y-m-d H:i:s'), $ip, $msg),
        FILE_APPEND | LOCK_EX
    );
}

// Verifica se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status'=>'error','mensagem'=>'Método inválido. Use POST.']);
    exit;
}

// Inicializa $data conforme o tipo de conteúdo
$data = [];
if (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'multipart/form-data') !== false) {
    $data = $_POST;
    registrar_log("Dados recebidos (multipart/form-data): " . print_r($data, true));
    registrar_log("Arquivos recebidos: " . print_r($_FILES, true));
} else {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true) ?? [];
    registrar_log("Dados recebidos (JSON): " . print_r($data, true));
}

$acao = $data['acao'] ?? null;
$id   = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

// Busca de dados
if ($acao === 'buscar' && $id) {
    try {
        $veiculo = $pdo->prepare("SELECT * FROM veiculo WHERE id = :id");
        $veiculo->execute([':id'=>$id]);
        $row = $veiculo->fetch(PDO::FETCH_ASSOC);

        if (!$row) throw new Exception('Veículo não encontrado');

        echo json_encode(['status'=>'success','veiculo'=>$row]);
    } catch (Exception $e) {
        registrar_log($e->getMessage());
        echo json_encode(['status'=>'error','mensagem'=>$e->getMessage()]);
    }
    exit;
}

// Valida ID para edição
if (!$id) {
    registrar_log('ID não informado ou inválido.');
    echo json_encode(['status'=>'error','mensagem'=>'ID inválido.']);
    exit;
}

// Sanitização dos campos
$sanitize = function($v) { return trim(filter_var($v, FILTER_SANITIZE_STRING)); };
$modelo       = $sanitize($data['modelo'] ?? '');
$marca        = $sanitize($data['marca']  ?? '');
$ano          = filter_var($data['ano']   ?? 0, FILTER_VALIDATE_INT);
$valorCompra  = filter_var($data['valor_compra'] ?? 0, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
$valorVenda   = filter_var($data['valor_venda']  ?? 0, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
$km           = filter_var($data['km']    ?? 0, FILTER_VALIDATE_INT);
$cor          = $sanitize($data['cor']    ?? '');
$combustivel  = $sanitize($data['combustivel'] ?? '');
$tipo         = $sanitize($data['tipo']   ?? '');
$status       = $sanitize($data['status'] ?? '');
$comentario   = $sanitize($data['comentario'] ?? '');
$placa        = $sanitize($data['placa']  ?? '');

// Processamento da foto
try {
    $fotoAtual = $pdo->prepare("SELECT foto FROM veiculo WHERE id = :id");
    $fotoAtual->execute([':id'=>$id]);
    $fotoAtual = $fotoAtual->fetchColumn();
} catch(PDOException $e) {
    registrar_log("Falha ao buscar foto atual: ".$e->getMessage());
    $fotoAtual = null;
}

$fotoFinal = $fotoAtual;

// Verifica se há um novo arquivo de imagem
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    registrar_log("Arquivo de foto recebido: " . print_r($_FILES['foto'], true));
    
    // Verifica se é uma imagem válida
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES['foto']['tmp_name']);
    if (strpos($mime, 'image/') === 0) {
        if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0777, true);
        
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $novoNome = uniqid('veiculo_') . '.' . $ext;
        $destino = UPLOAD_DIR . '/' . $novoNome;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $destino)) {
            $fotoFinal = 'https://mygestorexample.codesky.com.br/back/uploads/' . $novoNome;
            registrar_log("Foto enviada com sucesso: $fotoFinal");
        } else {
            registrar_log("Falha ao mover nova foto para $destino");
        }
    } else {
        registrar_log("Arquivo não é uma imagem válida: " . $_FILES['foto']['name']);
    }
}

// Atualização do registro
try {
    $sql = "UPDATE veiculo SET
        modelo        = :modelo,
        marca         = :marca,
        ano           = :ano,
        valor_compra  = :valor_compra,
        valor_venda   = :valor_venda,
        km            = :km,
        cor           = :cor,
        combustivel   = :combustivel,
        tipo          = :tipo,
        status        = :status,
        placa         = :placa,
        comentario    = :comentario,
        foto          = :foto,
        atualizado_em = NOW()
      WHERE id = :id";

    $params = [
        ':modelo'       => $modelo,
        ':marca'        => $marca,
        ':ano'          => $ano,
        ':valor_compra' => $valorCompra,
        ':valor_venda'  => $valorVenda,
        ':km'           => $km,
        ':cor'          => $cor,
        ':combustivel'  => $combustivel,
        ':tipo'         => $tipo,
        ':status'       => $status,
        ':placa'        => $placa,
        ':comentario'   => $comentario,
        ':foto'         => $fotoFinal,
        ':id'           => $id
    ];
    
    registrar_log("Executando SQL: $sql");
    registrar_log("Parâmetros: " . print_r($params, true));

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    if ($stmt->rowCount() > 0) {
        registrar_log("Veículo $id atualizado.");
        echo json_encode(['status'=>'success','mensagem'=>'Veículo atualizado com sucesso.']);
    } else {
        registrar_log("Nenhuma alteração para o veículo $id.");
        echo json_encode(['status'=>'success','mensagem'=>'Nenhuma alteração realizada.']);
    }

} catch(PDOException $e) {
    registrar_log("Erro SQL: ".$e->getMessage());
    echo json_encode(['status'=>'error','mensagem'=>'Erro ao salvar.','sql_error'=>$e->getMessage()]);
}
