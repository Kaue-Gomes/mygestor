<?php
require_once 'back/conexao.php';

try {
    // Primeiro, vamos verificar se a tabela pagamento existe, se não, criar
    $createTable = "
    CREATE TABLE IF NOT EXISTS `pagamento` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `venda_id` int(11) NOT NULL,
      `tipo_pagamento` varchar(50) NOT NULL,
      `valor_total` decimal(10,2) NOT NULL,
      `valor_parcelas` decimal(10,2) DEFAULT NULL,
      `quantidade_vezes` int(11) DEFAULT NULL,
      `banco` varchar(100) DEFAULT NULL,
      `data_pagamento` datetime DEFAULT CURRENT_TIMESTAMP,
      `status` varchar(20) DEFAULT 'aprovado',
      PRIMARY KEY (`id`),
      KEY `venda_id` (`venda_id`),
      CONSTRAINT `fk_pagamento_venda` FOREIGN KEY (`venda_id`) REFERENCES `vendas` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    
    $pdo->exec($createTable);
    echo "Tabela pagamento criada/verificada com sucesso!\n";
    
    // Inserir dados de pagamento baseados nas vendas existentes
    $insertQuery = "
    INSERT INTO `pagamento` (`venda_id`, `tipo_pagamento`, `valor_total`, `valor_parcelas`, `quantidade_vezes`, `banco`, `status`)
    SELECT 
        v.id as venda_id,
        CASE 
            WHEN RAND() < 0.3 THEN 'dinheiro'
            WHEN RAND() < 0.6 THEN 'pix'
            WHEN RAND() < 0.8 THEN 'Cartão'
            ELSE 'Financiamento'
        END as tipo_pagamento,
        v.valor as valor_total,
        CASE 
            WHEN RAND() < 0.5 THEN v.valor
            ELSE v.valor / (FLOOR(RAND() * 12) + 1)
        END as valor_parcelas,
        CASE 
            WHEN RAND() < 0.5 THEN 1
            ELSE FLOOR(RAND() * 12) + 1
        END as quantidade_vezes,
        CASE 
            WHEN RAND() < 0.3 THEN 'Banco do Brasil'
            WHEN RAND() < 0.5 THEN 'Itaú'
            WHEN RAND() < 0.7 THEN 'Bradesco'
            WHEN RAND() < 0.9 THEN 'Santander'
            ELSE 'Caixa Econômica'
        END as banco,
        'aprovado' as status
    FROM `vendas` v
    WHERE v.id NOT IN (SELECT DISTINCT venda_id FROM `pagamento`);
    ";
    
    $stmt = $pdo->prepare($insertQuery);
    $stmt->execute();
    $rowsAffected = $stmt->rowCount();
    echo "Inseridos $rowsAffected registros de pagamento!\n";
    
    // Atualizar as vendas com informações de pagamento
    $updateQuery = "
    UPDATE `vendas` v
    JOIN `pagamento` p ON v.id = p.venda_id
    SET 
        v.tipo_pagamento = p.tipo_pagamento,
        v.valor_total = p.valor_total,
        v.valor_parcelas = p.valor_parcelas,
        v.quantidade_vezes = p.quantidade_vezes,
        v.banco = p.banco
    WHERE v.id = p.venda_id;
    ";
    
    $stmt = $pdo->prepare($updateQuery);
    $stmt->execute();
    $rowsAffected = $stmt->rowCount();
    echo "Atualizadas $rowsAffected vendas com informações de pagamento!\n";
    
    // Verificar os dados inseridos
    $selectQuery = "
    SELECT 
        v.id as venda_id,
        v.data_venda,
        v.valor,
        p.tipo_pagamento,
        p.valor_total,
        p.valor_parcelas,
        p.quantidade_vezes,
        p.banco,
        p.status
    FROM `vendas` v
    JOIN `pagamento` p ON v.id = p.venda_id
    ORDER BY v.data_venda DESC
    LIMIT 10;
    ";
    
    $stmt = $pdo->prepare($selectQuery);
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "\nÚltimas 10 vendas com pagamentos:\n";
    foreach ($resultados as $row) {
        echo "Venda ID: {$row['venda_id']} - Data: {$row['data_venda']} - Valor: R$ {$row['valor']} - Pagamento: {$row['tipo_pagamento']}\n";
    }
    
    echo "\nScript executado com sucesso!\n";
    
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}
?>
