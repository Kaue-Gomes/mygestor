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
-- Banco de dados: `codesk96_mygestor`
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
(2, 'Taglyane Vasconcelos', 'taglyanevasconcelos@gmail.com', '$2y$10$/U.8Mwc8HSwiRwo/nJdcweeHjKSN7Mbs175qvtKsIXWTOXJXrxmuW', NULL, 'https://fr7.codesky.com.br/FR7/assets/images/fotos/1739885509_WhatsApp Image 2025-02-18 at 10.31.23.jpeg', '', '62519628367', 2147483647, '2025-02-17');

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
(2, 'dono', NULL, '$2y$10$TotC9nIFITVdphP0.3MOk./MXmOyIKw.WSaiUXuDkqVRESLRqRKsu', 'a@a'),
(3, 'Francisco', NULL, '$2y$10$IvZ6RkDoBWUdLdHwUD/roOfHVrGgAJla42DF9whGc.LV9c0goGYEC', 'franciscoreis@gmail.com');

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
(1, 'JOSÉ ELDO TEIXEIRA', '2147483647', '45585393391', 'eldo06@gmail.com', '2147483647', NULL, '', 'VINDO ATÉ A LOJA', '2025-08-13', '2025-08-13'),
(2, 'MARIA LUCINALDA DO NASCIMENTO ROCHA', '2147483647', '05882357330', 'marialucinalda364@gmail.com', '88', NULL, '', 'VINDO ATÉ A LOJA', '2025-08-13', '2025-08-13'),
(5, 'JOSÉ VALTÉLIO FERREIRA', '2147483647', '61115138340', 'VALLTELIOFONTELES@GMAIL.COM', '2147483647', NULL, '', 'ATRAVÉS DE SUA MÃE, QUE FEZ EMPRÉSTIMO COM A FRCRE', '2025-08-13', '2025-08-13'),
(6, 'ANTONIO RAFAEL DE LIMA', '2147483647', '08890665319', 'rafaellima03082001@gmail.com', '2147483647', NULL, '', 'ATRAVÉS DO INSTAGRAM', '2025-08-13', '2025-08-13'),
(8, 'ELIAS RUFINO DAS CHAGAS NETO', '2147483647', '05917821380', 'eliasfilhor31@gmail.com', '88', NULL, '', 'ATRAVÉS DO INSTAGRAM', '2025-08-13', '2025-08-13'),
(9, 'JOSÉ  GERARDO DA PONTE', '54786802', '05136474300', '', '85', NULL, '', 'ATRAVÉS DO PARCEIRO BRAZ', '2025-08-13', '2025-08-13'),
(10, 'BRAS PARAPUI', '', '59846275866', 'BRAS@GMAIL.COM', '85996059004', NULL, '', '', '2025-08-13', '2025-08-13'),
(11, 'BEATRIZ LOPES MARINHO ARUAJO', '2147483647', '03738653333', 'Biialopes22@icloud.com', '0', NULL, '', 'Veio até a loja', '2025-08-13', '2025-08-13'),
(12, 'Denise da Silva Araujo', '2147483647', '06411684383', 'denisee.silvaar@gmail.com', '85', NULL, '', 'Veio até a loja', '2025-08-13', '2025-08-13'),
(13, 'Ana Carolina de Souza', '0', '03132208329', 'souzacarolina1987@gmail.com', '0', NULL, '', 'WhatsApp', '2025-08-13', '2025-08-13'),
(14, 'Maria Karolainy Pereira Gomes Brito', '0', '08215571301', 'karolainygomesbrito@gmail.com', '0', NULL, '', 'WhatsApp', '2025-08-13', '2025-08-13'),
(15, 'Jose Edmilson de Carvalho', '0', '03726898336', 'Josejoseedmardecarvalho@gmail.com', '0', NULL, '', 'WhatsApp', '2025-08-13', '2025-08-13'),
(17, 'Israel Marques Silva', '0', '63891642385', 'israel0204silva@gmail.com', '0', NULL, '', 'WhatsApp', '2025-08-13', '2025-08-13'),
(19, 'JOAQUIM NETO CANAFÍSTULA', '2147483647', '08284409305', 'joaquimnetocanafistula61@gmail.com', '8899662', NULL, '', '', '2025-08-13', '2025-08-13'),
(21, 'NAIARA DALA DE SOUZA', '2147483647', '07869640301', 'NAIARADALA10@GMAIL.COM', '8899678', NULL, '', '', '2025-08-13', '2025-08-13'),
(22, 'MARIA MAIARA SIQUEIRA', '2147483647', '08205839360', 'maiarasiqueiraa1001@gmail.com', '8599654', NULL, '', '', '2025-08-13', '2025-08-13'),
(23, 'ANA ANIELE SILVA', '1615024310', '01615024310', 'Anieles241@gmail.com', '88', NULL, '', '', '2025-08-13', '2025-08-13'),
(24, 'FRANCISCO ADRIANO DE PAULA', '2147483647', '02578207364', 'adriano17@gmail.com', '2147483647', NULL, '', '', '2025-08-13', '2025-08-13'),
(25, 'EUDES SOBRAL', '', '43903258334', 'EUDES@GMAIL.COM', '88992413967', NULL, '', '', '2025-08-13', '2025-08-13'),
(26, 'ALAN ADRIANO JULIO', '20070273132', '07573702337', 'ALANADRIANOJULIO@GMAIL.COM', '88993686457', NULL, '', '', '2025-08-13', '2025-08-13'),
(27, 'FRANCISCA VALENTINO DE SOUSA', '200600527316', '96252995304', 'renatagomesg882@gmail.com', '88992097884', NULL, '', '', '2025-08-13', '2025-08-13'),
(28, 'GERARDO', '25489621548', '25498674125', 'GERARDO@GMAIL.COM', '88996548746', NULL, '', '', '2025-08-13', '2025-08-13'),
(29, 'LILIAN SOBRAL', '5489657485', '06849573145', 'LILIAN@GMAIL.COM', '88 99372-1806', NULL, '', '', '2025-08-13', '2025-08-13'),
(30, 'AGENTE SAÚDE', '5874965856', '68549158454', 'AGENTESAUDE@GMAIL.COM', '88996485796', NULL, '', '', '2025-08-13', '2025-08-13'),
(31, 'LORENA BAIXA FRIA', '254896584234', '54896548852', 'LORENA@GMAIL.COM', '88 98198-1488', NULL, '', '', '2025-08-13', '2025-08-13'),
(32, 'EDSON', '548965481235', '65984754216', 'EDSON@GMAIL.COM', '88 99456-1233', NULL, '', '', '2025-08-13', '2025-08-13'),
(33, 'NAIRA DO MULUGU', '549685210148', '06985473215', 'NAIRA@GMAIL.COM', '88 99677-6539', NULL, '', '', '2025-08-13', '2025-08-13'),
(34, 'FRANCISCA ANTONIA SANDRILENE CARNEIRO', '20084193217', '20084193217', 'sandrilenecarneiro52@gmail.com', '88 99350-2047', NULL, '', 'VIA INSTAGRAM', '2025-08-13', '2025-08-13'),
(35, 'FRANCISCO JOTA DE SOUSA FILHO', '20089625077', '07869788309', 'Jotafilho450@gmail.com', '88 98876-8350', NULL, '', '', '2025-08-13', '2025-08-13'),
(36, 'ANTONIO NILSON DE SOUZA', '685945165742', '00130703397', 'antonionilson212121@gmail.com', '88 9614-8872', NULL, '', '', '2025-08-13', '2025-08-13'),
(37, 'FRANCISCO EDMAR DE BRITO', '485961547551', '88231291334', 'marialiliane835@gmail.com', '85 99970-3986', NULL, '', '', '2025-08-13', '2025-08-13'),
(38, 'FELIPE DAS CONCEIÇAO', '859641254789', '63598472156', 'felipe@gmail.com', '88997456841', NULL, '', '', '2025-08-13', '2025-08-13'),
(39, 'CLEMILTON', '548965741223', '56495874123', 'CLEMILTON@GMAIL.COM', '88996548932', NULL, '', '', '2025-08-13', '2025-08-13'),
(40, 'ANTONIO GOMES PAIVA', '20087260756', '07450255367', 'ANTONIO@GMAIL.COM', '85 99724-0366', NULL, '', '', '2025-08-13', '2025-08-13'),
(41, 'EDSON 2', '658749254441', '65849658741', 'EDSON2@GMAIL.COM', '88992458764', NULL, '', '', '2025-08-13', '2025-08-13'),
(42, 'FRANCISCO JOSÉ CARNEIRO', '200503100199', '86470337368', 'FRANCISCO@GMAIL.COM', '88 98123-7682', NULL, '', '', '2025-08-13', '2025-08-13'),
(43, 'FRANCISCO ERIVAN VASCONCELOS', '20151622510', '08393245370', 'ERIVAN@GMAIL.COM', '88 99930-0636', NULL, '', '', '2025-08-13', '2025-08-13'),
(44, 'FILHO DA LÚCIA DOS TANQUES', '598746215984', '65921458763', 'LUCIA@GMAIL.COM', '88996541236', NULL, '', '', '2025-08-13', '2025-08-13'),
(45, 'LEO ADVOGADO', '569847216544', '25463251987', 'LEOADVOGADO@GMAIL.COM', '88 99680-0510', NULL, '', '', '2025-08-13', '2025-08-13'),
(46, 'JOSE IVANILDO DE LIMA', '20083332094', '61107294347', 'joseivanildo@gmail.com', '88 9616-9835', NULL, '', '', '2025-08-13', '2025-08-13'),
(47, 'YURI DE SOUZA OLIVEIRA', '20087815260', '07759346310', 'Oliveirayuri392@gmail.com', '88 99707-7933', NULL, '', '', '2025-08-13', '2025-08-13'),
(48, 'RAPAZ DA SERRA', '549621584666', '25462187922', 'RAPAZDASERRA@GMAIL.COM', '88996584712', NULL, '', '', '2025-08-13', '2025-08-13'),
(49, 'JONATA DO DOURADO', '564821965421', '12345698745', 'JONATADODOURADO@GMAIL.COM', '88 98227-1516', NULL, '', '', '2025-08-13', '2025-08-13'),
(50, 'ANNE LUANA PAIVA SILVA', '60814572308', '60814572308', 'ANNELUANA049@GMAIL.COM', '88 99635-2756', NULL, '', '', '2025-08-13', '2025-08-13'),
(51, 'TELES PAUS BRANCO', '548965414748', '59789465651', 'TEVESFFTT@GMAIL.COM', '88998219765', NULL, '', '', '2025-08-13', '2025-08-13'),
(52, 'ARÃO CARLOS DOS SANTOS', '20075440355', '07697588358', 'ARAOCARLOS85@GMAIL.COM', '88996758361', NULL, '', '', '2025-08-13', '2025-08-13'),
(53, 'ANA BEATRIZ LOPES', '20192054214', '10912883308', 'BEATRIZLPS37@GMAIL.COM', '88999717302', NULL, '', '', '2025-08-13', '2025-08-13'),
(54, 'JOSE DEJANE DE SALES', '200401414576', '03267535328', 'JOSEDEJAME@GMAIL.COM', '88996226295', NULL, '', '', '2025-08-13', '2025-08-13'),
(55, 'JOSE MAURO PONTE', '200009801258', '38255235353', 'MAUROPONTE@GMAIL.COM', '88 99947-6931', NULL, '', '', '2025-08-13', '2025-08-13'),
(56, 'MARIA ZINEUDA MENEZES VIEIRA', '91887631372', '91887631372', 'MARIAZINEUDA@GMAIL.COM', '88 99707-8015', NULL, '', '', '2025-08-13', '2025-08-13'),
(57, 'BUITA JERICÓ VIZINHO DO SEU DAMIÃO', '584946516541', '48454165146', 'BUITA@GMAIL.COM', '88 99650-4703', NULL, '', '', '2025-08-13', '2025-08-13'),
(58, 'LUZIANA PEREIRA DA ROCHA', '548954412256', '08256984309', 'LUZIANA@GMAIL.COM', '88 99367-9058', NULL, '', '', '2025-08-13', '2025-08-13'),
(100001, 'DESCONHECIDO', '0', '00000000000', 'desconhecido@gmail.com', '0', NULL, '', '', '2025-08-13', '2025-08-13'),
(100003, 'EVA GRACIELE MOREIRA', '2147483647', '10168625393', 'gracielemoreira988@gmail.com', '2147483647', NULL, '', 'SUA MÃE É NOSSA CLIENTE', '2025-08-13', '2025-08-13'),
(100005, 'RICARDA', '2147483647', '25496821574', 'ricarda@gmail.com', '2147483647', NULL, '', '', '2025-08-13', '2025-08-13'),
(100006, 'ANTÔNIO GILVANDO DA SILVA', '', '05715045312', 'gilvando@gmail.com', '2147483647', NULL, '', '', '2025-08-13', '2025-08-13'),
(100007, 'MARIA SHIRLEY CARNEIRO', '2147483647', '61107331307', 'sc306846@gmail.com', '2147483647', NULL, '', '', '2025-08-13', '2025-08-13'),
(100009, 'BENEDITO ISMAEL GABRIEL', '2147483647', '60814472354', 'ismael@gmail.com', '2147483647', NULL, '', '', '2025-08-13', '2025-08-13'),
(100010, 'JOSE VALDIR DO NASCIMENTO', '2147483647', '05574802309', 'valdir@gmail.com', '2147483647', NULL, '', '', '2025-08-13', '2025-08-13'),
(100011, 'ANA CANAFISTULA BARROZO', '2147483647', '03213368369', 'ana@gmail.com', '2147483647', NULL, '', '', '2025-08-13', '2025-08-13');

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
(1, 1, 1, 1, 1, 1, 1, 1, 0, 0, 1, 1, 30, '2025-08-08 19:59:58'),
(2, 1, 1, 1, 1, 1, 1, 1, 0, 0, 1, 1, 30, '2025-08-11 17:43:50'),
(3, 1, 1, 1, 1, 1, 1, 1, 0, 0, 1, 1, 30, '2025-08-11 17:43:51');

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
(70, 'Banco nÃ£o especificado', 9300.00, 9300.00, 1);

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
(1, 'geral', 'Bem vindos!', 'Bem vindos ao seu novo sistema!', 'vendedores', '1', '2025-08-10', '2025-08-15', 1, '2025-08-10 19:57:51');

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
(2, NULL, 'global', 'semanal', 10, 100000.00, '2025-08-10 18:02:21', '2025-08-10 18:02:21', 7);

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
(1, 1.00, NULL, NULL, NULL),
(2, 1.00, NULL, NULL, NULL),
(4, 1.00, NULL, NULL, NULL),
(5, 1.00, NULL, NULL, NULL),
(32, NULL, 1.00, NULL, NULL),
(33, 1.00, NULL, NULL, NULL),
(35, 1.00, NULL, NULL, NULL),
(36, NULL, 1.00, NULL, NULL),
(38, 1.00, NULL, NULL, NULL),
(39, 1.00, NULL, NULL, NULL),
(40, NULL, 1.00, NULL, NULL),
(41, NULL, 1.00, NULL, NULL),
(43, NULL, 1.00, NULL, NULL),
(44, 1.00, NULL, NULL, NULL),
(46, 1.00, NULL, NULL, NULL),
(47, 1.00, NULL, NULL, NULL),
(48, 1.00, NULL, NULL, NULL),
(49, 1.00, NULL, NULL, NULL),
(50, 1.00, NULL, NULL, NULL),
(51, 1.00, NULL, NULL, NULL),
(53, 1.00, NULL, NULL, NULL),
(56, NULL, 1.00, NULL, NULL),
(57, 1.00, NULL, NULL, NULL),
(58, 1.00, NULL, NULL, NULL),
(59, 1.00, NULL, NULL, NULL),
(60, NULL, NULL, NULL, 60),
(61, 1.00, NULL, NULL, NULL),
(62, 1.00, NULL, NULL, NULL),
(63, 1.00, NULL, NULL, NULL),
(64, 1.00, NULL, NULL, NULL),
(65, 1.00, NULL, NULL, NULL),
(66, 1.00, NULL, NULL, NULL),
(67, 1.00, NULL, NULL, NULL),
(68, 1.00, NULL, NULL, NULL),
(69, 1.00, NULL, NULL, NULL),
(70, NULL, NULL, 70, NULL),
(71, 1.00, NULL, NULL, NULL),
(72, 1.00, NULL, NULL, NULL),
(73, 1.00, NULL, NULL, NULL),
(74, 1.00, NULL, NULL, NULL),
(75, 1.00, NULL, NULL, NULL),
(76, 1.00, NULL, NULL, NULL),
(77, 1.00, NULL, NULL, NULL),
(78, 1.00, NULL, NULL, NULL),
(79, 1.00, NULL, NULL, NULL),
(80, 1.00, NULL, NULL, NULL),
(81, NULL, NULL, NULL, 81),
(82, 1.00, NULL, NULL, NULL),
(83, 1.00, NULL, NULL, NULL),
(84, 1.00, NULL, NULL, NULL),
(85, 1.00, NULL, NULL, NULL),
(86, 1.00, NULL, NULL, NULL),
(87, 1.00, NULL, NULL, NULL),
(88, 1.00, NULL, NULL, NULL),
(89, 1.00, NULL, NULL, NULL),
(90, 1.00, NULL, NULL, NULL),
(91, 1.00, NULL, NULL, NULL),
(92, 1.00, NULL, NULL, NULL),
(93, 1.00, NULL, NULL, NULL);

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
(24, 'Taglyane Vasconcelos', 'taglyanevasconcelos@gmail.com', '$2y$10$7XDuClBSqNERqLghCHQTqOsS7XNX43JX195A.HY1vU7MclLVoi/xC', '2025-02-18', NULL, 'https://fr7.codesky.com.br/FR7/assets/images/fotos/1739885509_WhatsApp Image 2025-02-18 at 10.31.23.jpeg', '88996797543', 'Ativo', 'Vendas', '1990-01-01', '', '000.000.000-00'),
(26, 'Gustavo Reis', 'gustavoreis@gmail.com', '$2y$10$6CRoKH.p8r5yQ0m7h6G3v.2DjDht8I2kizF0cgLlMaAvEtGkkIU96', '2025-02-18', NULL, 'https://fr7.codesky.com.br/FR7/assets/images/fotos/1739886216_WhatsApp Image 2025-02-18 at 10.41.47.jpeg', '88981427870', 'Ativo', 'Vendas', '1990-01-01', '', '000.000.000-00'),
(27, 'Rafael Reis', 'rafaelreis@gmail.com', '$2y$10$gwGlrlYjdtme0kzkiyY17ejwU9/Xzh9AFJ0F2FV4u23536gYZZquq', '2025-02-18', NULL, 'https://fr7.codesky.com.br/FR7/assets/images/fotos/1739886308_WhatsApp Image 2025-02-18 at 10.41.47 (1).jpeg', '88981057656', 'Ativo', 'Vendas', '1990-01-01', '', '000.000.000-00'),
(28, 'Francisco Reis', 'franciscoreis@gmail.com', '$2y$10$OcHCgc0fodmOAjW/Hsu.De7G2LYopczPMwcpxxbT/pwzfIo517EzS', '2025-02-18', NULL, 'https://fr7.codesky.com.br/FR7/assets/images/fotos/1740660621_WhatsApp Image 2025-02-27 at 09.50.02.jpeg', '88992711780', 'Ativo', 'Vendas', '1990-01-01', '', '000.000.000-00'),
(30, NULL, 'a@a', '$2y$10$TotC9nIFITVdphP0.3MOk./MXmOyIKw.WSaiUXuDkqVRESLRqRKsu', NULL, NULL, NULL, '', '', '', '0000-00-00', NULL, '');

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
(10, 'CG 150 FAN ESDI 2013', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/67b766e1ec55a_WhatsApp Image 2025-02-17 at 11.37.12.jpeg', 80, 6500.00, 'Moto está atrasada e tem algumas coisas a serem feitas, porém está abaixo do valor de tabela fipe.', '2013', 'preta', 'GASOLINA', 'VENDIDO', '2025-08-13', 'ORX3615', 9750.00, '2025-08-13'),
(11, 'NXR 150 BROS ES 2007', 'moto', 'HONDA', 'trail', 'https://fr7.codesky.com.br/FR7/assets/images/67b7689bdad74_WhatsApp Image 2025-02-14 at 08.27.28.jpeg', 78, 7400.00, 'MOTO ATRASADA (R$ 1.100,00 PARA COLOCAR EM DIAS), TEM DUT E TRANSFERÊNCIA.', '2007', 'preta', 'GASOLINA', 'VENDIDO', '2025-08-13', 'HYL9824', 11100.00, '2025-08-13'),
(12, 'C 100 BIZ ES 2001', 'moto', 'HONDA', 'CUB', 'https://fr7.codesky.com.br/FR7/assets/images/684340c704aa2_WhatsApp Image 2025-06-06 at 16.25.14.jpeg', 27, 4100.00, 'EM DIAS, PARA TRANSFERIR.', '2001', '', 'GASOLINA', 'VENDIDO', '2025-08-13', 'HYO0965', 6150.00, '2025-08-13'),
(13, 'FACTOR YBR 125 E 2012', 'moto', 'YAMAHA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/67b76a6a8027d_WhatsApp Image 2025-02-19 at 10.16.34.jpeg', 49, 8000.00, 'MOTO CONSIGNADA POR R$ 7.000,00 NO DIA 18/02/2025. EM DIAS PARA TRANSFERIR.', '2012', 'preta', 'GASOLINA', 'VENDIDO', '2025-08-13', 'OIC6J87', 12000.00, '2025-08-13'),
(14, 'CG 125 TITAN ES 2003', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/67b772fc7bcc0_WhatsApp ', 91, 5710.00, 'EM DIAS PARA TRANSFERIR.', '2003', '', 'GASOLINA', 'VENDIDO', '2025-08-13', 'HWU4632', 8565.00, '2025-08-13'),
(15, 'CG 125 FAN 2006', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/67b772fc7bcc0_WhatsApp Image 2025-02-14 at 08.27.24.jpeg', 26, 6000.00, 'EM DIAS PARA TRANSFERIR. FOI GASTO 260,00 EM OFICINA, 90,00 DE UM PNEU, 20,00 DE UMA LAVAGEM. OBS: AS DESPESAS DE TRANSFERÊNCIA DESSA MOTO SERÁ DE RESPONSABILIDADE DE DONA MARIA JOSÉ FERREIRA FONTELES', '2006', 'preta', 'GASOLINA', 'VENDIDO', '2025-08-13', 'HXB5F62', 9000.00, '2025-08-13'),
(16, 'CG 160 FAN 2025', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/67b773f5d91c1_WhatsApp Image 2025-02-19 at 10.16.37.jpeg', 0, 22000.00, 'EM DIAS PARA TRANSFERIR. GASTO 50,00 PARA O MANINHO', '2025', 'preta', 'GASOLINA', 'VENDIDO', '2025-08-13', 'TIK7D01', 33000.00, '2025-08-13'),
(17, 'CG 160 Start 2020', 'moto', 'Honda', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/67d2dd3cab896_WhatsApp ', 69000, 12000.00, 'Placa antiga. De Santana\r\nEx-Dono trabalha no Posto Famol\r\nEm dias e Transfere. Foi gasto 30,00 numa pintura da descarga e 20,00 em uma lavagem.', '2020', '', 'GASOLINA', 'VENDIDO', '2025-08-13', 'PON8784', 18000.00, '2025-08-13'),
(18, 'BIZ 110I 2023', 'moto', 'HONDA', 'CUB', 'https://fr7.codesky.com.br/FR7/assets/images/67d2dd3cab896_WhatsApp Image 2025-03-13 at 10.26.42.jpeg', 5532, 13200.00, 'EM DIAS, PARA TRANSFERIR.', '2023', '', 'GASOLINA', 'VENDIDO', '2025-08-13', 'TIC8G61', 19800.00, '2025-08-13'),
(20, 'CG 160 FAN 2022/2023', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/67d2e1031dec0_WhatsApp Image 2025-03-13 at 10.42.05.jpeg', 47000, 19000.00, 'EM DIAS, PARA TRANSFERIR.', '2022', '', 'GASOLINA', 'VENDIDO', '2025-08-13', 'SBS6I27', 28500.00, '2025-08-13'),
(21, 'CG 150 START 2015', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/67d2e3479d994_WhatsApp Image 2025-03-13 at 10.42.05 (1).jpeg', 106939, 11000.00, 'FOI UMA TROCA NA FAN 125 2006. EM DIAS, PARA TRANSFERIR.', '2015', '', 'GASOLINA', 'VENDIDO', '2025-08-13', 'PNI6608', 16500.00, '2025-08-13'),
(22, 'CG 125 TITAN KSE 2003', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/67d2e4b209295_WhatsApp Image 2025-03-13 at 10.58.37.jpeg', 20296, 8200.00, 'EM DIAS, PARA TRANSFERIR.', '2003', '', 'GASOLINA', 'VENDIDO', '2025-08-13', 'SAX0E14', 12300.00, '2025-08-13'),
(23, 'BIZ 125 ES 2011', 'moto', 'HONDA', 'CUB', 'https://fr7.codesky.com.br/FR7/assets/images/6843404e748a0_WhatsApp Image 2025-05-02 at 08.47.38.jpeg', 68000, 9470.00, 'EM DIAS, PARA TRANSFERIR.', '2011', '', 'GASOLINA', 'VENDIDO', '2025-08-13', 'OCN0J25', 14205.00, '2025-08-13'),
(30, 'Cg 125 Fan KS 2009', 'moto', 'Honda', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/67dc1abcdf321_Fan.jpg', 33000, 7650.00, 'Toda em dias, revisada, placa Mercosul e transfere ', '2009', 'azul', 'GASOLINA', 'VENDIDO', '2025-08-13', 'NQP1J54', 11475.00, '2025-08-13'),
(31, 'CG 125 FAN KS 2010', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/67f576f30e94f_Placa sobral.jpg', 33896, 7000.00, 'Em dias, revisada, placa de Santana e transfere', '2010', 'preta', 'GASOLINA', 'VENDIDO', '2025-08-13', 'NQU4836', 10500.00, '2025-08-13'),
(32, 'BIZ 125 2019', 'moto', 'HONDA', 'CUB', NULL, 15500, 11210.00, 'Em dias, ainda não está emplacada, transfere e está revisada.', '2019', '', 'GASOLINA', 'VENDIDO', '2025-08-13', 'Sem Placa', 16815.00, '2025-08-13'),
(34, 'CG 125 FAN KS', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/67f7bc0acaed7_FAN.jpg', 99763, 6600.00, 'Em dias, para transferir, placa de Santana', '2010', '', 'GASOLINA', 'VENDIDO', '2025-08-13', 'NQU5166', 9900.00, '2025-08-13'),
(35, 'CG 125 FAN KS 2012', 'moto', 'HONDA', 'street', NULL, 0, 7000.00, '', '2012', '', 'GASOLINA', 'VENDIDO', '2025-08-13', 'OHY2I44', 10500.00, '2025-08-13'),
(36, 'CG 125 TITAN 1999', 'moto', 'HONDA', 'street', NULL, 0, 3800.00, 'Tem DUT e Transferência! Está com atraso de licenciamento! ', '1999', '', 'GASOLINA', 'VENDIDO', '2025-08-13', 'HVV1185', 5700.00, '2025-08-13'),
(37, 'CG 125 TITAN ES 2003', 'moto', 'HONDA', 'street', NULL, 0, 6683.00, 'Dut e Transferência. Moto está atrasa, mas sai em dias! \r\n', '2003', '', 'GASOLINA', 'VENDIDO', '2025-08-13', 'HTX1912', 10024.50, '2025-08-13'),
(38, 'CG 125 TITAN KS 2002', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/6800080dca75e_Titan.jpg', 0, 5500.00, 'Moto em dias, transfere e é a pedal! ', '2002', 'Vermelha', 'GASOLINA', 'VENDIDO', '2025-08-13', 'HXK7591', 8250.00, '2025-08-13'),
(39, 'NXR150 BROS ES', 'moto', 'HONDA', 'trail', 'https://fr7.codesky.com.br/FR7/assets/images/6807e0a5588e2_NXR150 BROS.jpg', 75000, 6500.00, 'A moto tem DUT e transferência, porém está atrasada. ', '2007', '', 'GASOLINA', 'VENDIDO', '2025-08-13', 'HYL9824', 9750.00, '2025-08-13'),
(42, 'BIZ 125 KS 2005/2006', 'moto', 'HONDA', 'CUB', 'https://fr7.codesky.com.br/FR7/assets/images/680bcb57c4bce_WhatsApp Image 2025-04-25 at 14.46.42.jpeg', 90000, 3988.00, 'ATRASADA', '2005', 'AZUL', 'GASOLINA', 'VENDIDO', '2025-08-13', 'HXT9345', 5982.00, '2025-08-13'),
(43, 'BIZ 125 2021', 'moto', 'HONDA', 'CUB', 'https://fr7.codesky.com.br/FR7/assets/images/680bcd0033433_WhatsApp Image 2025-04-25 at 14.46.43.jpeg', 0, 12000.00, 'EM DIAS PARA TRANSFERIR', '2021', 'BRANCA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'RIE6H69', 18000.00, '2025-08-13'),
(44, 'NXR 150 BROS ES 2014 PRETA', 'moto', 'HONDA', 'trail', 'https://fr7.codesky.com.br/FR7/assets/images/681ca1c333d16_WhatsApp Image 2025-05-08 at 09.19.51.jpeg', 100000, 13200.00, 'COMPRADA DO BRÁS, 13000 NO CONSÓRCIO', '2014', 'PRETA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'OSI0958', 19800.00, '2025-08-13'),
(45, 'CG 150 FAN ESI 2012 VERMELHA', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/68443566b0340_2012.jpg', 100000, 8550.00, '', '2012', 'VERMELHA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'OIF9E34', 12825.00, '2025-08-13'),
(46, 'CG 150 START 2016/2015', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/6866877494b88_Start 150 2016.jpg', 80000, 13345.00, 'R$ 3.500,00 de papel + R$ 400,00 pintura + R$ 245,00 oficina + R$ 180,00 placa + R$ 20,00 de lavagem', '2015', 'PRETA', '', '', '2025-08-13', 'PMA0292', 14599.00, '2025-08-13'),
(47, 'NXR 150 BROS MIX ES 2010 ', 'moto', 'HONDA', 'trail', NULL, 95000, 8000.00, '', '2010', 'PRETA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'NUN0305', 12000.00, '2025-08-13'),
(48, 'POP 110I', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/681caecb4aa27_WhatsApp Image 2025-05-08 at 10.15.56.jpeg', 14000, 7550.00, '', '2020', 'BRANCA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'SEM_PLACA_', 11325.00, '2025-08-13'),
(49, 'CG 125 TITAN KS 2002 VERMELHA', 'moto', 'HONDA', 'street', NULL, 100000, 6000.00, '', '2002', 'VERMELHA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'HXK5871', 9000.00, '2025-08-13'),
(50, 'CG 150 FAN ESDI 2015 PRETA', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/6826417590aed_WhatsApp Image 2025-05-15 at 16.32.23.jpeg', 95100, 11000.00, 'PLACA MERCOSUL', '2015', 'PRETA', '', '', '2025-08-13', 'OZA3I06', 14599.00, '2025-08-13'),
(51, 'CG 160 FAN ESDI 2015/2016', 'moto', 'HONDA', 'street', NULL, 90000, 8020.00, 'FOI UMA TROCA FEITA PELA FAN 160 2022/2023 ZEZINHO DA PEDREIRA', '2015', 'VERMELHA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'PMK3G71', 12030.00, '2025-08-13'),
(52, 'CG 125 FAN ES 2009 AZUL', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/6826432b135bb_WhatsApp Image 2025-05-07 at 17.18.19.jpeg', 90000, 6650.00, '', '2009', 'AZUL', 'GASOLINA', 'VENDIDO', '2025-08-13', 'NQN2673', 9975.00, '2025-08-13'),
(55, 'CG 125', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/68442e7cd04cd_1981.jpg', 0, 3280.00, 'Só dut! \r\nFeito uma troca com a Start 150 2016\r\nGasto de oficina 260 + 20 de lavagem(já incluído no preço) ', '1981', 'PRETA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'HTZ8547', 4920.00, '2025-08-13'),
(56, 'CG 160 START 2020', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/684430088bb24_2020.jpg', 47608, 13910.00, 'Em dias, ponto de transferência\r\nGasto R$90 oficina + R$20 lavagem(já incluído no preço) ', '2020', 'CINZA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'POY4E65', 20865.00, '2025-08-13'),
(57, 'CG 125 FAN KS 2009 azul', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/684431f6cabe2_2009.jpg', 0, 8086.00, 'Em dias e Transferi \r\nMoto já foi da loja e retornou com uma troca da Titan 150 2006/2007 Vermelha\r\nGasto R$66 oficina + R$20 lavagem(já incluído no preço)', '2009', 'AZUL', 'GASOLINA', 'VENDIDO', '2025-08-13', 'NQP1J54', 12129.00, '2025-08-13'),
(58, 'CG 160 START 2018', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/684433a107b0e_2018.jpg', 0, 13624.00, 'Em dias e Transfere\r\nGasto R$104 oficina + R$20 lavagem(já incluído no preço)', '2018', 'Vermelha', 'GASOLINA', 'VENDIDO', '2025-08-13', 'POT5E28', 20436.00, '2025-08-13'),
(59, 'CG FAN 150', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/684439a5c589b_2013.jpg', 0, 11681.00, 'Em dias e Transfere\r\nTroca com Evangelista na troca da 125\r\nGasto R$561 + R$20 lavagem(já incluído no preço) ', '2013', 'PRETA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'OST8C61', 17521.50, '2025-08-13'),
(60, 'NXR150 BROS MIX ES', 'moto', 'HONDA', 'trail', 'https://fr7.codesky.com.br/FR7/assets/images/68443f7e7f14d_2010.jpg', 0, 11523.00, 'Em dias e transfere\r\nGasto de R$373 oficina + R$40 lavagem + R$390 Supapo + R$1.550 Douglas + R$700 Oliveira + R$320 Amortecedor = R$3.523 (já incluído no preço)', '2010', 'PRETA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'NUN0305', 17284.50, '2025-08-13'),
(61, 'CG 125 FAN KS', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/684440b02201b_2014.jpg', 0, 9567.00, 'Em dias e Transfere\r\nGasto R$ 155 oficina + R$20 lavagem + R$392 motor(já incluído no preço) ', '2014', 'PRETA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'ORY3J10', 14350.50, '2025-08-13'),
(62, 'NXR150 BROS MIX ES 9', 'moto', 'HONDA', 'trail', 'https://fr7.codesky.com.br/FR7/assets/images/684443ac70491_2° 2010.jpg', 0, 9910.00, 'Em dias e transfere\r\nGasto R$90 capacete + R$20 lavagem(já incluído no preço)', '2010', 'PRETA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'NUT5D38', 14865.00, '2025-08-13'),
(63, 'CG 150 TITAN KS', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/68444c3eed19f_2006 e 2007.jpg', 0, 8520.00, 'Em dias e transfere\r\nGastos R$20 lavagem(já incluído no preço)', '2006', 'Vermelha', 'GASOLINA', 'VENDIDO', '2025-08-13', 'HYC8C78', 12780.00, '2025-08-13'),
(64, 'C6 160 FAN ESDI 2015/2016', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/68505dc210cc9_WhatsApp Image 2025-06-16 at 15.08.07.jpeg', 0, 10700.00, '', '2015', 'VERMELHA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'PMK3G71', 16050.00, '2025-08-13'),
(65, 'CG 125 TITAN ', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/68554686ec760_Titan 1997.jpg', 0, 2800.00, 'BACORA \r\nATRASADA \r\nGasto R$930 oficina + Lavagem R$20', '1996', 'AZUL', 'GASOLINA', 'VENDIDO', '2025-08-13', 'HVQ8578', 4200.00, '2025-08-13'),
(66, 'BIZ 125 ES', 'moto', 'HONDA', 'CUB', 'https://fr7.codesky.com.br/FR7/assets/images/6855562f52aed_Biz 125 2008.jpg', 0, 7660.00, 'Em dias e Transferi\r\nPlaca Mercosul\r\nGasto R$40 oficina + R$100 dut eletrônico + R$20 lavagem', '2007', 'PRETA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'HYQ6A84', 11490.00, '2025-08-13'),
(67, 'NXR150 BROS ES', 'moto', 'HONDA', 'trail', 'https://fr7.codesky.com.br/FR7/assets/images/6855b339389e0_BROS 150 2014.jpg', 0, 13227.00, 'Em dias e Transferi\r\nGasto R$308 Balança + R$50 Pé e parafuso + R$1.108 Oficina Alano + R$600 Oliveira + R$50 Gasolina + R$50 Lavagem + R$61 em outras coisa', '2014', 'PRETA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'OSE0997', 19840.50, '2025-08-13'),
(68, 'NXR 160 BROS 2025', 'moto', 'HONDA', 'trail', 'https://fr7.codesky.com.br/FR7/assets/images/685c4e11bef61_BROS 2025.jpg', 1060, 23000.00, 'Em dias e Transferi\r\nMoto veio sem Placa, mas será emplacada! ', '2025', 'Vermelha', 'GASOLINA', 'VENDIDO', '2025-08-13', 'SEM PLACA', 34500.00, '2025-08-13'),
(69, 'CG 125 FAN KS 2009/10', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/685c4f8b9c701_FAN 125 2009 E 2010.jpg', 0, 6644.00, 'Atrasada: Débitos de Licenciamento e Ipva que podem  chegar até R$1000\r\nTransfere se quiser\r\nGasto R$1.183 Oficina + R$200 Descarga + R$20 Bateria + R$200 Oliveira + R$20 Lavagem ', '2009', 'PRETA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'NQV1177', 9966.00, '2025-08-13'),
(70, 'CG 150 FAN ESI 2013 PRETA', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/685c528e40365_2013.jpg', 0, 12300.00, 'Em dias e Transferi\r\nMoto já foi da loja e retornou, foi comprado pelo o Nilson\r\nGasto de R$700(Indefinido)', '2013', 'PRETA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'OST8C61', 18450.00, '2025-08-13'),
(71, 'CG 160 FAN 2023', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/6866676b551c2_Fan 160 2023.jpg', 15094, 16631.00, 'Em dias e Transferi\r\nPlaca Mercosul\r\nGasto R$1800 Mauro + R$2550 Emplacamento + R$600 para transferir', '2023', 'PRETA', 'FLEX', 'NAO VENDIDO', '2025-08-13', 'THY0D65', 19999.00, '2025-08-13'),
(72, 'NXR125 BROS ES 2014', 'moto', 'Honda', 'trail', 'https://fr7.codesky.com.br/FR7/assets/images/686668cf63bfa_BROS 125 2014.jpg', 39000, 9462.00, 'Em dia e Transferi\r\nPlaca Mercosul\r\nGasto R$362 Oficina', '2014', 'PRETA', 'GASOLINA', 'NAO VENDIDO', '2025-08-13', 'PMF3J86', 11800.00, '2025-08-13'),
(73, 'POP 110I 2020', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/686685f1e8287_POP 110i.jpg', 13971, 11520.00, 'Em dias e Transferi\r\nPlaca Mercosul\r\nGasto R$20 Lavagem', '2020', 'BRACA', 'GASOLINA', 'NAO VENDIDO', '2025-08-13', 'THO0G35', 12699.00, '2025-08-13'),
(74, 'NXR 160 BROS 24/25', 'moto', 'HONDA', 'trail', 'https://fr7.codesky.com.br/FR7/assets/images/6866c4cba8657_BROS 160 24 e 25.jpg', 3038, 25000.00, 'Em dias e Transferi\r\nPlaca Mercosul', '2024', 'Vermelha', 'FLEX', 'NAO VENDIDO', '2025-08-13', 'THX2E69', 26000.00, '2025-08-13'),
(75, 'NXR160 BROS ESDD 2023', 'moto', 'HONDA', 'trail', 'https://fr7.codesky.com.br/FR7/assets/images/6866c691a49d3_BROS 2023.jpg', 15690, 22000.00, 'Em dias e Transferi\r\nPlaca Mercosul', '2023', 'VERMELHA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'SBR9I57', 33000.00, '2025-08-13'),
(76, 'NXR160 BROS ESDD 2022', 'moto', 'HONDA', 'trail', 'https://fr7.codesky.com.br/FR7/assets/images/6866c74cb0bf4_BROS 2022.jpg', 0, 18700.00, 'Em dias e Transferi\r\nPlaca Mercosul', '2022', 'Vermelha', 'GASOLINA', 'VENDIDO', '2025-08-13', 'SBV7E40', 28050.00, '2025-08-13'),
(77, 'NXR 160 BROS CBS 2024/25', 'moto', 'HONDA', 'trail', 'https://fr7.codesky.com.br/FR7/assets/images/6866c961451df_BROS 160 24 E 25 PRETA.jpg', 0, 20500.00, 'Em dias e Transferi\r\nPlaca Mercosul', '2024', 'PRETA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'SBI3H43', 30750.00, '2025-08-13'),
(78, 'CG 160 START 2019', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/6866cad488240_Start 160 2019.jpg', 69680, 8030.00, 'Sem Placa\r\nSai em dias e para transferir\r\nGasto ainda não definido!', '2019', 'PRETA', 'GASOLINA', 'NAO VENDIDO', '2025-08-13', 'Sem Placa', 15799.00, '2025-08-13'),
(79, 'POP 110I 2021', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/6866cd156eee3_Pop 2021.jpg', 26701, 10450.00, 'Em dias e Transferi\r\nPlaca Mercosul\r\nGasto R$1350 em papel', '2021', 'BRACA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'RIK9D76', 15675.00, '2025-08-13'),
(80, 'NXR 160 BROS CBS 2025', 'moto', 'HONDA', 'trail', 'https://fr7.codesky.com.br/FR7/assets/images/6866d3e0962fc_Bros 2025.jpg', 0, 26000.00, 'Em dias e Transferi \r\nMoto 0 km', '2025', 'VERMELHA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'TIN5I95', 39000.00, '2025-08-13'),
(81, 'BIZ 125 ES 2012', 'moto', 'HONDA', 'CUB', 'https://fr7.codesky.com.br/FR7/assets/images/68769aac48a9a_BIZ 125 2012.jpg', 36000, 10000.00, 'Em dias e Transferi\r\nPlaca Mercosul', '2012', 'PRETA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'OHY6E14', 15000.00, '2025-08-13'),
(82, 'CG 125 FAN ES 2011', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/68769c74009d7_Fan 125 2011.jpg', 78937, 9500.00, 'Em dias e Transferi\r\nPlaca Mercosul\r\n', '2011', 'PRETA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'OCL1F96', 14250.00, '2025-08-13'),
(83, 'C100 BIZ ES 2004/2005', 'moto', 'HONDA', 'CUB', 'https://fr7.codesky.com.br/FR7/assets/images/68769e05569fb_BIZ 100 2004.jpg', 25291, 5623.00, 'Não está em dias e Transferi\r\nAtraso de R$1000 mas sai em dias\r\nGasto R$103 oficina + R$20 lavagem', '2004', 'VERMELHA', 'GASOLINA', 'NAO VENDIDO', '2025-08-13', 'HXZ6268', 6899.00, '2025-08-13'),
(84, 'CG 125 FAN KS 2012', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/68769fdd9ca25_FAN 125 2012.jpg', 28117, 7000.00, 'Em dias e Transferi\r\nMoto de garagem!\r\n', '2012', 'PRETA', 'GASOLINA', 'NAO VENDIDO', '2025-08-13', 'OIM0351', 10500.00, '2025-08-13'),
(85, 'CG 125 FAN KS 2012/2013', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/687fdf2882125_Fan 125 ks 12 e 13.jpg', 94412, 7000.00, 'Em dias e Transferi', '2012', 'PRETA', 'GASOLINA', 'NAO VENDIDO', '2025-08-13', 'OIA3209', 10500.00, '2025-08-13'),
(86, 'CG 125 FAN KS 2012/13', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/687fd91845e63_FAN 125 2012 E 2013.jpg', 69580, 7500.00, 'Em dias e Transferi\r\nPlaca Mercosul\r\nGasto R$500 Motor + R$370 Oficina + R$20 Lavagem + R$60 Papel', '2012', 'PRETA', 'GASOLINA', 'NAO VENDIDO', '2025-08-13', 'ORR0C79', 9500.00, '2025-08-13'),
(87, 'CG 125 TITAN 1999/20', 'moto', 'HONDA', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/687fdb6190545_1999.jpg', 0, 4000.00, 'Pego em uma divida \r\nBacora', '1999', 'VERMELHA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'hwm6488', 6000.00, '2025-08-13'),
(88, 'BIZ 125 EX FLEX 2014', 'moto', 'HONDA', 'CUB', 'https://fr7.codesky.com.br/FR7/assets/images/68821660e92b9_biz 125 ex 2014.jpeg', 47633, 11400.00, 'Em dias e Transferi\r\nPlaca Mercosul, partida e pedal.\r\nTroca feita como o Arão pela há Start 160 2020', '2014', 'PRETA', 'GASOLINA', 'VENDIDO', '2025-08-13', 'OSA9F87', 17100.00, '2025-08-13'),
(89, 'SHINERAY 50Q', 'moto', 'SHINERAY', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/688919df3bdb1_Jt 50.jpg', 11235, 4000.00, 'Em dias e Transferi', '2022', 'Vermelha', 'GASOLINA', 'VENDIDO', '2025-08-13', 'SAQ1E60', 6000.00, '2025-08-13'),
(90, 'C100 BIZ ES 2001', 'moto', 'Honda', 'CUB', NULL, 0, 3300.00, 'Bacora\r\nMoto com dute e transferência ', '2001', 'AZUL', 'GASOLINA', 'VENDIDO', '2025-08-13', 'HWJ4496', 4950.00, '2025-08-13'),
(92, 'POP 110I 2022', 'moto', 'Honda', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/68910078df3da_POP 2022.jpg', 21360, 10000.00, 'Em dias e Transferi \r\nPlaca Mercosul\r\nNada para fazer na moto ', '2022', 'PRETA', 'GASOLINA', 'NAO VENDIDO', '2025-08-13', 'SBV2J20', 13000.00, '2025-08-13'),
(93, 'POP100 2014', 'moto', 'Honda', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/689101e3e5d62_POP 100 2014.jpg', 58700, 4520.00, 'Está atrasada, tem dut e transferência\r\nPode ser vendida do jeito que está\r\nGasto R$500 Oficina + R$20 Lavagem', '2014', 'VERMELHA', 'GASOLINA', 'NAO VENDIDO', '2025-08-13', 'ORY7617', 6500.00, '2025-08-13'),
(94, 'XRE 190 2025', 'moto', 'Honda', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/689102e6bb4dc_XRE 190 2025.jpg', 0, 28990.00, 'Moto 0 km\r\nEm dias e Transferi', '2025', 'Vermelha', 'FLEX', 'NAO VENDIDO', '2025-08-13', 'TIJ7I65', 32499.00, '2025-08-13'),
(95, 'XRE 190 2025 PLACA FINAL 48', 'moto', 'Honda', 'street', 'https://fr7.codesky.com.br/FR7/assets/images/6891034e54b50_XRE 190 2025.jpg', 0, 28990.00, 'MOTO 0 KM\r\nEm dias e Transferi ', '2025', 'Vermelha', 'GASOLINA', 'VENDIDO', '2025-08-13', 'TII2J48', 43485.00, '2025-08-13');

--
-- Acionadores `veiculo`
--
DELIMITER $$
CREATE TRIGGER `trg_delete_veiculo` AFTER DELETE ON `veiculo` FOR EACH ROW BEGIN
    
    DELETE FROM codesk96_mastermx.dealearships_veiculos_fotos WHERE veiculo_id = OLD.id;
    DELETE FROM codesk96_mastermx.dealearships_veiculos WHERE id = OLD.id;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_insert_veiculo` AFTER INSERT ON `veiculo` FOR EACH ROW BEGIN
    
    IF NEW.status = 'NAO VENDIDO' THEN
        
        INSERT INTO codesk96_mastermx.dealearships_veiculos (
            id, modelo, marca, ano, valor, km, cor, situacao, dealership_id, tag_id,
            tipo, categoria, combustivel, origem
        ) VALUES (
            NEW.id, NEW.modelo, NEW.marca, NEW.ano, NEW.valor_venda, NEW.km, NEW.cor,
            'nao vendida', 1, 0, NEW.tipo, NEW.categoria, NEW.combustivel, 'mygestor'
        );
        
        
        IF NEW.foto IS NOT NULL AND NEW.foto != '' THEN
            INSERT INTO codesk96_mastermx.dealearships_veiculos_fotos (
                veiculo_id, url_foto
            ) VALUES (
                NEW.id, NEW.foto
            );
        END IF;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_update_veiculo` AFTER UPDATE ON `veiculo` FOR EACH ROW BEGIN
    
    IF NEW.status = 'NAO VENDIDO' AND OLD.status != 'NAO VENDIDO' THEN
        
        INSERT INTO codesk96_mastermx.dealearships_veiculos (
            id, modelo, marca, ano, valor, km, cor, situacao, dealership_id, tag_id,
            tipo, categoria, combustivel, origem
        ) VALUES (
            NEW.id, NEW.modelo, NEW.marca, NEW.ano, NEW.valor_venda, NEW.km, NEW.cor,
            'nao vendida', 1, 0, NEW.tipo, NEW.categoria, NEW.combustivel, 'mygestor'
        );
        
        
        IF NEW.foto IS NOT NULL AND NEW.foto != '' THEN
            INSERT INTO codesk96_mastermx.dealearships_veiculos_fotos (
                veiculo_id, url_foto
            ) VALUES (
                NEW.id, NEW.foto
            );
        END IF;
    END IF;
    
    
    IF NEW.status = 'VENDIDO' AND OLD.status = 'NAO VENDIDO' THEN
        
        DELETE FROM codesk96_mastermx.dealearships_veiculos_fotos WHERE veiculo_id = NEW.id;
        DELETE FROM codesk96_mastermx.dealearships_veiculos WHERE id = NEW.id;
    END IF;
    
    
    IF NEW.status = 'NAO VENDIDO' AND OLD.status = 'NAO VENDIDO' THEN
        
        UPDATE codesk96_mastermx.dealearships_veiculos 
        SET 
            modelo = NEW.modelo,
            marca = NEW.marca,
            ano = NEW.ano,
            valor = NEW.valor_venda,
            km = NEW.km,
            cor = NEW.cor,
            tipo = NEW.tipo,
            categoria = NEW.categoria,
            combustivel = NEW.combustivel
        WHERE id = NEW.id;
        
        
        IF NEW.foto != OLD.foto THEN
            
            DELETE FROM codesk96_mastermx.dealearships_veiculos_fotos WHERE veiculo_id = NEW.id;
            
            
            IF NEW.foto IS NOT NULL AND NEW.foto != '' THEN
                INSERT INTO codesk96_mastermx.dealearships_veiculos_fotos (
                    veiculo_id, url_foto
                ) VALUES (
                    NEW.id, NEW.foto
                );
            END IF;
        END IF;
    END IF;
END
$$
DELIMITER ;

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
  `principal` tinyint(1) DEFAULT '0' COMMENT '1 = foto principal, 0 = foto secundÃ¡ria',
  `data_upload` datetime DEFAULT CURRENT_TIMESTAMP,
  `ativo` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Tabela para armazenar fotos dos veÃ­culos';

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
(1, '2025-02-20', 13, 1, 28, 1, 8000.00, '', ''),
(2, '2025-03-07', 11, 2, 28, 2, 7000.00, 'Já é a 2 moto que ela compra aqui na loja.', ''),
(4, '2025-03-12', 15, 5, 28, 4, 8500.00, 'FOI UMA TROCA NA START 150 2015, COM UMA TORNA DE R$ 4.500,00 PARA O CLIENTE.', ''),
(5, '2025-02-21', 10, 6, 28, 5, 9000.00, 'ELA FOI VENDIDA COM DÉBITOS DE LICENCIAMENTO E MULTA, CLIENTE ESTÁ CIENTE DESSES DÉBITOS.', ''),
(32, '2025-03-18', 30, 8, 26, 32, 8200.00, 'Parte do pagamento à dinheiro e o restante via pix; o comprador foi o Laécio e a moto foi transferida para o seu irmão Elias.', ''),
(33, '2025-03-19', 16, 9, 28, 33, 24000.00, 'Foi trocado por uma FAN 160 2022/2023 por R$ 19000 e uma torna de R$ 5000', ''),
(35, '2025-04-08', 31, 11, 26, 35, 10000.00, '', ''),
(36, '2025-04-05', 18, 12, 27, 36, 14700.00, '', ''),
(38, '2025-04-15', 35, 19, 28, 38, 10000.00, '', ''),
(39, '2025-04-10', 34, 21, 28, 39, 8200.00, '', ''),
(40, '2025-04-14', 32, 22, 28, 40, 15200.00, '', ''),
(41, '2025-04-16', 22, 23, 28, 41, 8900.00, '', ''),
(43, '2025-04-25', 17, 24, 26, 43, 15000.00, '', ''),
(44, '2025-04-20', 39, 100001, 28, 44, 7300.00, '', ''),
(46, '2025-04-22', 36, 100005, 28, 46, 4500.00, '', ''),
(47, '2025-05-03', 44, 100006, 28, 47, 13800.00, 'FOI FEITO A TROCA EM OUTRA BROS 150 2010 PRETA', ''),
(48, '2025-05-06', 43, 100007, 28, 48, 15500.00, '', ''),
(49, '2025-05-07', 21, 100009, 26, 49, 13500.00, '', ''),
(50, '2025-05-07', 20, 100010, 28, 50, 20000.00, 'FOI FEITO UMA TROCA EM UMA FAN 160 2015', ''),
(51, '2025-05-07', 12, 100011, 28, 51, 5389.00, '', ''),
(53, '2025-06-06', 52, 25, 28, 53, 8000.00, '', ''),
(56, '2025-05-28', 64, 26, 28, 56, 15000.00, 'Foi feito uma troca em uma FAN 125 2014 por R$ 9.000,00', ''),
(57, '2025-05-15', 37, 100003, 28, 57, 8500.00, '', ''),
(58, '2025-06-01', 38, 28, 28, 58, 7000.00, '', ''),
(59, '2025-05-26', 42, 29, 28, 59, 5600.00, '', ''),
(60, '2025-05-01', 22, 30, 28, 60, 6500.00, '', ''),
(61, '2025-05-22', 48, 31, 28, 61, 11500.00, '', ''),
(62, '2025-05-22', 48, 31, 28, 62, 11500.00, '', ''),
(63, '2025-05-03', 47, 32, 28, 63, 12800.00, '', ''),
(64, '2025-06-04', 45, 33, 28, 64, 12800.00, '', ''),
(65, '2025-06-19', 66, 34, 28, 65, 8500.00, '', ''),
(66, '2025-06-16', 63, 8, 28, 66, 9200.00, '', ''),
(67, '2025-06-01', 62, 28, 28, 67, 11200.00, '', ''),
(68, '2025-06-02', 61, 35, 26, 68, 10000.00, '', ''),
(69, '2025-06-14', 59, 36, 28, 69, 13500.00, 'FOI FEITO UMA TROCA DA FAN 160 2023', ''),
(70, '2025-06-16', 57, 37, 26, 70, 9300.00, '', ''),
(71, '2025-06-17', 49, 38, 28, 71, 9000.00, '', ''),
(72, '2025-06-05', 23, 39, 28, 72, 11500.00, 'FOI FEITO UMA TROCA POR A BROS 125', ''),
(73, '2025-06-20', 67, 40, 28, 73, 15500.00, '', ''),
(74, '2025-06-02', 60, 41, 28, 74, 12800.00, '', ''),
(75, '2025-06-28', 80, 42, 28, 75, 28000.00, '', ''),
(76, '2025-07-02', 70, 31, 28, 76, 14000.00, 'FOI FEITO A TROCA DA POP 2020', ''),
(77, '2025-06-07', 68, 43, 28, 77, 26000.00, '', ''),
(78, '2025-06-24', 65, 44, 28, 78, 4500.00, '', ''),
(79, '2025-07-01', 77, 45, 28, 79, 27000.00, '', ''),
(80, '2025-07-12', 76, 46, 28, 80, 24000.00, 'FOI FEITO UMA TROCANO CARRO GOL 1.0 ANO DE 2012', ''),
(81, '2025-07-14', 75, 47, 28, 81, 24000.00, 'FOI FEITO UMA TROCA NUMA CINQUENTINHA', ''),
(82, '2025-07-02', 69, 48, 28, 82, 7800.00, '', ''),
(83, '2025-07-05', 55, 49, 28, 83, 3300.00, 'FOI FEITO UMA TROCA NUMA BIZ 100 2005', ''),
(84, '2025-07-14', 81, 50, 28, 84, 12000.00, '', ''),
(85, '2025-07-17', 82, 51, 28, 85, 10500.00, '', ''),
(86, '2025-07-18', 56, 52, 28, 86, 14800.00, 'FOI FEITO UMA TROCA NUMA BIZ 125 ANO 2014', ''),
(87, '2025-07-21', 89, 53, 26, 87, 6500.00, '', ''),
(88, '2025-07-28', 90, 54, 28, 88, 4300.00, '', ''),
(89, '2025-08-05', 95, 55, 28, 89, 30000.00, '', ''),
(90, '2025-08-01', 88, 56, 26, 90, 12800.00, '', ''),
(91, '2025-07-31', 87, 57, 28, 91, 3500.00, '', ''),
(92, '2025-08-01', 79, 58, 28, 92, 12500.00, '', ''),
(93, '2025-07-31', 58, 17, 28, 93, 13800.00, '', '');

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
  ADD KEY `id_endereco` (`id_endereco`),
  ADD KEY `id_endereco_2` (`id_endereco`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `boss`
--
ALTER TABLE `boss`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `cartao`
--
ALTER TABLE `cartao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100012;

--
-- AUTO_INCREMENT de tabela `configuracoes_sistema`
--
ALTER TABLE `configuracoes_sistema`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `endereco`
--
ALTER TABLE `endereco`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de tabela `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `financiamento`
--
ALTER TABLE `financiamento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT de tabela `mensagens`
--
ALTER TABLE `mensagens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `metas`
--
ALTER TABLE `metas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `objective`
--
ALTER TABLE `objective`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT de tabela `tarefas`
--
ALTER TABLE `tarefas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de tabela `veiculo`
--
ALTER TABLE `veiculo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT de tabela `veiculo_foto`
--
ALTER TABLE `veiculo_foto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT de tabela `vendas`
--
ALTER TABLE `vendas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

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
