-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 13/08/2025 às 20:02
-- Versão do servidor: 5.7.23-23
-- Versão do PHP: 8.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `mygestor_example`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `administrador`
--

CREATE TABLE `administrador` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `senha` varchar(255) DEFAULT NULL,
  `id_endereco` int(11) DEFAULT NULL,
  `foto` varchar(255) NOT NULL,
  `rg` varchar(18) NOT NULL,
  `cpf` varchar(20) NOT NULL,
  `telefone` int(20) NOT NULL,
  `tempo_empresa` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `administrador`
--

INSERT INTO `administrador` (`id`, `nome`, `email`, `senha`, `id_endereco`, `foto`, `rg`, `cpf`, `telefone`, `tempo_empresa`) VALUES
(2, 'João Silva', 'joao.silva@exemplo.com', '$2y$10$TotC9nIFITVdphP0.3MOk./MXmOyIKw.WSaiUXuDkqVRESLRqRKsu', NULL, 'https://exemplo.com/fotos/admin.jpg', '12345678', '12345678901', 11987654321, '2025-01-15');

-- --------------------------------------------------------

--
-- Estrutura para tabela `boss`
--

CREATE TABLE `boss` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `plano` varchar(50) DEFAULT NULL,
  `senha` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `boss`
--

INSERT INTO `boss` (`id`, `name`, `plano`, `senha`, `email`) VALUES
(2, 'Administrador Principal', 'premium', '$2y$10$TotC9nIFITVdphP0.3MOk./MXmOyIKw.WSaiUXuDkqVRESLRqRKsu', 'admin@exemplo.com'),
(3, 'Gerente Geral', 'standard', '$2y$10$IvZ6RkDoBWUdLdHwUD/roOfHVrGgAJla42DF9whGc.LV9c0goGYEC', 'gerente@exemplo.com');

-- --------------------------------------------------------

--
-- Estrutura para tabela `cartao`
--

CREATE TABLE `cartao` (
  `id` int(11) NOT NULL,
  `valor_total` decimal(10,2) DEFAULT NULL,
  `valor_parcelas` decimal(10,2) DEFAULT NULL,
  `quantidade_vezes` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura para tabela `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `rg` varchar(20) DEFAULT NULL,
  `cpf` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `numero` varchar(20) DEFAULT NULL,
  `id_endereco` int(11) DEFAULT NULL,
  `avaliacao` text,
  `como_conheceu` text,
  `data_cadastro` varchar(50) DEFAULT NULL,
  `data_atualizacao` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `clientes`
--

INSERT INTO `clientes` (`id`, `nome`, `rg`, `cpf`, `email`, `numero`, `id_endereco`, `avaliacao`, `como_conheceu`, `data_cadastro`, `data_atualizacao`) VALUES
(1, 'Maria Santos', '12345678', '12345678901', 'maria.santos@exemplo.com', '11987654321', NULL, 'Cliente satisfeita', 'Indicação de amigo', '2025-01-15', '2025-01-15'),
(2, 'Pedro Oliveira', '87654321', '98765432109', 'pedro.oliveira@exemplo.com', '11987654322', NULL, 'Excelente atendimento', 'Site da empresa', '2025-01-16', '2025-01-16'),
(3, 'Ana Costa', '11223344', '11122233344', 'ana.costa@exemplo.com', '11987654323', NULL, 'Muito bom', 'Redes sociais', '2025-01-17', '2025-01-17'),
(4, 'Carlos Ferreira', '55667788', '55566677788', 'carlos.ferreira@exemplo.com', '11987654324', NULL, 'Satisfeito', 'Google', '2025-01-18', '2025-01-18'),
(5, 'Lucia Mendes', '99887766', '99988877766', 'lucia.mendes@exemplo.com', '11987654325', NULL, 'Ótimo serviço', 'Indicação', '2025-01-19', '2025-01-19');

-- --------------------------------------------------------

--
-- Estrutura para tabela `configuracoes_sistema`
--

CREATE TABLE `configuracoes_sistema` (
  `id` int(11) NOT NULL,
  `alertas_colaboradores` tinyint(1) DEFAULT '1',
  `ranking_vendas` tinyint(1) DEFAULT '1',
  `valor_compra` tinyint(1) DEFAULT '1',
  `visualizacao_dados` tinyint(1) DEFAULT '1',
  `notificacoes_email` tinyint(1) DEFAULT '1',
  `notificacoes_push` tinyint(1) DEFAULT '1',
  `alertas_vendas` tinyint(1) DEFAULT '1',
  `relatorios_semanais` tinyint(1) DEFAULT '0',
  `autenticacao_2fatores` tinyint(1) DEFAULT '0',
  `sessao_automatica` tinyint(1) DEFAULT '1',
  `log_atividades` tinyint(1) DEFAULT '1',
  `tempo_sessao` int(11) DEFAULT '30',
  `data_atualizacao` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `configuracoes_sistema`
--

INSERT INTO `configuracoes_sistema` (`id`, `alertas_colaboradores`, `ranking_vendas`, `valor_compra`, `visualizacao_dados`, `notificacoes_email`, `notificacoes_push`, `alertas_vendas`, `relatorios_semanais`, `autenticacao_2fatores`, `sessao_automatica`, `log_atividades`, `tempo_sessao`, `data_atualizacao`) VALUES
(1, 1, 1, 1, 1, 1, 1, 1, 0, 0, 1, 1, 30, '2025-01-15 19:59:58');

-- --------------------------------------------------------

--
-- Estrutura para tabela `endereco`
--

CREATE TABLE `endereco` (
  `id` int(11) NOT NULL,
  `rua` varchar(100) DEFAULT NULL,
  `bairro` varchar(100) DEFAULT NULL,
  `numero` varchar(20) DEFAULT NULL,
  `referencia` varchar(200) DEFAULT NULL,
  `cep` varchar(11) DEFAULT NULL,
  `cidade` varchar(40) NOT NULL,
  `uf` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura para tabela `eventos`
--

CREATE TABLE `eventos` (
  `id` int(11) NOT NULL,
  `nome_evento` varchar(100) DEFAULT NULL,
  `data` date DEFAULT NULL,
  `comentario` text,
  `hora` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura para tabela `financiamento`
--

CREATE TABLE `financiamento` (
  `id` int(11) NOT NULL,
  `banco` varchar(100) DEFAULT NULL,
  `valor_total` decimal(10,2) DEFAULT NULL,
  `valor_parcelas` decimal(10,2) DEFAULT NULL,
  `quantidade_vezes` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `financiamento`
--

INSERT INTO `financiamento` (`id`, `banco`, `valor_total`, `valor_parcelas`, `quantidade_vezes`) VALUES
(1, 'Banco Exemplo', 15000.00, 1500.00, 10);

-- --------------------------------------------------------

--
-- Estrutura para tabela `mensagens`
--

CREATE TABLE `mensagens` (
  `id` int(11) NOT NULL,
  `tipo` enum('aniversario','geral','promocao','manutencao') COLLATE utf8_unicode_ci NOT NULL,
  `titulo` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `conteudo` text COLLATE utf8_unicode_ci NOT NULL,
  `destinatarios` enum('todos','clientes','vendedores','administradores') COLLATE utf8_unicode_ci NOT NULL,
  `periodo` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `data_inicio` date NOT NULL,
  `data_fim` date DEFAULT NULL,
  `ativa` tinyint(1) DEFAULT '1',
  `data_criacao` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `mensagens`
--

INSERT INTO `mensagens` (`id`, `tipo`, `titulo`, `conteudo`, `destinatarios`, `periodo`, `data_inicio`, `data_fim`, `ativa`, `data_criacao`) VALUES
(1, 'geral', 'Bem-vindos ao Sistema!', 'Bem-vindos ao seu novo sistema de gestão!', 'vendedores', '1', '2025-01-15', '2025-01-20', 1, '2025-01-15 19:57:51');

-- --------------------------------------------------------

--
-- Estrutura para tabela `metas`
--

CREATE TABLE `metas` (
  `id` int(11) NOT NULL,
  `id_vendedor` int(11) DEFAULT NULL,
  `tipo_meta` enum('individual','global') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'individual',
  `periodo` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `meta_vendas` int(11) NOT NULL,
  `meta_receita` decimal(10,2) DEFAULT '0.00',
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `tempo_medio_estoque` int(11) DEFAULT NULL COMMENT 'Tempo médio em dias que um veículo deve ficar no estoque'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `metas`
--

INSERT INTO `metas` (`id`, `id_vendedor`, `tipo_meta`, `periodo`, `meta_vendas`, `meta_receita`, `criado_em`, `atualizado_em`, `tempo_medio_estoque`) VALUES
(1, NULL, 'global', 'semanal', 10, 100000.00, '2025-01-15 18:02:21', '2025-01-15 18:02:21', 7);

-- --------------------------------------------------------

--
-- Estrutura para tabela `objective`
--

CREATE TABLE `objective` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text,
  `number` int(11) DEFAULT NULL,
  `goal` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura para tabela `pagamentos`
--

CREATE TABLE `pagamentos` (
  `id` int(11) NOT NULL,
  `dinheiro` decimal(10,2) DEFAULT NULL,
  `pix` decimal(10,2) DEFAULT NULL,
  `id_financiamento` int(11) DEFAULT NULL,
  `id_cartao` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `pagamentos`
--

INSERT INTO `pagamentos` (`id`, `dinheiro`, `pix`, `id_financiamento`, `id_cartao`) VALUES
(1, 5000.00, NULL, NULL, NULL),
(2, NULL, 8000.00, NULL, NULL),
(3, 3000.00, NULL, NULL, NULL),
(4, NULL, 12000.00, NULL, NULL),
(5, 7000.00, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tarefas`
--

CREATE TABLE `tarefas` (
  `id` int(11) NOT NULL,
  `nome_tarefa` varchar(100) DEFAULT NULL,
  `data` date DEFAULT NULL,
  `status` enum('concluido','pendente') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuario`
--

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `senha` varchar(255) DEFAULT NULL,
  `tempo_empresa` date DEFAULT NULL,
  `id_endereco` int(11) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `telefone` varchar(20) NOT NULL,
  `status` enum('Ativo','ferias','linceca') NOT NULL,
  `departamento` varchar(50) NOT NULL,
  `data_nascimento` date NOT NULL,
  `rg` varchar(17) DEFAULT NULL,
  `cpf` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `usuario`
--

INSERT INTO `usuario` (`id`, `nome`, `email`, `senha`, `tempo_empresa`, `id_endereco`, `foto`, `telefone`, `status`, `departamento`, `data_nascimento`, `rg`, `cpf`) VALUES
(1, 'João Silva', 'joao.silva@exemplo.com', '$2y$10$TotC9nIFITVdphP0.3MOk./MXmOyIKw.WSaiUXuDkqVRESLRqRKsu', '2025-01-15', NULL, 'https://exemplo.com/fotos/joao.jpg', '11987654321', 'Ativo', 'Vendas', '1990-01-01', '12345678', '12345678901'),
(2, 'Maria Santos', 'maria.santos@exemplo.com', '$2y$10$6CRoKH.p8r5yQ0m7h6G3v.2DjDht8I2kizF0cgLlMaAvEtGkkIU96', '2025-01-16', NULL, 'https://exemplo.com/fotos/maria.jpg', '11987654322', 'Ativo', 'Vendas', '1985-05-15', '87654321', '98765432109'),
(3, 'Pedro Oliveira', 'pedro.oliveira@exemplo.com', '$2y$10$gwGlrlYjdtme0kzkiyY17ejwU9/Xzh9AFJ0F2FV4u23536gYZZquq', '2025-01-17', NULL, 'https://exemplo.com/fotos/pedro.jpg', '11987654323', 'Ativo', 'Vendas', '1988-12-10', '11223344', '11122233344');

-- --------------------------------------------------------

--
-- Estrutura para tabela `veiculo`
--

CREATE TABLE `veiculo` (
  `id` int(11) NOT NULL,
  `modelo` varchar(100) DEFAULT NULL,
  `tipo` enum('moto','carro') DEFAULT NULL,
  `marca` varchar(100) DEFAULT NULL,
  `categoria` varchar(50) DEFAULT NULL,
  `foto` text,
  `km` int(11) DEFAULT NULL,
  `valor_compra` decimal(10,2) DEFAULT NULL,
  `comentario` text,
  `ano` varchar(11) DEFAULT NULL,
  `cor` varchar(50) DEFAULT NULL,
  `combustivel` enum('FLEX','GASOLINA','HIBRIDO','ELETRICO','ETANOL','ALCOOL') DEFAULT NULL,
  `status` enum('VENDIDO','NAO VENDIDO') DEFAULT NULL,
  `atualizado_em` varchar(50) NOT NULL,
  `placa` varchar(10) NOT NULL,
  `valor_venda` decimal(10,2) NOT NULL,
  `data_cadastro` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `veiculo`
--

INSERT INTO `veiculo` (`id`, `modelo`, `tipo`, `marca`, `categoria`, `foto`, `km`, `valor_compra`, `comentario`, `ano`, `cor`, `combustivel`, `status`, `atualizado_em`, `placa`, `valor_venda`, `data_cadastro`) VALUES
(1, 'CG 150 FAN', 'moto', 'HONDA', 'street', 'https://exemplo.com/fotos/moto1.jpg', 15000, 8000.00, 'Moto em excelente estado', '2020', 'preta', 'GASOLINA', 'NAO VENDIDO', '2025-01-15', 'ABC1234', 12000.00, '2025-01-15'),
(2, 'NXR 150 BROS', 'moto', 'HONDA', 'trail', 'https://exemplo.com/fotos/moto2.jpg', 25000, 12000.00, 'Moto para trilha', '2018', 'vermelha', 'GASOLINA', 'VENDIDO', '2025-01-16', 'DEF5678', 18000.00, '2025-01-16'),
(3, 'BIZ 125', 'moto', 'HONDA', 'CUB', 'https://exemplo.com/fotos/moto3.jpg', 30000, 6000.00, 'Moto econômica', '2019', 'azul', 'GASOLINA', 'NAO VENDIDO', '2025-01-17', 'GHI9012', 9000.00, '2025-01-17'),
(4, 'CG 160 START', 'moto', 'HONDA', 'street', 'https://exemplo.com/fotos/moto4.jpg', 5000, 15000.00, 'Moto nova', '2023', 'branca', 'FLEX', 'NAO VENDIDO', '2025-01-18', 'JKL3456', 22000.00, '2025-01-18'),
(5, 'POP 110I', 'moto', 'HONDA', 'street', 'https://exemplo.com/fotos/moto5.jpg', 8000, 10000.00, 'Moto compacta', '2022', 'prata', 'GASOLINA', 'VENDIDO', '2025-01-19', 'MNO7890', 15000.00, '2025-01-19');

-- --------------------------------------------------------

--
-- Estrutura para tabela `veiculo_foto`
--

CREATE TABLE `veiculo_foto` (
  `id` int(11) NOT NULL,
  `id_veiculo` int(11) NOT NULL,
  `url_foto` varchar(500) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `ordem` int(11) DEFAULT '1',
  `principal` tinyint(1) DEFAULT '0' COMMENT '1 = foto principal, 0 = foto secundária',
  `data_upload` datetime DEFAULT CURRENT_TIMESTAMP,
  `ativo` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Tabela para armazenar fotos dos veículos';

-- --------------------------------------------------------

--
-- Estrutura para tabela `vendas`
--

CREATE TABLE `vendas` (
  `id` int(11) NOT NULL,
  `data_venda` date NOT NULL,
  `id_veiculo` int(11) DEFAULT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `id_vendedor` int(11) DEFAULT NULL,
  `id_pagamento` int(11) DEFAULT NULL,
  `valor` decimal(10,2) DEFAULT NULL,
  `comentario` text,
  `status` enum('concluido','em andamento','cancelado','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `vendas`
--

INSERT INTO `vendas` (`id`, `data_venda`, `id_veiculo`, `id_cliente`, `id_vendedor`, `id_pagamento`, `valor`, `comentario`, `status`) VALUES
(1, '2025-01-20', 2, 1, 1, 1, 18000.00, 'Venda realizada com sucesso', 'concluido'),
(2, '2025-01-21', 5, 2, 2, 2, 15000.00, 'Cliente satisfeito', 'concluido'),
(3, '2025-01-22', 1, 3, 3, 3, 12000.00, 'Venda à vista', 'concluido');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `administrador`
--
ALTER TABLE `administrador`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_endereco` (`id_endereco`);

--
-- Índices de tabela `boss`
--
ALTER TABLE `boss`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `cartao`
--
ALTER TABLE `cartao`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_endereco` (`id_endereco`);

--
-- Índices de tabela `configuracoes_sistema`
--
ALTER TABLE `configuracoes_sistema`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `endereco`
--
ALTER TABLE `endereco`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `financiamento`
--
ALTER TABLE `financiamento`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `mensagens`
--
ALTER TABLE `mensagens`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `metas`
--
ALTER TABLE `metas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_periodo` (`periodo`),
  ADD KEY `id_vendedor` (`id_vendedor`);

--
-- Índices de tabela `objective`
--
ALTER TABLE `objective`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_financiamento` (`id_financiamento`),
  ADD KEY `id_cartao` (`id_cartao`);

--
-- Índices de tabela `tarefas`
--
ALTER TABLE `tarefas`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_endereco` (`id_endereco`);

--
-- Índices de tabela `veiculo`
--
ALTER TABLE `veiculo`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `veiculo_foto`
--
ALTER TABLE `veiculo_foto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_veiculo_foto_veiculo` (`id_veiculo`);

--
-- Índices de tabela `vendas`
--
ALTER TABLE `vendas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_veiculo` (`id_veiculo`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_vendedor` (`id_vendedor`),
  ADD KEY `id_pagamento` (`id_pagamento`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `administrador`
--
ALTER TABLE `administrador`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `boss`
--
ALTER TABLE `boss`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `cartao`
--
ALTER TABLE `cartao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `configuracoes_sistema`
--
ALTER TABLE `configuracoes_sistema`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `endereco`
--
ALTER TABLE `endereco`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `financiamento`
--
ALTER TABLE `financiamento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `mensagens`
--
ALTER TABLE `mensagens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `metas`
--
ALTER TABLE `metas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `objective`
--
ALTER TABLE `objective`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `tarefas`
--
ALTER TABLE `tarefas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `veiculo`
--
ALTER TABLE `veiculo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `veiculo_foto`
--
ALTER TABLE `veiculo_foto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `vendas`
--
ALTER TABLE `vendas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `administrador`
--
ALTER TABLE `administrador`
  ADD CONSTRAINT `administrador_ibfk_1` FOREIGN KEY (`id_endereco`) REFERENCES `endereco` (`id`);

--
-- Restrições para tabelas `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `clientes_ibfk_1` FOREIGN KEY (`id_endereco`) REFERENCES `endereco` (`id`);

--
-- Restrições para tabelas `metas`
--
ALTER TABLE `metas`
  ADD CONSTRAINT `fk_metas_vendedor` FOREIGN KEY (`id_vendedor`) REFERENCES `usuario` (`id`);

--
-- Restrições para tabelas `pagamentos`
--
ALTER TABLE `pagamentos`
  ADD CONSTRAINT `pagamentos_ibfk_1` FOREIGN KEY (`id_financiamento`) REFERENCES `financiamento` (`id`),
  ADD CONSTRAINT `pagamentos_ibfk_2` FOREIGN KEY (`id_cartao`) REFERENCES `cartao` (`id`);

--
-- Restrições para tabelas `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`id_endereco`) REFERENCES `endereco` (`id`);

--
-- Restrições para tabelas `veiculo_foto`
--
ALTER TABLE `veiculo_foto`
  ADD CONSTRAINT `fk_veiculo_foto_veiculo` FOREIGN KEY (`id_veiculo`) REFERENCES `veiculo` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `vendas`
--
ALTER TABLE `vendas`
  ADD CONSTRAINT `vendas_ibfk_1` FOREIGN KEY (`id_veiculo`) REFERENCES `veiculo` (`id`),
  ADD CONSTRAINT `vendas_ibfk_2` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `vendas_ibfk_3` FOREIGN KEY (`id_vendedor`) REFERENCES `usuario` (`id`),
  ADD CONSTRAINT `vendas_ibfk_4` FOREIGN KEY (`id_pagamento`) REFERENCES `pagamentos` (`id`);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
