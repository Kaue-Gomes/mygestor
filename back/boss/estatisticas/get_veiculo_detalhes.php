<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../../conexao.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $id = $_GET['id'] ?? null;

    if (!$id) {
        echo json_encode([
            'success' => false,
            'message' => 'ID do veículo não fornecido'
        ]);
        exit;
    }

    $sql = "SELECT * FROM veiculo WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $veiculo = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$veiculo) {
        echo json_encode([
            'success' => false,
            'message' => 'Veículo não encontrado'
        ]);
        exit;
    }

    // Buscar informações de venda se o veículo foi vendido
    $vendaInfo = null;
    if ($veiculo['status'] === 'VENDIDO') {
        $sqlVenda = "SELECT v.*, c.nome as cliente_nome, u.nome as vendedor_nome 
                     FROM vendas v 
                     LEFT JOIN clientes c ON v.id_cliente = c.id 
                     LEFT JOIN usuario u ON v.id_vendedor = u.id 
                     WHERE v.id_veiculo = :id_veiculo";
        $stmtVenda = $pdo->prepare($sqlVenda);
        $stmtVenda->execute(['id_veiculo' => $id]);
        $vendaInfo = $stmtVenda->fetch(PDO::FETCH_ASSOC);
    }

    // Calcular tempo em estoque
    $tempoEstoque = '';
    if ($veiculo['data_cadastro']) {
        $dataCadastro = new DateTime($veiculo['data_cadastro']);
        $hoje = new DateTime();
        $intervalo = $dataCadastro->diff($hoje);
        
        if ($intervalo->y > 0) {
            $tempoEstoque = $intervalo->y . ' ano' . ($intervalo->y > 1 ? 's' : '');
        } elseif ($intervalo->m > 0) {
            $tempoEstoque = $intervalo->m . ' mes' . ($intervalo->m > 1 ? 'es' : '');
        } else {
            $tempoEstoque = $intervalo->d . ' dia' . ($intervalo->d > 1 ? 's' : '');
        }
    }

    $response = [
        'success' => true,
        'veiculo' => [
            'id' => $veiculo['id'],
            'marca' => $veiculo['marca'],
            'modelo' => $veiculo['modelo'],
            'tipo' => $veiculo['tipo'],
            'ano' => $veiculo['ano'],
            'cor' => $veiculo['cor'],
            'km' => $veiculo['km'],
            'combustivel' => $veiculo['combustivel'],
            'valor_compra' => $veiculo['valor_compra'],
            'valor_venda' => $veiculo['valor_venda'],
            'placa' => $veiculo['placa'],
            'categoria' => $veiculo['categoria'],
            'status' => $veiculo['status'],
            'comentario' => $veiculo['comentario'],
            'foto' => $veiculo['foto'],
            'data_cadastro' => $veiculo['data_cadastro'],
            'tempo_estoque' => $tempoEstoque,
            'venda_info' => $vendaInfo
        ]
    ];

    echo json_encode($response);

} catch (PDOException $e) {
    error_log("Erro na consulta de detalhes do veículo: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao carregar detalhes do veículo',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral nos detalhes do veículo: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor',
        'error' => $e->getMessage()
    ]);
}
?>
