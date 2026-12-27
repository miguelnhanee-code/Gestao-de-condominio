-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2026 at 10:35 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gestaocondominio`
--

-- --------------------------------------------------------

--
-- Table structure for table `arrendamento`
--

CREATE TABLE `arrendamento` (
  `idArrendamento` int(11) NOT NULL,
  `idUtilizador` int(11) NOT NULL,
  `idResidencia` int(11) NOT NULL,
  `data_arrendamento` date NOT NULL,
  `estado` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `arrendamento`
--

INSERT INTO `arrendamento` (`idArrendamento`, `idUtilizador`, `idResidencia`, `data_arrendamento`, `estado`) VALUES
(8, 22, 2, '2026-12-27', 'Ativo');

-- --------------------------------------------------------

--
-- Table structure for table `dependente`
--

CREATE TABLE `dependente` (
  `idDependente` int(11) NOT NULL,
  `idUtilizador` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `parentesco` varchar(50) NOT NULL,
  `numero_bi` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `factura`
--

CREATE TABLE `factura` (
  `idFactura` int(11) NOT NULL,
  `idArrendamento` int(11) NOT NULL,
  `idLeituraAgua` int(11) DEFAULT NULL,
  `mes_referencia` varchar(20) NOT NULL,
  `data_vencimento` date NOT NULL,
  `tipo` varchar(30) NOT NULL,
  `data_emissao` date NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `estado` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `factura`
--

INSERT INTO `factura` (`idFactura`, `idArrendamento`, `idLeituraAgua`, `mes_referencia`, `data_vencimento`, `tipo`, `data_emissao`, `valor`, `estado`) VALUES
(3, 8, NULL, '12', '2026-12-27', 'Renda', '2026-12-27', 20000.00, 'Paga');

-- --------------------------------------------------------

--
-- Table structure for table `imagem_residencia`
--

CREATE TABLE `imagem_residencia` (
  `idImagem` int(11) NOT NULL,
  `idResidencia` int(11) NOT NULL,
  `caminhoImagem` varchar(255) NOT NULL,
  `ordem` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `imagem_residencia`
--

INSERT INTO `imagem_residencia` (`idImagem`, `idResidencia`, `caminhoImagem`, `ordem`) VALUES
(4, 2, 'uploads/residencias/6b200abeeff63.jpg', 1),
(5, 2, 'uploads/residencias/6b200abef0d2c.jpg', 2),
(6, 2, 'uploads/residencias/6b200abef2092.jpg', 3),
(7, 3, 'uploads/residencias/6b28c3f3dbd48.jpg', 1),
(8, 3, 'uploads/residencias/6b28c3f3dcf15.jpg', 2),
(9, 3, 'uploads/residencias/6b28c3f3de105.jpg', 3),
(10, 18, 'uploads/residencias/6b2eeafe60dd8.png', 1),
(11, 18, 'uploads/residencias/6b2eeafe64e68.png', 2),
(12, 18, 'uploads/residencias/6b2eeafe66860.png', 3);

-- --------------------------------------------------------

--
-- Table structure for table `leitura_agua`
--

CREATE TABLE `leitura_agua` (
  `idLeituraAgua` int(11) NOT NULL,
  `idResidencia` int(11) NOT NULL,
  `data_leitura` date NOT NULL,
  `leitura` int(11) NOT NULL,
  `custo` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leitura_agua`
--

INSERT INTO `leitura_agua` (`idLeituraAgua`, `idResidencia`, `data_leitura`, `leitura`, `custo`) VALUES
(6, 2, '2026-12-26', 0, 0.00),
(7, 2, '2026-12-26', 1, 50.00),
(8, 3, '2026-12-27', 0, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `leitura_energia`
--

CREATE TABLE `leitura_energia` (
  `idLeituraEnergia` int(11) NOT NULL,
  `idResidencia` int(11) NOT NULL,
  `data_leitura` date NOT NULL,
  `valorGasto` int(11) NOT NULL,
  `consumo` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leitura_energia`
--

INSERT INTO `leitura_energia` (`idLeituraEnergia`, `idResidencia`, `data_leitura`, `valorGasto`, `consumo`) VALUES
(6, 2, '2026-12-21', 23456789, 2779240.40),
(7, 2, '2026-12-21', 20, 2.37);

-- --------------------------------------------------------

--
-- Table structure for table `mensagem`
--

CREATE TABLE `mensagem` (
  `idMensagem` int(11) NOT NULL,
  `idUtilizador` int(11) NOT NULL,
  `tipo` varchar(20) NOT NULL,
  `conteudo` varchar(1000) NOT NULL,
  `data_envio` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mensagem`
--

INSERT INTO `mensagem` (`idMensagem`, `idUtilizador`, `tipo`, `conteudo`, `data_envio`) VALUES
(3, 13, 'aviso', 'sfdgfddfgsdsgfsgdfgsdfgd', '2026-12-22'),
(4, 13, 'dasdada', 'dasdasdasda', '2026-12-26'),
(5, 13, 'sfdsd', 'sdfsf', '2026-12-26');

-- --------------------------------------------------------

--
-- Table structure for table `pagamento`
--

CREATE TABLE `pagamento` (
  `idPagamento` int(11) NOT NULL,
  `idFactura` int(11) DEFAULT NULL,
  `metodo` varchar(255) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `data_pagamento` date NOT NULL,
  `estado` varchar(20) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `referencia` varchar(50) DEFAULT NULL,
  `transacao` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pagamento`
--

INSERT INTO `pagamento` (`idPagamento`, `idFactura`, `metodo`, `valor`, `data_pagamento`, `estado`, `telefone`, `referencia`, `transacao`) VALUES
(3, NULL, 'mpesa', 20000.00, '2026-12-16', 'Pendente', '+258875996798', NULL, NULL),
(4, NULL, 'mpesa', 20000.00, '2026-12-16', 'Pendente', '+258875996798', NULL, NULL),
(5, NULL, 'mpesa', 20000.00, '2026-12-16', 'pago', '+258875996798', NULL, NULL),
(6, NULL, 'mpesa', 20000.00, '2026-12-16', 'pago', '+258875996798', NULL, NULL),
(8, NULL, 'mpesa', 20000.00, '0000-00-00', 'Pago', '+258875996798', NULL, NULL),
(9, NULL, 'mpesa', 20000.00, '0000-00-00', 'Pago', '+258875996798', NULL, NULL),
(10, NULL, 'mpesa', 20000.00, '0000-00-00', 'Pago', '+258875996798', NULL, NULL),
(11, NULL, 'emola', 20000.00, '0000-00-00', 'Pago', '+258875996798', NULL, NULL),
(12, NULL, 'mpesa', 20000.00, '0000-00-00', 'Pago', '+258875996798', NULL, NULL),
(13, NULL, 'mpesa', 20000.00, '0000-00-00', 'Pago', '843667407', NULL, NULL),
(14, 3, 'emola', 20000.00, '2026-12-27', 'Pago', '1234567890', NULL, NULL),
(15, NULL, '', 0.00, '0000-00-00', '', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pedido_manutencao`
--

CREATE TABLE `pedido_manutencao` (
  `idPedidoManutencao` int(11) NOT NULL,
  `idUtilizador` int(11) NOT NULL,
  `idResidencia` int(11) NOT NULL,
  `descricao` varchar(500) NOT NULL,
  `data_pedido` date NOT NULL,
  `estado` varchar(20) NOT NULL,
  `idTecnico` int(11) DEFAULT NULL,
  `categoria` varchar(60) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `recibo`
--

CREATE TABLE `recibo` (
  `idRecibo` int(11) NOT NULL,
  `idPagamento` int(11) NOT NULL,
  `numero` varchar(30) NOT NULL,
  `data_emissao` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `residencia`
--

CREATE TABLE `residencia` (
  `idResidencia` int(11) NOT NULL,
  `tipologia` varchar(30) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `valor_mensal` decimal(10,2) NOT NULL,
  `contador_agua` varchar(30) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `estado` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `residencia`
--

INSERT INTO `residencia` (`idResidencia`, `tipologia`, `descricao`, `valor_mensal`, `contador_agua`, `foto`, `estado`) VALUES
(2, 't3', 'casa tipo 3 ', 20000.00, '411231211', 'uploads/residencias/6b200abeef2e5.jpg', 'Disponível'),
(3, 't5', 'gfgds', 20000.00, '3456758664533', 'uploads/residencias/6b28c3f3dacfb.jpg', 'Disponível'),
(4, 'T2', 'wwrerwefsdfgdfgdfgdgsdgfdgfdg', 0.00, '', '', ''),
(5, 'T2', 'rwrwerwe', 0.00, '', '', ''),
(6, 'T2', 'rwrwerwe', 0.00, '', '', ''),
(7, 'T10', 'rwrwerwe', 0.00, '', '', ''),
(8, 'T10', 'rwrwerwe', 0.00, '', '', ''),
(9, 'T10', 'rwrwerwe', 0.00, '', '', ''),
(10, 'T2', 'fdsfdsdfs', 0.00, '', '', ''),
(11, 'T10', 'fdsfdsdfs', 0.00, '', '', ''),
(12, 'T10', 'fdsfdsdfs', 0.00, '', '', ''),
(13, 'T10', 'fdsfdsdfs', 0.00, '', '', ''),
(14, 'T10', 'fdsfdsdfs', 0.00, '', '', ''),
(15, 'T10', 'fdsfdsdfs', 0.00, '', '', ''),
(18, 'T2', 'gsdgsdfgdfgdsgsd', 10000.00, '1234532', 'uploads/residencias/6b2eeafe5f526.png', 'Disponível');

-- --------------------------------------------------------

--
-- Table structure for table `utilizador`
--

CREATE TABLE `utilizador` (
  `idUtilizador` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `nr_bi` varchar(20) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `perfil` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utilizador`
--

INSERT INTO `utilizador` (`idUtilizador`, `nome`, `email`, `senha`, `nr_bi`, `telefone`, `perfil`) VALUES
(13, 'diana', 'dianahouse1606@gmail.com', '$2y$10$6ApDI/a2dogeooqiL32RC.IShw8tn9DlQCabChTcrahZcfvGhAC46', '21216789065A', '8437373722', 'Administrador'),
(21, 'Miguel davi', 'ml9243335@gmai.com', '$2y$10$8aSgXK4w.M/6sod8S77RyuZ9L/bLBq3rAUC8Jn3fh1gx/gk5g3xCa', '2134567854635', '875996798', 'Tecnico'),
(22, 'Miguel Nhane', 'miguelnhane@gmail.com', '$2y$10$uxgIKc5lgx48wLgDgu/4gO/20jFbPuZwOylf2W0HC/SglFfrCo51y', '', '875996798', 'Residente');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `arrendamento`
--
ALTER TABLE `arrendamento`
  ADD PRIMARY KEY (`idArrendamento`),
  ADD KEY `fk_arrendamento_residencia` (`idResidencia`),
  ADD KEY `fk_arrendamento_utilizador` (`idUtilizador`);

--
-- Indexes for table `dependente`
--
ALTER TABLE `dependente`
  ADD PRIMARY KEY (`idDependente`),
  ADD KEY `fk_dependente_utilizador` (`idUtilizador`);

--
-- Indexes for table `factura`
--
ALTER TABLE `factura`
  ADD PRIMARY KEY (`idFactura`),
  ADD KEY `fk_factura_arrendamento` (`idArrendamento`),
  ADD KEY `fk_factura_leitura_agua` (`idLeituraAgua`);

--
-- Indexes for table `imagem_residencia`
--
ALTER TABLE `imagem_residencia`
  ADD PRIMARY KEY (`idImagem`),
  ADD KEY `fk_imagem_residencia` (`idResidencia`);

--
-- Indexes for table `leitura_agua`
--
ALTER TABLE `leitura_agua`
  ADD PRIMARY KEY (`idLeituraAgua`),
  ADD KEY `fk_leitura_agua_residencia` (`idResidencia`);

--
-- Indexes for table `leitura_energia`
--
ALTER TABLE `leitura_energia`
  ADD PRIMARY KEY (`idLeituraEnergia`),
  ADD KEY `fk_leitura_energia_residencia` (`idResidencia`);

--
-- Indexes for table `mensagem`
--
ALTER TABLE `mensagem`
  ADD PRIMARY KEY (`idMensagem`),
  ADD KEY `fk_mensagem_utilizador` (`idUtilizador`);

--
-- Indexes for table `pagamento`
--
ALTER TABLE `pagamento`
  ADD PRIMARY KEY (`idPagamento`),
  ADD KEY `fk_pagamento_factura` (`idFactura`);

--
-- Indexes for table `pedido_manutencao`
--
ALTER TABLE `pedido_manutencao`
  ADD PRIMARY KEY (`idPedidoManutencao`),
  ADD KEY `fk_pedido_residencia` (`idResidencia`),
  ADD KEY `fk_pedido_tecnico` (`idTecnico`),
  ADD KEY `fk_pedido_utilizador` (`idUtilizador`);

--
-- Indexes for table `recibo`
--
ALTER TABLE `recibo`
  ADD PRIMARY KEY (`idRecibo`),
  ADD UNIQUE KEY `idPagamento` (`idPagamento`);

--
-- Indexes for table `residencia`
--
ALTER TABLE `residencia`
  ADD PRIMARY KEY (`idResidencia`);

--
-- Indexes for table `utilizador`
--
ALTER TABLE `utilizador`
  ADD PRIMARY KEY (`idUtilizador`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `arrendamento`
--
ALTER TABLE `arrendamento`
  MODIFY `idArrendamento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `dependente`
--
ALTER TABLE `dependente`
  MODIFY `idDependente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `factura`
--
ALTER TABLE `factura`
  MODIFY `idFactura` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `imagem_residencia`
--
ALTER TABLE `imagem_residencia`
  MODIFY `idImagem` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `leitura_agua`
--
ALTER TABLE `leitura_agua`
  MODIFY `idLeituraAgua` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `leitura_energia`
--
ALTER TABLE `leitura_energia`
  MODIFY `idLeituraEnergia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `mensagem`
--
ALTER TABLE `mensagem`
  MODIFY `idMensagem` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pagamento`
--
ALTER TABLE `pagamento`
  MODIFY `idPagamento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pedido_manutencao`
--
ALTER TABLE `pedido_manutencao`
  MODIFY `idPedidoManutencao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `recibo`
--
ALTER TABLE `recibo`
  MODIFY `idRecibo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `residencia`
--
ALTER TABLE `residencia`
  MODIFY `idResidencia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `utilizador`
--
ALTER TABLE `utilizador`
  MODIFY `idUtilizador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `arrendamento`
--
ALTER TABLE `arrendamento`
  ADD CONSTRAINT `fk_arrendamento_residencia` FOREIGN KEY (`idResidencia`) REFERENCES `residencia` (`idResidencia`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_arrendamento_utilizador` FOREIGN KEY (`idUtilizador`) REFERENCES `utilizador` (`idUtilizador`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `dependente`
--
ALTER TABLE `dependente`
  ADD CONSTRAINT `fk_dependente_utilizador` FOREIGN KEY (`idUtilizador`) REFERENCES `utilizador` (`idUtilizador`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `factura`
--
ALTER TABLE `factura`
  ADD CONSTRAINT `fk_factura_arrendamento` FOREIGN KEY (`idArrendamento`) REFERENCES `arrendamento` (`idArrendamento`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_factura_leitura_agua` FOREIGN KEY (`idLeituraAgua`) REFERENCES `leitura_agua` (`idLeituraAgua`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `imagem_residencia`
--
ALTER TABLE `imagem_residencia`
  ADD CONSTRAINT `fk_imagem_residencia` FOREIGN KEY (`idResidencia`) REFERENCES `residencia` (`idResidencia`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `leitura_agua`
--
ALTER TABLE `leitura_agua`
  ADD CONSTRAINT `fk_leitura_agua_residencia` FOREIGN KEY (`idResidencia`) REFERENCES `residencia` (`idResidencia`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `leitura_energia`
--
ALTER TABLE `leitura_energia`
  ADD CONSTRAINT `fk_leitura_energia_residencia` FOREIGN KEY (`idResidencia`) REFERENCES `residencia` (`idResidencia`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `mensagem`
--
ALTER TABLE `mensagem`
  ADD CONSTRAINT `fk_mensagem_utilizador` FOREIGN KEY (`idUtilizador`) REFERENCES `utilizador` (`idUtilizador`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pagamento`
--
ALTER TABLE `pagamento`
  ADD CONSTRAINT `fk_pagamento_factura` FOREIGN KEY (`idFactura`) REFERENCES `factura` (`idFactura`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pedido_manutencao`
--
ALTER TABLE `pedido_manutencao`
  ADD CONSTRAINT `fk_pedido_residencia` FOREIGN KEY (`idResidencia`) REFERENCES `residencia` (`idResidencia`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pedido_tecnico` FOREIGN KEY (`idTecnico`) REFERENCES `utilizador` (`idUtilizador`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pedido_utilizador` FOREIGN KEY (`idUtilizador`) REFERENCES `utilizador` (`idUtilizador`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `recibo`
--
ALTER TABLE `recibo`
  ADD CONSTRAINT `fk_recibo_pagamento` FOREIGN KEY (`idPagamento`) REFERENCES `pagamento` (`idPagamento`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
