<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Incluir conexão com banco de dados
require_once '../../conexao.php';

// Validar entrada
$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID do colaborador inválido']);
    exit;
}

try {
    $sql = "SELECT * FROM usuario WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $colaborador = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$colaborador) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Colaborador não encontrado']);
        exit;
    }

    // Calcular tempo de casa
    $tempoCasa = '';
    if ($colaborador['tempo_empresa']) {
        $dataAdmissao = new DateTime($colaborador['tempo_empresa']);
        $hoje = new DateTime();
        $intervalo = $dataAdmissao->diff($hoje);
        
        if ($intervalo->y > 0) {
            $tempoCasa = $intervalo->y . ' ano' . ($intervalo->y > 1 ? 's' : '');
        } elseif ($intervalo->m > 0) {
            $tempoCasa = $intervalo->m . ' mes' . ($intervalo->m > 1 ? 'es' : '');
        } else {
            $tempoCasa = $intervalo->d . ' dia' . ($intervalo->d > 1 ? 's' : '');
        }
    }

    // Buscar estatísticas de vendas
    $sqlVendas = "SELECT COUNT(*) as total_vendas, SUM(valor) as total_receita 
                   FROM vendas WHERE id_vendedor = :id";
    $stmtVendas = $pdo->prepare($sqlVendas);
    $stmtVendas->execute(['id' => $id]);
    $vendas = $stmtVendas->fetch(PDO::FETCH_ASSOC);

    $response = [
        'success' => true,
        'colaborador' => [
            'id' => $colaborador['id'],
            'nome' => $colaborador['nome'],
            'email' => $colaborador['email'],
            'telefone' => $colaborador['telefone'],
            'departamento' => $colaborador['departamento'],
            'data_nascimento' => $colaborador['data_nascimento'],
            'tempo_empresa' => $colaborador['tempo_empresa'],
            'rg' => $colaborador['rg'],
            'cpf' => $colaborador['cpf'],
            'status' => $colaborador['status'],
            'foto' => $colaborador['foto'],
            'tempo_casa' => $tempoCasa,
            'total_vendas' => $vendas['total_vendas'] ?? 0,
            'total_receita' => $vendas['total_receita'] ?? 0
        ]
    ];

    echo json_encode($response);

} catch (PDOException $e) {
    error_log("Erro na consulta de detalhes do colaborador: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro interno do servidor']);
} catch (Exception $e) {
    error_log("Erro geral nos detalhes do colaborador: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro interno do servidor']);
}
?>
