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
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $updates = [];
    $errors = [];
    
    // Verificar se a coluna tipo_meta existe
    $stmt = $pdo->prepare("SHOW COLUMNS FROM metas LIKE 'tipo_meta'");
    $stmt->execute();
    if (!$stmt->fetch()) {
        try {
            $pdo->exec("ALTER TABLE `metas` ADD COLUMN `tipo_meta` enum('individual','global') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'individual' AFTER `id_vendedor`");
            $updates[] = "Coluna 'tipo_meta' adicionada com sucesso";
        } catch (Exception $e) {
            $errors[] = "Erro ao adicionar coluna 'tipo_meta': " . $e->getMessage();
        }
    } else {
        $updates[] = "Coluna 'tipo_meta' já existe";
    }
    
    // Verificar se a coluna tempo_medio_estoque existe
    $stmt = $pdo->prepare("SHOW COLUMNS FROM metas LIKE 'tempo_medio_estoque'");
    $stmt->execute();
    if (!$stmt->fetch()) {
        // Verificar se existe a coluna tempo_medio antiga
        $stmt = $pdo->prepare("SHOW COLUMNS FROM metas LIKE 'tempo_medio'");
        $stmt->execute();
        if ($stmt->fetch()) {
            try {
                $pdo->exec("ALTER TABLE `metas` CHANGE `tempo_medio` `tempo_medio_estoque` int(11) DEFAULT NULL COMMENT 'Tempo médio em dias que um veículo deve ficar no estoque'");
                $updates[] = "Coluna 'tempo_medio' renomeada para 'tempo_medio_estoque' com sucesso";
            } catch (Exception $e) {
                $errors[] = "Erro ao renomear coluna 'tempo_medio': " . $e->getMessage();
            }
        } else {
            try {
                $pdo->exec("ALTER TABLE `metas` ADD COLUMN `tempo_medio_estoque` int(11) DEFAULT NULL COMMENT 'Tempo médio em dias que um veículo deve ficar no estoque'");
                $updates[] = "Coluna 'tempo_medio_estoque' adicionada com sucesso";
            } catch (Exception $e) {
                $errors[] = "Erro ao adicionar coluna 'tempo_medio_estoque': " . $e->getMessage();
            }
        }
    } else {
        $updates[] = "Coluna 'tempo_medio_estoque' já existe";
    }
    
    // Verificar se id_vendedor permite NULL
    $stmt = $pdo->prepare("SHOW COLUMNS FROM metas WHERE Field = 'id_vendedor'");
    $stmt->execute();
    $column = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($column && $column['Null'] === 'NO') {
        try {
            $pdo->exec("ALTER TABLE `metas` MODIFY `id_vendedor` int(11) DEFAULT NULL");
            $updates[] = "Coluna 'id_vendedor' modificada para permitir NULL";
        } catch (Exception $e) {
            $errors[] = "Erro ao modificar coluna 'id_vendedor': " . $e->getMessage();
        }
    } else {
        $updates[] = "Coluna 'id_vendedor' já permite NULL";
    }
    
    // Atualizar registros existentes
    try {
        $pdo->exec("UPDATE `metas` SET `tipo_meta` = 'individual' WHERE `id_vendedor` IS NOT NULL AND `tipo_meta` IS NULL");
        $updates[] = "Registros existentes atualizados para tipo_meta = 'individual'";
    } catch (Exception $e) {
        $errors[] = "Erro ao atualizar registros: " . $e->getMessage();
    }
    
    echo json_encode([
        'success' => empty($errors),
        'updates' => $updates,
        'errors' => $errors,
        'message' => empty($errors) ? 'Banco de dados atualizado com sucesso' : 'Alguns erros ocorreram durante a atualização'
    ]);
    
} catch (PDOException $e) {
    error_log("Erro no banco de dados: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao conectar com o banco de dados: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erro interno do servidor: ' . $e->getMessage()
    ]);
}
?>
