<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Configurações de erro
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// Incluir conexão com banco
require_once '../../conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    error_log("Dados recebidos: " . $input);
    
    $data = json_decode($input, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("Erro ao decodificar JSON: " . json_last_error_msg());
        echo json_encode([
            'success' => false,
            'message' => 'Erro ao processar dados JSON'
        ]);
        exit;
    }
    
    $id = $data['id'] ?? null;
    $marca = $data['marca'] ?? '';
    $modelo = $data['modelo'] ?? '';
    $ano = $data['ano'] ?? '';
    $km = $data['km'] ?? '';
    $valor_compra = $data['valor_compra'] ?? '';
    $valor_venda = $data['valor_venda'] ?? '';
    $status = $data['status'] ?? 'NAO VENDIDO';
    $tipo = $data['tipo'] ?? 'carro';
    $placa = $data['placa'] ?? '';
    $foto = $data['foto'] ?? '';
    $cor = $data['cor'] ?? '';
    $combustivel = $data['combustivel'] ?? '';
    $categoria = $data['categoria'] ?? '';
    $comentario = $data['comentario'] ?? '';

    if (empty($marca) || empty($modelo) || empty($ano)) {
        echo json_encode([
            'success' => false,
            'message' => 'Campos obrigatórios não preenchidos'
        ]);
        exit;
    }

    try {
        if ($id) {
            // UPDATE - Edição de veículo existente
            error_log("Executando UPDATE para veículo ID: $id");
            $sql = "UPDATE veiculo SET 
                    marca = ?, modelo = ?, ano = ?, km = ?, valor_compra = ?, 
                    valor_venda = ?, status = ?, tipo = ?, placa = ?, foto = ?,
                    cor = ?, combustivel = ?, categoria = ?, comentario = ?
                    WHERE id = ?";
            
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                $marca, $modelo, $ano, $km, $valor_compra, $valor_venda, 
                $status, $tipo, $placa, $foto, $cor, $combustivel, $categoria, $comentario, $id
            ]);
            
            error_log("UPDATE executado. Linhas afetadas: " . $stmt->rowCount());

            echo json_encode([
                'success' => true,
                'message' => 'Veículo atualizado com sucesso',
                'id' => $id
            ]);
        } else {
            // INSERT - Adição de novo veículo
            $sql = "INSERT INTO veiculo (marca, modelo, ano, km, valor_compra, valor_venda, status, tipo, placa, foto, cor, combustivel, categoria, comentario, data_cadastro) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $marca, $modelo, $ano, $km, $valor_compra, $valor_venda, 
                $status, $tipo, $placa, $foto, $cor, $combustivel, $categoria, $comentario
            ]);

            $veiculo_id = $pdo->lastInsertId();

            echo json_encode([
                'success' => true,
                'message' => 'Veículo salvo com sucesso',
                'id' => $veiculo_id
            ]);
        }

    } catch (PDOException $e) {
        error_log("Erro ao salvar veículo: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Erro de banco de dados',
            'error' => $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Método não permitido'
    ]);
}
?>
