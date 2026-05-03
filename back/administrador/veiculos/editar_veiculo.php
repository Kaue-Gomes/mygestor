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
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        throw new Exception('ID do veículo não fornecido');
    }
    
    $id = intval($_POST['id']);
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verificar se o veículo existe
    $stmt = $pdo->prepare("SELECT id FROM veiculo WHERE id = :id");
    $stmt->execute([':id' => $id]);
    if (!$stmt->fetch()) {
        throw new Exception('Veículo não encontrado');
    }
    
    // Preparar dados para atualização
    $dados = [
        ':id' => $id,
        ':marca' => $_POST['marca'] ?? '',
        ':modelo' => $_POST['modelo'] ?? '',
        ':ano' => $_POST['ano'] ?? '',
        ':cor' => $_POST['cor'] ?? '',
        ':combustivel' => $_POST['combustivel'] ?? '',
        ':km' => $_POST['km'] ?? '',
        ':placa' => $_POST['placa'] ?? '',
        ':valor_compra' => $_POST['valor_compra'] ?? 0,
        ':valor_venda' => $_POST['valor_venda'] ?? 0,
        ':tipo' => $_POST['tipo'] ?? '',
        ':status' => $_POST['status'] ?? ''
    ];
    
    // Processar nova foto se fornecida
    if (isset($_FILES['nova_foto']) && $_FILES['nova_foto']['error'] === UPLOAD_ERR_OK) {
        $foto = $_FILES['nova_foto'];
        $extensao = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
        
        // Validar extensão
        $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($extensao, $extensoesPermitidas)) {
            throw new Exception('Formato de imagem não permitido. Use: ' . implode(', ', $extensoesPermitidas));
        }
        
        // Validar tamanho (máximo 5MB)
        if ($foto['size'] > 5 * 1024 * 1024) {
            throw new Exception('Imagem muito grande. Máximo 5MB permitido.');
        }
        
        // Gerar nome único para o arquivo
        $nomeArquivo = uniqid() . '_' . time() . '.' . $extensao;
        $caminhoDestino = '../uploads/' . $nomeArquivo;
        
        // Criar diretório se não existir
        if (!is_dir('../uploads/')) {
            mkdir('../uploads/', 0777, true);
        }
        
        // Mover arquivo
        if (move_uploaded_file($foto['tmp_name'], $caminhoDestino)) {
            $dados[':foto'] = 'https://mygestorexample.codesky.com.br/back/uploads/' . $nomeArquivo;
        } else {
            throw new Exception('Erro ao fazer upload da imagem');
        }
    }
    
    // Construir query de atualização
    $campos = [
        'marca = :marca',
        'modelo = :modelo',
        'ano = :ano',
        'cor = :cor',
        'combustivel = :combustivel',
        'km = :km',
        'placa = :placa',
        'valor_compra = :valor_compra',
        'valor_venda = :valor_venda',
        'tipo = :tipo',
        'status = :status'
    ];
    
    // Adicionar foto se foi fornecida
    if (isset($dados[':foto'])) {
        $campos[] = 'foto = :foto';
    }
    
    $query = "UPDATE veiculo SET " . implode(', ', $campos) . " WHERE id = :id";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($dados);
    
    echo json_encode([
        'success' => true,
        'message' => 'Veículo atualizado com sucesso'
    ]);
    
} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao atualizar veículo: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
