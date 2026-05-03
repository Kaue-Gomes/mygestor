<?php
require_once '../../conexao.php';
header('Content-Type: application/json');

function logHistorico($msg) {
    $path = __DIR__ . '/../../log';
    if (!file_exists($path)) mkdir($path, 0777, true);
    file_put_contents($path . '/get_historico.log', "[" . date('Y-m-d H:i:s') . "] $msg" . PHP_EOL, FILE_APPEND);
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;


if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

try {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta o departamento do funcionário
    $stmt = $pdo->prepare("SELECT departamento, nome, foto, data_nascimento, tempo_empresa, status FROM usuario WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        echo json_encode(['success' => false, 'message' => 'Funcionário não encontrado']);
        exit;
    }

    $historico = [];

    if (strtolower($usuario['departamento']) === 'vendas') {
        // Carrega vendas feitas por esse funcionário
        $query = "
         SELECT 
    v.data_venda,
    v.valor,
    v.comentario,
    v.status AS status_venda,
    ve.modelo AS veiculo_modelo,
    ve.marca AS veiculo_marca,
    ve.placa AS veiculo_placa,
    ve.foto AS veiculo_foto,
    ve.cor AS veiculo_cor,
    ve.km AS veiculo_km,
    ve.combustivel AS combustivel,
    c.nome AS cliente_nome,
    c.email AS cliente_email,
    c.cpf AS cliente_cpf,
    c.rg AS cliente_rg, 
    c.numero AS cliente_numero,
    e.rua AS cliente_rua,
    e.bairro AS cliente_bairro,
    e.numero AS cliente_numero_endereco,
    e.cidade AS cliente_cidade,
    e.referencia AS cliente_referencia,
    e.uf AS cliente_uf,
    p.dinheiro, 
    p.pix,
    f.banco, 
    f.valor_total AS financiamento_valor, 
    f.quantidade_vezes AS financiamento_vezes,
    ca.valor_total AS cartao_valor, 
    ca.valor_parcelas, 
    ca.quantidade_vezes AS cartao_vezes
FROM vendas v
LEFT JOIN veiculo ve ON v.id_veiculo = ve.id
LEFT JOIN clientes c ON v.id_cliente = c.id
LEFT JOIN endereco e ON c.id_endereco = e.id
LEFT JOIN pagamentos p ON v.id_pagamento = p.id
LEFT JOIN financiamento f ON p.id_financiamento = f.id
LEFT JOIN cartao ca ON p.id_cartao = ca.id
WHERE v.id_vendedor = :id
ORDER BY v.data_venda DESC
        ";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['id' => $id]);
        $vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($vendas as $venda) {
         $forma_pagamento = $venda['dinheiro'] ? "Dinheiro" :
    ($venda['pix'] ? "PIX" :
    ($venda['financiamento_valor'] ? "Financiamento - Banco: {$venda['banco']}, R$ {$venda['financiamento_valor']}, {$venda['financiamento_vezes']}x" :
    ($venda['cartao_valor'] ? "Cartão - R$ {$venda['cartao_valor']}, {$venda['cartao_vezes']}x" :
    "Não especificado")));

$historico[] = [
    'titulo' => "Venda de {$venda['veiculo_modelo']} ({$venda['veiculo_placa']})",
    'descricao' => "
        Cliente: {$venda['cliente_nome']}<br>
        Valor: R$ {$venda['valor']}<br>
        Status: {$venda['status_venda']}<br>
        Forma de Pagamento: {$forma_pagamento}<br>
        Comentário: {$venda['comentario']}
    ",
    'data' => date('d/m/Y H:i', strtotime($venda['data_venda'])),
    'icon' => 'fa-money-bill-wave',
    
    // Detalhes para o modal
    'cliente' => $venda['cliente_nome'],
    'veiculo_modelo' => $venda['veiculo_modelo'],
    'veiculo_marca' => $venda['veiculo_marca'],
    'veiculo_placa' => $venda['veiculo_placa'],
    'veiculo_foto' => $venda['veiculo_foto'],
    'veiculo_cor' => $venda['veiculo_cor'],
    'veiculo_km' => $venda['veiculo_km'],
    'combustivel' => $venda['combustivel'],
    'valor' => $venda['valor'],
    'status' => $venda['status_venda'],
    'comentario' => $venda['comentario'],
    'forma_pagamento' => $forma_pagamento,
    'data_venda' => date('d/m/Y H:i', strtotime($venda['data_venda'])),
    
    // Informações do cliente
    'cliente_email' => $venda['cliente_email'],
    'cliente_cpf' => $venda['cliente_cpf'],
    'cliente_rg' => $venda['cliente_rg'],
    'cliente_numero' => $venda['cliente_numero'],
    
    // Endereço do cliente
    'cliente_rua' => $venda['cliente_rua'],
    'cliente_bairro' => $venda['cliente_bairro'],
    'cliente_numero_endereco' => $venda['cliente_numero_endereco'],
    'cliente_cidade' => $venda['cliente_cidade'],
    'cliente_referencia' => $venda['cliente_referencia'],
    'cliente_uf' => $venda['cliente_uf'],
    
    // Campos de pagamento
    'pagamento_dinheiro' => $venda['dinheiro'],
    'pagamento_pix' => $venda['pix'],
    'financiamento_banco' => $venda['banco'],
    'financiamento_valor' => $venda['financiamento_valor'],
    'financiamento_vezes' => $venda['financiamento_vezes'],
    'cartao_valor' => $venda['cartao_valor'],
    'cartao_parcelas' => $venda['valor_parcelas'], 
    'cartao_vezes' => $venda['cartao_vezes']
];



        }
    } else {
        // Caso não seja do departamento de vendas, retorna apenas dados pessoais
        $historico[] = [
            'titulo' => "Dados do Funcionário",
            'descricao' => "
                Cargo: {$usuario['cargo']}<br>
                Status: {$usuario['status']}<br>
                Tempo de empresa: {$usuario['tempo_empresa']}<br>
                Data de nascimento: " . ($usuario['data_nascimento'] ? date('d/m/Y', strtotime($usuario['data_nascimento'])) : 'Não informada'),
            'data' => date('d/m/Y'),
            'icon' => 'fa-id-badge'
        ];
    }

    echo json_encode([
        'success' => true,
        'data' => $historico
    ]);

    logHistorico("Histórico carregado para funcionário ID $id");

} catch (Exception $e) {
    logHistorico("Erro: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao buscar histórico',
        'error' => $e->getMessage()
    ]);
}
