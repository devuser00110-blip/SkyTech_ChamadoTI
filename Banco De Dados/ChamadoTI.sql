-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Tempo de geração: 31/12/2026 às 05:53
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `ChamadoTI`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `categoria`
--

CREATE TABLE `categoria` (
  `id_pk` bigint(20) NOT NULL,
  `nome` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `categoria`
--

INSERT INTO `categoria` (`id_pk`, `nome`) VALUES
(5, 'Acesso'),
(1, 'Hardware'),
(3, 'Infraestrutura'),
(4, 'Login'),
(2, 'Software');

-- --------------------------------------------------------

--
-- Estrutura para tabela `chamado`
--

CREATE TABLE `chamado` (
  `id_pk` bigint(20) NOT NULL,
  `usuario_fk` bigint(20) NOT NULL,
  `setor_fk` int(11) DEFAULT NULL,
  `tecnico_fk` bigint(20) DEFAULT NULL,
  `categoria_fk` bigint(20) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descricao` text NOT NULL,
  `prioridade` varchar(20) NOT NULL DEFAULT 'media',
  `status` varchar(20) NOT NULL DEFAULT 'aberto',
  `data_abertura` datetime NOT NULL DEFAULT current_timestamp(),
  `data_fechamento` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `chamado`
--

INSERT INTO `chamado` (`id_pk`, `usuario_fk`, `setor_fk`, `tecnico_fk`, `categoria_fk`, `titulo`, `descricao`, `prioridade`, `status`, `data_abertura`, `data_fechamento`) VALUES
(4, 5, NULL, 7, 1, 'teclado', 'preciso trocar o teclado urgentemente...', 'alta', 'resolvido', '2026-11-02 17:09:24', '2026-11-12 09:09:49'),
(5, 9, NULL, 7, 5, 'sem acesso', 'Estou sem acesso ao meu sistema', 'alta', 'resolvido', '2026-11-12 10:41:52', '2026-11-12 10:43:20'),
(6, 9, NULL, 7, 1, 'Mouse', 'Boa tarde, preciso de um mouse novo pois o meu esta com problemas!', 'baixa', 'fechado', '2026-11-12 14:45:41', '2026-11-12 14:50:33'),
(7, 9, NULL, 7, 2, 'Sistema', 'Meu sistema está extremamente lento...', 'alta', 'resolvido', '2026-11-12 14:49:40', '2026-11-12 14:50:37'),
(8, 9, NULL, 7, 3, 'problema de rede', 'Problema de conexão com a rede', 'media', 'resolvido', '2026-11-12 14:56:25', '2026-11-29 21:23:07'),
(9, 10, 2, 7, 4, 'Sem acesso ao sistema', 'Bom dia, estou sem acesso ao sistema, acredito que eu tenha perdido  o meu login.', 'alta', 'resolvido', '2026-11-29 21:18:16', '2026-11-29 21:23:02'),
(10, 10, 5, 7, 3, 'redes', 'preciso de auxilio', 'alta', 'resolvido', '2026-12-02 20:00:09', '2026-12-03 20:14:01'),
(11, 10, 2, 7, 1, 'Sistema', 'sem acesso', 'alta', 'resolvido', '2026-12-03 20:29:14', '2026-12-03 20:30:39'),
(12, 10, 2, 7, 3, 'Sistema', 'oii tecnico :)', 'media', 'resolvido', '2026-12-03 20:42:21', '2026-12-03 20:43:23'),
(13, 10, 4, 7, 4, 'Sistema', 'preciso de acesso', 'alta', 'resolvido', '2026-12-03 20:48:52', '2026-12-03 20:50:30'),
(14, 10, 5, 7, 1, 'teclado', 'Teclado bloqueado', 'media', 'resolvido', '2026-12-03 20:57:07', '2026-12-03 20:58:51');

-- --------------------------------------------------------

--
-- Estrutura para tabela `comentario`
--

CREATE TABLE `comentario` (
  `id_pk` bigint(20) NOT NULL,
  `chamado_fk` bigint(20) NOT NULL,
  `usuario_fk` bigint(20) NOT NULL,
  `mensagem` text NOT NULL,
  `data` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `comentario`
--

INSERT INTO `comentario` (`id_pk`, `chamado_fk`, `usuario_fk`, `mensagem`, `data`) VALUES
(4, 4, 7, 'Problema resolvido!', '2026-11-12 09:09:32'),
(5, 5, 7, 'Problema resolvido', '2026-11-12 10:42:59'),
(6, 9, 7, 'Seu acesso está estabelecido novamente!!', '2026-11-29 21:22:48'),
(7, 11, 7, 'acesso liberado', '2026-12-03 20:30:23'),
(8, 13, 7, 'acesso concedido', '2026-12-03 20:50:18');

-- --------------------------------------------------------

--
-- Estrutura para tabela `setor`
--

CREATE TABLE `setor` (
  `id_pk` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `setor`
--

INSERT INTO `setor` (`id_pk`, `nome`) VALUES
(2, 'Administrativo'),
(5, 'Comercial'),
(3, 'Financeiro'),
(4, 'Recursos Humanos'),
(1, 'TI');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuario`
--

CREATE TABLE `usuario` (
  `id_pk` bigint(20) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo` varchar(20) NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `trocar_senha` tinyint(1) NOT NULL DEFAULT 0,
  `senha_solicitada_em` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuario`
--

INSERT INTO `usuario` (`id_pk`, `nome`, `email`, `senha`, `tipo`, `ativo`, `trocar_senha`, `senha_solicitada_em`) VALUES
(5, 'Kenya', 'Kenya@gmail.com', '$2y$10$zyEDRt1ryvVfGNSQr..x5eAXWFbLyNb77GsOXguamYVZLbk1Ts1Ya', 'usuario', 1, 0, NULL),
(6, 'Murilo M', 'adm01@gmail.com', '$2y$10$ryhfd43DH9BS36P7nrZn5.ahFnlNnlyb7AZma5KfLhkNem6dV1KcG', 'administrador', 1, 0, NULL),
(7, 'Rock M', 'tecnico001@gmail.com', '$2y$10$52b.YfVCbMv7mmKYHVrCMOYr5zHYXfPyeMsY9qCdIS0NOA7g5mYsC', 'tecnico', 1, 0, NULL),
(8, 'James H', 'usuario@gmail.com', '$2y$10$njlSsjsLkib.H9QUagMNzuoyL6lRNX5k1sNodzwSmVdKtT.WJB8M6', 'usuario', 1, 0, NULL),
(9, 'chaves', 'chaves@gmail.com', '$2y$10$RUnSFef0JbH/7IR0QAYNdO7cDOpsHne4VKDQD/Ql4LCkOE8GtpnkO', 'usuario', 1, 1, NULL),
(10, 'Kenya', 'Kenya002@gmail.com', '$2y$10$Euoq0wgnN8YPOOrGPpiWq.7NqTn9nkqGPPPjGSEEP40Eu49J1mqXC', 'usuario', 1, 0, '2026-11-29 21:28:58');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`id_pk`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices de tabela `chamado`
--
ALTER TABLE `chamado`
  ADD PRIMARY KEY (`id_pk`),
  ADD KEY `fk_chamado_usuario` (`usuario_fk`),
  ADD KEY `fk_chamado_tecnico` (`tecnico_fk`),
  ADD KEY `fk_chamado_categoria` (`categoria_fk`),
  ADD KEY `fk_chamado_setor` (`setor_fk`);

--
-- Índices de tabela `comentario`
--
ALTER TABLE `comentario`
  ADD PRIMARY KEY (`id_pk`),
  ADD KEY `fk_comentario_chamado` (`chamado_fk`),
  ADD KEY `fk_comentario_usuario` (`usuario_fk`);

--
-- Índices de tabela `setor`
--
ALTER TABLE `setor`
  ADD PRIMARY KEY (`id_pk`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices de tabela `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_pk`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `email_2` (`email`),
  ADD UNIQUE KEY `email_3` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `categoria`
--
ALTER TABLE `categoria`
  MODIFY `id_pk` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `chamado`
--
ALTER TABLE `chamado`
  MODIFY `id_pk` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `comentario`
--
ALTER TABLE `comentario`
  MODIFY `id_pk` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `setor`
--
ALTER TABLE `setor`
  MODIFY `id_pk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_pk` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `chamado`
--
ALTER TABLE `chamado`
  ADD CONSTRAINT `fk_chamado_categoria` FOREIGN KEY (`categoria_fk`) REFERENCES `categoria` (`id_pk`),
  ADD CONSTRAINT `fk_chamado_setor` FOREIGN KEY (`setor_fk`) REFERENCES `setor` (`id_pk`),
  ADD CONSTRAINT `fk_chamado_tecnico` FOREIGN KEY (`tecnico_fk`) REFERENCES `usuario` (`id_pk`),
  ADD CONSTRAINT `fk_chamado_usuario` FOREIGN KEY (`usuario_fk`) REFERENCES `usuario` (`id_pk`);

--
-- Restrições para tabelas `comentario`
--
ALTER TABLE `comentario`
  ADD CONSTRAINT `fk_comentario_chamado` FOREIGN KEY (`chamado_fk`) REFERENCES `chamado` (`id_pk`),
  ADD CONSTRAINT `fk_comentario_usuario` FOREIGN KEY (`usuario_fk`) REFERENCES `usuario` (`id_pk`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
