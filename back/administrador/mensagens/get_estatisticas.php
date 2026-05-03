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
    // Verificar se a tabela mensagens existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'mensagens'");
    if ($stmt->rowCount() == 0) {
        // Criar tabela se não existir
        $sql = "CREATE TABLE mensagens (
            id INT AUTO_INCREMENT PRIMARY KEY,
            tipo ENUM('aniversario', 'geral', 'promocao', 'manutencao') NOT NULL,
            titulo VARCHAR(255) NOT NULL,
            conteudo TEXT NOT NULL,
            destinatarios ENUM('todos', 'clientes', 'vendedores', 'administradores') NOT NULL,
            periodo VARCHAR(50) NOT NULL,
            data_inicio DATE NOT NULL,
            data_fim DATE NULL,
            ativa TINYINT(1) DEFAULT 1,
            data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $pdo->exec($sql);
    }

    // Buscar estatísticas
    $stats = [];
    
    // Total de mensagens
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM mensagens");
    $stats['totalMensagens'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Mensagens ativas
    $stmt = $pdo->query("SELECT COUNT(*) as ativas FROM mensagens WHERE ativa = 1");
    $stats['mensagensAtivas'] = $stmt->fetch(PDO::FETCH_ASSOC)['ativas'];
    
    // Aniversariantes (clientes com aniversário hoje)
    $stmt = $pdo->query("SELECT COUNT(*) as aniversariantes FROM clientes WHERE DATE_FORMAT(data_nascimento, '%m-%d') = DATE_FORMAT(NOW(), '%m-%d')");
    $stats['aniversariantes'] = $stmt->fetch(PDO::FETCH_ASSOC)['aniversariantes'];
    
    // Período ativo (mensagens que estão ativas e dentro do período)
    $stmt = $pdo->query("SELECT COUNT(*) as periodoAtivo FROM mensagens 
                        WHERE ativa = 1 
                        AND (data_fim IS NULL OR data_fim >= CURDATE())
                        AND data_inicio <= CURDATE()");
    $stats['periodoAtivo'] = $stmt->fetch(PDO::FETCH_ASSOC)['periodoAtivo'];

    echo json_encode([
        'success' => true,
        'dados' => $stats
    ]);

} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao carregar estatísticas: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
