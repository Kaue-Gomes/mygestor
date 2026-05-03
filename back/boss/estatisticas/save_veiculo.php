<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../../conexao.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verificar se é uma edição ou novo veículo
    $id = $_POST['id'] ?? null;
    $isEdit = !empty($id);

    // Validar dados obrigatórios
    $requiredFields = ['marca', 'modelo', 'tipo', 'ano', 'cor', 'km', 'combustivel', 'valorCompra', 'valorVenda'];
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            echo json_encode([
                'success' => false,
                'message' => "Campo obrigatório não preenchido: $field"
            ]);
            exit;
        }
    }

    // Processar upload de foto se houver
    $foto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../uploads/';
        $fileExtension = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($fileExtension, $allowedExtensions)) {
            echo json_encode([
                'success' => false,
                'message' => 'Tipo de arquivo não permitido. Use apenas JPG, PNG ou GIF.'
            ]);
            exit;
        }

        $fileName = 'veiculo_' . uniqid() . '.' . $fileExtension;
        $uploadPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadPath)) {
            $foto = 'https://mygestorexample.codesky.com.br/back/uploads/' . $fileName;
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Erro ao fazer upload da imagem'
            ]);
            exit;
        }
    }

    // Preparar dados para inserção/atualização
    $dados = [
        'marca' => $_POST['marca'],
        'modelo' => $_POST['modelo'],
        'tipo' => $_POST['tipo'],
        'ano' => $_POST['ano'],
        'cor' => $_POST['cor'],
        'km' => $_POST['km'],
        'combustivel' => $_POST['combustivel'],
        'valor_compra' => $_POST['valorCompra'],
        'valor_venda' => $_POST['valorVenda'],
        'placa' => $_POST['placa'] ?? '',
        'categoria' => $_POST['categoria'] ?? '',
        'comentario' => $_POST['comentario'] ?? '',
        'status' => 'NAO VENDIDO'
    ];

    if ($isEdit) {
        // Atualizar veículo existente
        $sql = "UPDATE veiculo SET 
                marca = :marca,
                modelo = :modelo,
                tipo = :tipo,
                ano = :ano,
                cor = :cor,
                km = :km,
                combustivel = :combustivel,
                valor_compra = :valor_compra,
                valor_venda = :valor_venda,
                placa = :placa,
                categoria = :categoria,
                comentario = :comentario,
                atualizado_em = NOW()";

        // Adicionar foto apenas se foi enviada
        if ($foto) {
            $sql .= ", foto = :foto";
            $dados['foto'] = $foto;
        }

        $sql .= " WHERE id = :id";
        $dados['id'] = $id;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($dados);

        $message = 'Veículo atualizado com sucesso';
    } else {
        // Inserir novo veículo
        $sql = "INSERT INTO veiculo (
                    marca, modelo, tipo, ano, cor, km, combustivel, 
                    valor_compra, valor_venda, placa, categoria, 
                    comentario, status, foto, data_cadastro
                ) VALUES (
                    :marca, :modelo, :tipo, :ano, :cor, :km, :combustivel,
                    :valor_compra, :valor_venda, :placa, :categoria,
                    :comentario, :status, :foto, NOW()
                )";

        $dados['foto'] = $foto;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($dados);

        $message = 'Veículo adicionado com sucesso';
    }

    echo json_encode([
        'success' => true,
        'message' => $message
    ]);

} catch (PDOException $e) {
    error_log("Erro ao salvar veículo: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao salvar veículo',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral ao salvar veículo: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor',
        'error' => $e->getMessage()
    ]);
}
?>
