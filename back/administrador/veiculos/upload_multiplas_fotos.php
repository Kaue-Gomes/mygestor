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
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método não permitido');
    }

    // Verificar se recebeu o ID do veículo
    if (!isset($_POST['id_veiculo']) || empty($_POST['id_veiculo'])) {
        throw new Exception('ID do veículo é obrigatório');
    }

    $id_veiculo = intval($_POST['id_veiculo']);
    $fotos_principais = isset($_POST['fotos_principais']) ? json_decode($_POST['fotos_principais'], true) : [];
    $ordem_fotos = isset($_POST['ordem_fotos']) ? json_decode($_POST['ordem_fotos'], true) : [];

    // Verificar se o veículo existe
    $stmt = $pdo->prepare("SELECT id FROM veiculo WHERE id = ?");
    $stmt->execute([$id_veiculo]);
    if (!$stmt->fetch()) {
        throw new Exception('Veículo não encontrado');
    }

    // Processar upload de arquivos
    $fotos_uploadadas = [];
    $upload_dir = '../../uploads/veiculos/';
    
    // Criar diretório se não existir
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Processar cada arquivo enviado
    if (isset($_FILES['fotos']) && is_array($_FILES['fotos']['name'])) {
        $total_fotos = count($_FILES['fotos']['name']);
        
        for ($i = 0; $i < $total_fotos; $i++) {
            if ($_FILES['fotos']['error'][$i] === UPLOAD_ERR_OK) {
                $file = $_FILES['fotos'];
                $file_name = $file['name'][$i];
                $file_tmp = $file['tmp_name'][$i];
                $file_size = $file['size'][$i];
                $file_type = $file['type'][$i];

                // Validar tipo de arquivo
                $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                if (!in_array($file_type, $allowed_types)) {
                    throw new Exception("Tipo de arquivo não permitido: $file_name");
                }

                // Validar tamanho (máximo 10MB)
                if ($file_size > 10 * 1024 * 1024) {
                    throw new Exception("Arquivo muito grande: $file_name (máximo 10MB)");
                }

                // Gerar nome único para o arquivo
                $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                $unique_name = uniqid() . '_' . time() . '.' . $extension;
                $upload_path = $upload_dir . $unique_name;

                // Mover arquivo
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $fotos_uploadadas[] = [
                        'nome_original' => $file_name,
                        'nome_arquivo' => $unique_name,
                        'url' => 'https://mygestorexample.codesky.com.br/back/uploads/veiculos/' . $unique_name,
                        'tamanho' => $file_size,
                        'tipo' => $file_type
                    ];
                } else {
                    throw new Exception("Erro ao fazer upload do arquivo: $file_name");
                }
            }
        }
    }

    // Processar URLs de fotos existentes (se enviadas)
    $fotos_urls = [];
    if (isset($_POST['fotos_urls']) && !empty($_POST['fotos_urls'])) {
        $urls = json_decode($_POST['fotos_urls'], true);
        if (is_array($urls)) {
            foreach ($urls as $url) {
                if (filter_var($url, FILTER_VALIDATE_URL)) {
                    $fotos_urls[] = $url;
                }
            }
        }
    }

    // Iniciar transação
    $pdo->beginTransaction();

    // Remover fotos existentes se solicitado
    if (isset($_POST['remover_existentes']) && $_POST['remover_existentes'] == '1') {
        $stmt = $pdo->prepare("DELETE FROM veiculo_fotos WHERE id_veiculo = ?");
        $stmt->execute([$id_veiculo]);
    }

    // Inserir novas fotos
    $ordem = 1;
    $tem_principal = false;

    // Inserir fotos uploadadas
    foreach ($fotos_uploadadas as $foto) {
        $principal = 0;
        if (in_array($foto['nome_original'], $fotos_principais) && !$tem_principal) {
            $principal = 1;
            $tem_principal = true;
        }

        $stmt = $pdo->prepare("INSERT INTO veiculo_fotos (id_veiculo, foto_url, ordem, principal) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id_veiculo, $foto['url'], $ordem, $principal]);
        $ordem++;
    }

    // Inserir fotos por URL
    foreach ($fotos_urls as $url) {
        $principal = 0;
        if (in_array($url, $fotos_principais) && !$tem_principal) {
            $principal = 1;
            $tem_principal = true;
        }

        $stmt = $pdo->prepare("INSERT INTO veiculo_fotos (id_veiculo, foto_url, ordem, principal) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id_veiculo, $url, $ordem, $principal]);
        $ordem++;
    }

    // Se nenhuma foto foi marcada como principal, marcar a primeira
    if (!$tem_principal && ($fotos_uploadadas || $fotos_urls)) {
        $stmt = $pdo->prepare("UPDATE veiculo_fotos SET principal = 1 WHERE id_veiculo = ? ORDER BY ordem LIMIT 1");
        $stmt->execute([$id_veiculo]);
    }

    // Aplicar ordem personalizada se fornecida
    if (!empty($ordem_fotos)) {
        foreach ($ordem_fotos as $foto_id => $nova_ordem) {
            $stmt = $pdo->prepare("UPDATE veiculo_fotos SET ordem = ? WHERE id = ? AND id_veiculo = ?");
            $stmt->execute([$nova_ordem, $foto_id, $id_veiculo]);
        }
    }

    $pdo->commit();

    // Buscar todas as fotos do veículo
    $stmt = $pdo->prepare("SELECT * FROM veiculo_fotos WHERE id_veiculo = ? ORDER BY ordem");
    $stmt->execute([$id_veiculo]);
    $fotos_veiculo = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'message' => 'Fotos atualizadas com sucesso',
        'fotos_uploadadas' => count($fotos_uploadadas),
        'fotos_urls' => count($fotos_urls),
        'fotos_veiculo' => $fotos_veiculo
    ]);

} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao salvar fotos: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
