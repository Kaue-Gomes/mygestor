<?php
require_once '../conexao.php';
header('Content-Type: application/json');

// Verifica se o método é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
    exit;
}

// Valida campos obrigatórios (permite valores como '0' ou '0.00')
$camposObrigatorios = ['modelo', 'tipo', 'marca', 'categoria', 'combustivel', 'km', 'valor_compra', 'ano', 'cor', 'status'];

foreach ($camposObrigatorios as $campo) {
    if (!isset($_POST[$campo]) || trim($_POST[$campo]) === '') {
        echo json_encode(['success' => false, 'message' => "O campo '$campo' é obrigatório."]);
        exit;
    }
}

// Limpa e prepara os dados
$modelo      = trim($_POST['modelo']);
$tipo        = trim($_POST['tipo']);
$marca       = trim($_POST['marca']);
$status      = trim($_POST['status']);
$categoria   = trim($_POST['categoria']);
$combustivel = trim($_POST['combustivel']);
$comentario  = trim($_POST['comentario'] ?? '');
$ano         = intval($_POST['ano']);
$cor         = trim($_POST['cor']);
$placa       = trim($_POST['placa'] ?? '');

// Corrige valores monetários com máscara brasileira
$valorCompra = floatval(str_replace(['.', ','], ['', '.'], $_POST['valor_compra']));
$valorVenda  = isset($_POST['valor_venda']) 
    ? floatval(str_replace(['.', ','], ['', '.'], $_POST['valor_venda'])) 
    : 0;

// Corrige KM (ex: "50.000" -> 50000)
$km = intval(str_replace(['.', ','], '', $_POST['km']));

// Upload da imagem (opcional)
$fotoPath = null;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/../uploads/';
    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $newFileName = uniqid('veiculo_', true) . '.' . strtolower($ext);
    $destPath = $uploadDir . $newFileName;

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $destPath)) {
        $fotoPath = 'https://mygestorexample.codesky.com.br/back/uploads/' . $newFileName;
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao salvar a imagem.']);
        exit;
    }
}

try {
    // Obtém a data atual no formato Y-m-d H:i:s
    $dataCadastro = date('Y-m-d H:i:s');
    
    // Inserção com a data de cadastro
    $sql = "INSERT INTO veiculo (
        modelo, tipo, marca, categoria, combustivel, foto, km, valor_compra, 
        comentario, ano, cor, placa, status, valor_venda, data_cadastro
    ) VALUES (
        :modelo, :tipo, :marca, :categoria, :combustivel, :foto, :km, :valor_compra, 
        :comentario, :ano, :cor, :placa, :status, :valor_venda, :data_cadastro
    )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':modelo'        => $modelo,
        ':tipo'          => $tipo,
        ':marca'         => $marca,
        ':categoria'     => $categoria,
        ':combustivel'   => $combustivel,
        ':foto'          => $fotoPath,
        ':km'            => $km,
        ':valor_compra' => $valorCompra,
        ':comentario'    => $comentario,
        ':ano'           => $ano,
        ':cor'           => $cor,
        ':placa'         => $placa,
        ':status'        => $status,
        ':valor_venda'   => $valorVenda,
        ':data_cadastro' => $dataCadastro
    ]);

    // Busca o veículo recém-inserido
    $id = $pdo->lastInsertId();
    $busca = $pdo->prepare("SELECT * FROM veiculo WHERE id = ?");
    $busca->execute([$id]);
    $veiculo = $busca->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'message' => 'Veículo salvo com sucesso.',
        'veiculo' => $veiculo
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao salvar no banco: ' . $e->getMessage()
    ]);
}
