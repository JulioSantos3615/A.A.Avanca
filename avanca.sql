
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Banco de dados: `avanca`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `admin`
--

CREATE TABLE `admin` (
  `IdAdmin` int(11) NOT NULL,
  `NomeA` varchar(200) NOT NULL,
  `IdUtilizador` int(11) NOT NULL,
  `CodAcesso` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `admin`
--

INSERT INTO `admin` (`IdAdmin`, `NomeA`, `IdUtilizador`, `CodAcesso`) VALUES
(1, 'Administrador', 2, '87654321');

-- --------------------------------------------------------

--
-- Estrutura da tabela `equipa`
--

CREATE TABLE `equipa` (
  `IdEquipa` int(11) NOT NULL,
  `NomeEq` varchar(50) NOT NULL,
  `Escalao` varchar(50) NOT NULL,
  `Descricao` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `equipa`
--

INSERT INTO `equipa` (`IdEquipa`, `NomeEq`, `Escalao`, `Descricao`) VALUES
(1, 'Avanca', 'Infantis B', '12-13 anos'),
(3, 'Avanca', 'Infantis A', '13-14 anos');

-- --------------------------------------------------------

--
-- Estrutura da tabela `imagem`
--

CREATE TABLE `imagem` (
  `IdImagem` varchar(50) NOT NULL,
  `TipoImg` varchar(40) NOT NULL,
  `ConteudoImg` longblob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `jogador`
--

CREATE TABLE `jogador` (
  `IdJogador` int(11) NOT NULL,
  `DataNasc` date DEFAULT NULL,
  `DataIngresso` date NOT NULL DEFAULT current_timestamp(),
  `NomeC` varchar(50) NOT NULL,
  `NomeJog` varchar(200) NOT NULL,
  `NumeroC` int(11) NOT NULL,
  `IdImagemJog` varchar(50) DEFAULT NULL,
  `IdUtilizador` int(11) DEFAULT NULL,
  `CodAcesso` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `jogador`
--

INSERT INTO `jogador` (`IdJogador`, `DataNasc`, `DataIngresso`, `NomeC`, `NomeJog`, `NumeroC`, `IdImagemJog`, `IdUtilizador`, `CodAcesso`) VALUES
(1, '1983-03-07', '2022-01-01', 'NomeC4', 'NomeJog4', 4, NULL, 3, '4321'),
(2, NULL, '2022-01-01', 'NomeC5', 'NomeJog5', 5, NULL, NULL, 'Acesso5'),
(3, '1970-01-01', '2022-09-01', 'NomeC6', 'NomeJog6', 6, NULL, NULL, 'Acesso6'),
(4, NULL, '2022-01-01', 'NomeC7', 'NomeJog7', 7, NULL, NULL, 'Acesso7'),
(5, NULL, '2022-01-01', 'NomeC8', 'NomeJog8', 8, NULL, NULL, 'Acesso8'),
(6, NULL, '2022-01-01', 'NomeC9', 'NomeJog9', 9, NULL, NULL, 'Acesso9'),
(7, NULL, '2022-01-01', 'NomeC10', 'NomeJog10', 10, NULL, NULL, 'Acesso10'),
(8, NULL, '2022-01-01', 'NomeC11', 'NomeJog11', 11, NULL, NULL, 'Acesso11'),
(9, NULL, '2022-01-01', 'NomeC12', 'NomeJog12', 12, NULL, NULL, 'Acesso12'),
(10, NULL, '2022-01-01', 'NomeC13', 'NomeJog13', 13, NULL, NULL, 'Acesso13'),
(11, NULL, '2022-01-01', 'NomeC14', 'NomeJog14', 14, NULL, NULL, 'Acesso14'),
(12, NULL, '2022-01-01', 'NomeC15', 'NomeJog15', 15, NULL, NULL, 'Acesso15'),
(13, NULL, '2022-01-01', 'NomeC16', 'NomeJog16', 16, NULL, NULL, 'Acesso16');

-- --------------------------------------------------------

--
-- Estrutura da tabela `jogadorequipa`
--

CREATE TABLE `jogadorequipa` (
  `IdJogador` int(11) NOT NULL,
  `IdEquipa` int(11) NOT NULL,
  `Atividade` varchar(20) NOT NULL,
  `CodigoPos` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `jogadorequipa`
--

INSERT INTO `jogadorequipa` (`IdJogador`, `IdEquipa`, `Atividade`, `CodigoPos`) VALUES
(1, 1, 'titular', 'AE'),
(2, 1, 'titular', 'GR'),
(3, 1, 'titular', 'MDF'),
(4, 1, 'banco', 'MC'),
(5, 1, 'banco', 'MC'),
(6, 1, 'titular', 'DCE'),
(7, 1, 'titular', 'AC'),
(8, 1, 'titular', 'MCD'),
(9, 1, 'titular', 'DE'),
(10, 1, 'titular', 'MCE'),
(11, 1, 'titular', 'DD'),
(12, 1, 'titular', 'DCD'),
(13, 1, 'titular', 'AD');

-- --------------------------------------------------------

--
-- Estrutura da tabela `mensalidade`
--

CREATE TABLE `mensalidade` (
  `Id` int(11) NOT NULL,
  `IdJogador` int(11) NOT NULL,
  `Mes` int(11) NOT NULL,
  `Ano` int(11) NOT NULL,
  `PrecoM` float NOT NULL DEFAULT 20
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `posicao`
--

CREATE TABLE `posicao` (
  `CodigoPos` varchar(5) NOT NULL,
  `NomePos` varchar(50) NOT NULL,
  `X` float NOT NULL,
  `Y` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `posicao`
--

INSERT INTO `posicao` (`CodigoPos`, `NomePos`, `X`, `Y`) VALUES
('AC', 'Avançado Centro', 50, 20),
('ACD', 'Avançado Centro Direito', 62.5, 22),
('ACE', 'Avançado Centro Esquerdo', 37.5, 22),
('AD', 'Avançado Direito', 79.5, 30),
('AE', 'Avançado Esquerdo', 20.5, 30),
('DC', 'Defesa Central', 50, 74),
('DCD', 'Defesa Central Direito', 62.5, 74),
('DCE', 'Defesa Central Esquerdo', 37.5, 74),
('DD', 'Defesa/Lateral Direito', 79.5, 68),
('DE', 'Defesa/Lateral Esquerdo', 20.5, 68),
('GR', 'Guarda Redes', 50, 88),
('MC', 'Médio Centro', 50, 50),
('MCD', 'Médio Centro Direito', 62.5, 50),
('MCE', 'Médio Centro Esquerdo', 37.5, 50),
('MD', 'Médio Direito', 79.5, 48),
('MDF', 'Médio Centro Defensivo', 50, 60),
('MDFD', 'Médio Defensivo Direito', 62.5, 60),
('MDFE', 'Médio Defensivo Esquerdo', 37.5, 60),
('ME', 'Médio Esquerdo', 20.5, 48),
('MO', 'Médio Ofensivo', 50, 40),
('MOD', 'Médio Ofensivo Direito', 62.5, 36),
('MOE', 'Médio Ofensivo Esquerdo', 37.5, 36),
('SA', 'Segundo Avançado', 50, 30);

-- --------------------------------------------------------

--
-- Estrutura da tabela `salario`
--

CREATE TABLE `salario` (
  `Id` int(11) NOT NULL,
  `IdTreinador` int(11) NOT NULL,
  `Mes` varchar(20) NOT NULL,
  `Ano` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `treinador`
--

CREATE TABLE `treinador` (
  `IdTreinador` int(11) NOT NULL,
  `DataNasc` date DEFAULT NULL,
  `NomeTre` varchar(200) NOT NULL,
  `DataIngresso` date NOT NULL DEFAULT current_timestamp(),
  `IdImagemTre` varchar(50) DEFAULT NULL,
  `IdUtilizador` int(11) DEFAULT NULL,
  `CodAcesso` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `treinador`
--

INSERT INTO `treinador` (`IdTreinador`, `DataNasc`, `NomeTre`, `DataIngresso`, `IdImagemTre`, `IdUtilizador`, `CodAcesso`) VALUES
(1, '2000-12-23', 'NomeTre', '2026-12-23', NULL, 3, '1234');

-- --------------------------------------------------------

--
-- Estrutura da tabela `treinadorequipa`
--

CREATE TABLE `treinadorequipa` (
  `IdTreinador` int(11) NOT NULL,
  `IdEquipa` int(11) NOT NULL,
  `Cargo` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `utilizador`
--

CREATE TABLE `utilizador` (
  `Id` int(11) NOT NULL,
  `Nome` varchar(50) NOT NULL,
  `Email` varchar(150) DEFAULT NULL,
  `Senha` varchar(100) NOT NULL,
  `Registo` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `utilizador`
--

INSERT INTO `utilizador` (`Id`, `Nome`, `Email`, `Senha`, `Registo`) VALUES
(1, 'Utilizador', 'utilizador@gmail.com', '25d55ad283aa400af464c76d713c07ad', '2026-12-23 12:07:49'),
(2, 'Administrador', 'administrador@gmail.com', '25d55ad283aa400af464c76d713c07ad', '2026-12-23 12:08:30'),
(3, 'UtilizadorPolivalente', 'utilizadorpolivalente@gmail.com', '25d55ad283aa400af464c76d713c07ad', '2026-12-23 13:01:31');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`IdAdmin`),
  ADD KEY `IdUtilizador` (`IdUtilizador`);

--
-- Índices para tabela `equipa`
--
ALTER TABLE `equipa`
  ADD PRIMARY KEY (`IdEquipa`);

--
-- Índices para tabela `imagem`
--
ALTER TABLE `imagem`
  ADD PRIMARY KEY (`IdImagem`);

--
-- Índices para tabela `jogador`
--
ALTER TABLE `jogador`
  ADD PRIMARY KEY (`IdJogador`),
  ADD KEY `IdUtilizador` (`IdUtilizador`),
  ADD KEY `IdImagemJog` (`IdImagemJog`);

--
-- Índices para tabela `jogadorequipa`
--
ALTER TABLE `jogadorequipa`
  ADD PRIMARY KEY (`IdJogador`,`IdEquipa`),
  ADD KEY `IdEquipa` (`IdEquipa`),
  ADD KEY `CodigoPos` (`CodigoPos`);

--
-- Índices para tabela `mensalidade`
--
ALTER TABLE `mensalidade`
  ADD PRIMARY KEY (`Id`);

--
-- Índices para tabela `posicao`
--
ALTER TABLE `posicao`
  ADD PRIMARY KEY (`CodigoPos`);

--
-- Índices para tabela `salario`
--
ALTER TABLE `salario`
  ADD PRIMARY KEY (`Id`);

--
-- Índices para tabela `treinador`
--
ALTER TABLE `treinador`
  ADD PRIMARY KEY (`IdTreinador`),
  ADD KEY `IdUtilizador` (`IdUtilizador`),
  ADD KEY `IdImagemTre` (`IdImagemTre`);

--
-- Índices para tabela `treinadorequipa`
--
ALTER TABLE `treinadorequipa`
  ADD PRIMARY KEY (`IdTreinador`),
  ADD KEY `IdEquipa` (`IdEquipa`);

--
-- Índices para tabela `utilizador`
--
ALTER TABLE `utilizador`
  ADD PRIMARY KEY (`Id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `admin`
--
ALTER TABLE `admin`
  MODIFY `IdAdmin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `equipa`
--
ALTER TABLE `equipa`
  MODIFY `IdEquipa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `jogador`
--
ALTER TABLE `jogador`
  MODIFY `IdJogador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `mensalidade`
--
ALTER TABLE `mensalidade`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `salario`
--
ALTER TABLE `salario`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `treinador`
--
ALTER TABLE `treinador`
  MODIFY `IdTreinador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `utilizador`
--
ALTER TABLE `utilizador`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `admin_ibfk_1` FOREIGN KEY (`IdUtilizador`) REFERENCES `utilizador` (`Id`);

--
-- Limitadores para a tabela `jogador`
--
ALTER TABLE `jogador`
  ADD CONSTRAINT `jogador_ibfk_1` FOREIGN KEY (`IdUtilizador`) REFERENCES `utilizador` (`Id`),
  ADD CONSTRAINT `jogador_ibfk_2` FOREIGN KEY (`IdImagemJog`) REFERENCES `imagem` (`IdImagem`);

--
-- Limitadores para a tabela `jogadorequipa`
--
ALTER TABLE `jogadorequipa`
  ADD CONSTRAINT `jogadorequipa_ibfk_1` FOREIGN KEY (`IdEquipa`) REFERENCES `equipa` (`IdEquipa`),
  ADD CONSTRAINT `jogadorequipa_ibfk_2` FOREIGN KEY (`IdJogador`) REFERENCES `jogador` (`IdJogador`),
  ADD CONSTRAINT `jogadorequipa_ibfk_3` FOREIGN KEY (`CodigoPos`) REFERENCES `posicao` (`CodigoPos`);

--
-- Limitadores para a tabela `treinador`
--
ALTER TABLE `treinador`
  ADD CONSTRAINT `treinador_ibfk_1` FOREIGN KEY (`IdUtilizador`) REFERENCES `utilizador` (`Id`),
  ADD CONSTRAINT `treinador_ibfk_2` FOREIGN KEY (`IdImagemTre`) REFERENCES `imagem` (`IdImagem`);

--
-- Limitadores para a tabela `treinadorequipa`
--
ALTER TABLE `treinadorequipa`
  ADD CONSTRAINT `treinadorequipa_ibfk_1` FOREIGN KEY (`IdEquipa`) REFERENCES `equipa` (`IdEquipa`),
  ADD CONSTRAINT `treinadorequipa_ibfk_2` FOREIGN KEY (`IdTreinador`) REFERENCES `treinador` (`IdTreinador`);
COMMIT;

