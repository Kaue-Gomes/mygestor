-- Script para criar a tabela tarefas se ela não existir

CREATE TABLE IF NOT EXISTS `tarefas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome_tarefa` varchar(255) NOT NULL,
  `data` date NOT NULL,
  `status` enum('pendente','concluido') DEFAULT 'pendente',
  `criado_em` timestamp DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_data` (`data`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Inserir algumas tarefas de exemplo
INSERT INTO `tarefas` (`nome_tarefa`, `data`, `status`) VALUES
('Reunião com equipe de vendas', CURDATE(), 'pendente'),
('Revisar relatórios mensais', DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'pendente'),
('Preparar apresentação para clientes', DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'pendente'),
('Atualizar catálogo de produtos', DATE_ADD(CURDATE(), INTERVAL -1 DAY), 'concluido'),
('Verificar estoque de veículos', CURDATE(), 'pendente');

-- Verificar se a tabela foi criada corretamente
SELECT 
    TABLE_NAME,
    TABLE_ROWS,
    CREATE_TIME
FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = 'codesk96_mygestorexample' 
AND TABLE_NAME = 'tarefas';

-- Verificar os dados inseridos
SELECT * FROM `tarefas` ORDER BY `data` DESC;
