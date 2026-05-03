<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Headers CORS e JSON
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Trata requisições OPTIONS (CORS preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Requisições POST apenas
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido']);
    exit;
}

require_once '../../conexao.php';

// Captura e decodifica o corpo JSON
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Verificar a ação solicitada
$acao = isset($data['acao']) ? $data['acao'] : '';

// Se for ação de estatísticas ou listagem de colaboradores, usar conexão mysqli
if (in_array($acao, ['estatisticas', 'listar_colaboradores', 'detalhes_colaborador'])) {
    // Criar conexão mysqli
    $host = 'localhost';
    $dbname = 'codesk96_mygestorexample';
    $username = 'codesk96_gomes';
    $password = 'Kauegomes12#';
    
    $conexao = new mysqli($host, $username, $password, $dbname);
    
    if ($conexao->connect_error) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro na conexão com o banco de dados: ' . $conexao->connect_error
        ]);
        exit;
    }
    

    
    switch ($acao) {
        case 'estatisticas':
            getEstatisticasColaboradores($conexao);
            break;
        case 'listar_colaboradores':
            getListaColaboradores($conexao);
            break;
        case 'detalhes_colaborador':
            getDetalhesColaborador($conexao, $data);
            break;
        default:
            echo json_encode(['status' => 'error', 'message' => 'Ação não especificada']);
            exit;
    }
    exit;
}

// Validação do parâmetro 'periodo' conforme padrão do sistema
$periodo = isset($data['periodo']) ? htmlspecialchars(strip_tags(trim($data['periodo']))) : '30dias';

// Define o filtro de período conforme padrão do sistema
$where = "";
switch ($periodo) {
    case 'hoje':
        $where = "WHERE DATE(v.data_venda) = CURDATE()";
        break;
    case '7dias':
        $where = "WHERE v.data_venda >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
        break;
    case '15dias':
        $where = "WHERE v.data_venda >= DATE_SUB(CURDATE(), INTERVAL 15 DAY)";
        break;
    case '30dias':
        $where = "WHERE v.data_venda >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
        break;
    case 'ano':
        $where = "WHERE YEAR(v.data_venda) = YEAR(CURDATE())";
        break;
    default:
        echo json_encode(['status' => 'error', 'message' => 'Período inválido']);
        exit;
}

try {
    // Verifica conexão PDO
    if (!isset($pdo) || !$pdo instanceof PDO) {
        throw new Exception("Conexão PDO não está definida corretamente.");
    }

    // 1. Buscar a meta única (a mais recente)
    $queryMeta = "SELECT meta_vendas FROM metas ORDER BY criado_em DESC LIMIT 1";
    $stmtMeta = $pdo->prepare($queryMeta);
    $stmtMeta->execute();
    $metaUnica = $stmtMeta->fetch(PDO::FETCH_ASSOC);
    $metaGlobal = $metaUnica ? (int)$metaUnica['meta_vendas'] : 0;

    // 2. Buscar vendas por vendedor no período
    $queryVendas = "
        SELECT 
            u.id,
            u.nome,
            COUNT(v.id) as total_vendas
        FROM usuario u
        LEFT JOIN vendas v ON v.id_vendedor = u.id
        $where
        GROUP BY u.id, u.nome
        ORDER BY total_vendas DESC
    ";
    
    $stmtVendas = $pdo->prepare($queryVendas);
    $stmtVendas->execute();
    $vendedoresData = $stmtVendas->fetchAll(PDO::FETCH_ASSOC);

    // 3. Preparar dados de performance
    $performanceData = array_map(function ($item) use ($metaGlobal) {
        return [
            'id' => $item['id'],
            'nome' => $item['nome'],
            'vendas' => (int)$item['total_vendas'],
            'meta' => $metaGlobal
        ];
    }, $vendedoresData);

    // 4. Buscar top 10 vendedores
    $queryTopSellers = "
        SELECT 
            u.id,
            u.nome,
            COUNT(v.id) as total_vendas
        FROM vendas v
        JOIN usuario u ON v.id_vendedor = u.id
        $where
        GROUP BY u.id, u.nome
        ORDER BY total_vendas DESC
        LIMIT 10
    ";
    
    $stmtTop = $pdo->prepare($queryTopSellers);
    $stmtTop->execute();
    $topSellersData = $stmtTop->fetchAll(PDO::FETCH_ASSOC);

    // Resposta formatada
    $response = [
        'performance' => $performanceData,
        'top_sellers' => array_map(function ($item) {
            return [
                'nome' => $item['nome'],
                'vendas' => (int)$item['total_vendas']
            ];
        }, $topSellersData),
        'meta_global' => $metaGlobal,
        'periodo' => $periodo
    ];

    echo json_encode($response);

} catch (PDOException $e) {
    file_put_contents('log_erro.txt', date('Y-m-d H:i:s') . " SQL Error: " . $e->getMessage() . "\n", FILE_APPEND);
    
    http_response_code(500);
    echo json_encode([
        'error' => 'Database error',
        'message' => 'Erro ao buscar dados',
        'details' => $e->getMessage(),
        'sql_error_info' => $e->errorInfo ?? null
    ]);
} catch (Exception $e) {
    file_put_contents('log_erro.txt', date('Y-m-d H:i:s') . " Error: " . $e->getMessage() . "\n", FILE_APPEND);
    
    http_response_code(500);
    echo json_encode([
        'error' => 'Server error',
        'message' => 'Erro no servidor',
        'details' => $e->getMessage()
    ]);
}

// Funções para gestão de colaboradores
function getEstatisticasColaboradores($conexao) {
    try {
        // Total de colaboradores (usuarios + administradores)
        $stmt = $conexao->prepare("SELECT COUNT(*) as total FROM usuario");
        $stmt->execute();
        $totalUsuarios = $stmt->get_result()->fetch_assoc()['total'];
        
        $stmt = $conexao->prepare("SELECT COUNT(*) as total FROM administrador");
        $stmt->execute();
        $totalAdmins = $stmt->get_result()->fetch_assoc()['total'];
        
        $total = $totalUsuarios + $totalAdmins;
        
        // Colaboradores ativos
        $stmt = $conexao->prepare("SELECT COUNT(*) as ativos FROM usuario WHERE status = 'Ativo'");
        $stmt->execute();
        $ativosUsuarios = $stmt->get_result()->fetch_assoc()['ativos'];
        
        // Administradores (considerados ativos por padrão)
        $stmt = $conexao->prepare("SELECT COUNT(*) as ativos FROM administrador");
        $stmt->execute();
        $ativosAdmins = $stmt->get_result()->fetch_assoc()['ativos'];
        
        $ativos = $ativosUsuarios + $ativosAdmins;
        
        // Administradores (da tabela administrador)
        $administradores = $totalAdmins;
        
        // Usuários (da tabela usuario)
        $usuarios = $totalUsuarios;
        
        echo json_encode([
            'status' => 'success',
            'dados' => [
                'total' => (int)$total,
                'ativos' => (int)$ativos,
                'administradores' => (int)$administradores,
                'usuarios' => (int)$usuarios
            ]
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro ao carregar estatísticas: ' . $e->getMessage()
        ]);
    }
}

function getListaColaboradores($conexao) {
    try {
        $colaboradores = [];
        
        // Buscar usuários (vendedores)
        $stmt = $conexao->prepare("
            SELECT 
                id, 
                nome, 
                email, 
                telefone, 
                departamento, 
                'usuario' as tipo, 
                status, 
                tempo_empresa as data_admissao, 
                foto, 
                data_nascimento,
                rg,
                cpf
            FROM usuario 
            ORDER BY nome ASC
        ");
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $colaboradores[] = [
                'id' => $row['id'],
                'nome' => $row['nome'],
                'email' => $row['email'],
                'telefone' => $row['telefone'],
                'departamento' => $row['departamento'],
                'tipo' => $row['tipo'],
                'status' => $row['status'],
                'data_admissao' => $row['data_admissao'],
                'foto' => $row['foto'] ? $row['foto'] : null,
                'data_criacao' => $row['data_nascimento'],
                'rg' => $row['rg'],
                'cpf' => $row['cpf']
            ];
        }
        
        // Buscar administradores
        $stmt = $conexao->prepare("
            SELECT 
                id, 
                nome, 
                email, 
                CAST(telefone AS CHAR) as telefone, 
                'Administrativo' as departamento, 
                'administrador' as tipo, 
                'Ativo' as status, 
                tempo_empresa as data_admissao, 
                foto, 
                tempo_empresa as data_criacao,
                rg,
                cpf
            FROM administrador 
            ORDER BY nome ASC
        ");
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $colaboradores[] = [
                'id' => 'admin_' . $row['id'], // Prefixo para diferenciar
                'nome' => $row['nome'],
                'email' => $row['email'],
                'telefone' => $row['telefone'],
                'departamento' => $row['departamento'],
                'tipo' => $row['tipo'],
                'status' => $row['status'],
                'data_admissao' => $row['data_admissao'],
                'foto' => $row['foto'] ? $row['foto'] : null,
                'data_criacao' => $row['data_criacao'],
                'rg' => $row['rg'],
                'cpf' => $row['cpf']
            ];
        }
        
        echo json_encode([
            'status' => 'success',
            'colaboradores' => $colaboradores
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro ao carregar colaboradores: ' . $e->getMessage()
        ]);
    }
}

function getDetalhesColaborador($conexao, $data) {
    try {
        if (empty($data['id'])) {
            throw new Exception('ID do colaborador não fornecido');
        }
        
        $id = $data['id'];
        
        // Verificar se é um administrador (tem prefixo admin_)
        if (strpos($id, 'admin_') === 0) {
            $adminId = (int)str_replace('admin_', '', $id);
            
            $stmt = $conexao->prepare("
                SELECT 
                    id, 
                    nome, 
                    email, 
                    CAST(telefone AS CHAR) as telefone, 
                    'Administrativo' as departamento, 
                    'administrador' as tipo, 
                    'Ativo' as status, 
                    tempo_empresa as data_admissao, 
                    foto, 
                    tempo_empresa as data_criacao,
                    rg,
                    cpf
                FROM administrador 
                WHERE id = ?
            ");
            
            $stmt->bind_param("i", $adminId);
        } else {
            // É um usuário (vendedor)
            $userId = (int)$id;
            
            $stmt = $conexao->prepare("
                SELECT 
                    id, 
                    nome, 
                    email, 
                    telefone, 
                    departamento, 
                    'usuario' as tipo, 
                    status, 
                    tempo_empresa as data_admissao, 
                    foto, 
                    data_nascimento as data_criacao,
                    rg,
                    cpf
                FROM usuario 
                WHERE id = ?
            ");
            
            $stmt->bind_param("i", $userId);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            throw new Exception('Colaborador não encontrado');
        }
        
        $colaborador = $result->fetch_assoc();
        
        // Para administradores, manter o prefixo admin_ no ID
        if (strpos($id, 'admin_') === 0) {
            $colaborador['id'] = $id; // Manter o ID original com prefixo
        }
        
        echo json_encode([
            'status' => 'success',
            'colaborador' => $colaborador
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro ao carregar detalhes: ' . $e->getMessage()
        ]);
    }
}
