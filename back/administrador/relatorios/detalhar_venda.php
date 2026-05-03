<?php
require_once '../../conexao.php';
header('Content-Type: application/json');

// Função para registrar log
function registrarLog($mensagem) {
    $logPath = __DIR__ . '/../logs/modaldetalhes.log';
    $dataHora = date('[Y-m-d H:i:s]');
    file_put_contents($logPath, "$dataHora $mensagem\n", FILE_APPEND);
}

// Obtém o ID da venda via POST
$entrada = json_decode(file_get_contents('php://input'), true);
$idVenda = $entrada['id'] ?? null;

if (!$idVenda) {
    $erro = 'ID da venda não informado';
    registrarLog($erro);
    echo json_encode(['erro' => $erro]);
    exit;
}

try {
    $query = "
        SELECT 
            v.id,
            v.data_venda,
            v.valor AS valor_venda,
            v.status AS status_venda,
            v.comentario,
            c.nome AS cliente_nome,
            c.id_endereco,
            c.rg,
            c.cpf,
            c.email,
            c.numero,
            c.data_cadastro,
            ve.marca,
            ve.tipo,
            ve.foto,
            ve.valor_compra,
            ve.valor_venda,
            ve.ano,
            ve.cor,
            ve.combustivel,
            ve.placa,
            ve.modelo
        FROM vendas v
        INNER JOIN clientes c ON c.id = v.id_cliente
        INNER JOIN veiculo ve ON ve.id = v.id_veiculo
        WHERE v.id = :idVenda
    ";

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':idVenda', $idVenda, PDO::PARAM_INT);
    $stmt->execute();

    $dados = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$dados) {
        $erro = "Venda não encontrada (ID: $idVenda)";
        registrarLog($erro);
        echo json_encode(['erro' => 'Venda não encontrada']);
        exit;
    }

    // Adiciona ../../ ao caminho da foto se existir
    if (!empty($dados['foto'])) {
        // Usar diretamente o valor do banco de dados sem manipulação de caminho
    }

    echo json_encode(['sucesso' => true, 'dados' => $dados]);

} catch (Exception $e) {
    $erro = 'Erro ao buscar detalhes: ' . $e->getMessage();
    registrarLog($erro);
    echo json_encode(['erro' => $erro]);
}
