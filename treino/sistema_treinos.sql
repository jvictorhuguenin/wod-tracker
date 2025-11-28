-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 08, 2025 at 01:18 AM
-- Server version: 8.0.42-0ubuntu0.24.04.1
-- PHP Version: 8.3.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sistema_treinos`
--

-- --------------------------------------------------------

--
-- Table structure for table `exercicios`
--

CREATE TABLE `exercicios` (
  `id` int NOT NULL,
  `treino_id` int NOT NULL,
  `nome` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `series` int DEFAULT NULL,
  `repeticoes` int DEFAULT NULL,
  `carga` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- --------------------------------------------------------

--
-- Table structure for table `treinos`
--

CREATE TABLE `treinos` (
  `id` int NOT NULL,
  `professor_id` int NOT NULL,
  `nome` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `data_treino` date NOT NULL,
  `bloco_strength` text COLLATE utf8mb4_general_ci,
  `bloco_skill` text COLLATE utf8mb4_general_ci,
  `bloco_metcon` text COLLATE utf8mb4_general_ci,
  `time_cap_min` int DEFAULT NULL,
  `observacoes` text COLLATE utf8mb4_general_ci,
  `data_criacao` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `usuarios` (
  `id` int NOT NULL,
  `nome` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `senha` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `tipo_usuario` enum('professor','aluno') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'aluno',
  `data_criacao` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `personal_records` (
  `id` int NOT NULL,
  `usuario_id` int NOT NULL,
  `movimento` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `valor` decimal(8,2) NOT NULL,
  `unidade` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `data_registro` date NOT NULL,
  `observacao` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `checkins` (
  `id` int NOT NULL,
  `treino_id` int NOT NULL,
  `usuario_id` int NOT NULL,
  `horario` varchar(5) COLLATE utf8mb4_general_ci NOT NULL,
  `data_checkin` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dados iniciais
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo_usuario`, `data_criacao`) VALUES
(1, 'Prof. Ana Silva', 'ana.silva@boxfit.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'professor', '2025-07-01 09:00:00'),
(2, 'Prof. Bruno Costa', 'bruno.costa@boxfit.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'professor', '2025-07-01 09:05:00'),
(3, 'Joao Almeida', 'joao.almeida@alunos.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'aluno', '2025-07-01 09:10:00'),
(4, 'Maria Souza', 'maria.souza@alunos.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'aluno', '2025-07-01 09:12:00');

INSERT INTO `treinos` (`id`, `professor_id`, `nome`, `data_treino`, `bloco_strength`, `bloco_skill`, `bloco_metcon`, `time_cap_min`, `observacoes`, `data_criacao`) VALUES
(1, 1, 'Forca A - Superiores', '2025-07-08', 'Supino reto 4x8 (RPE 7)\\nRemada curvada 4x10 (RPE 7)\\nDesenvolvimento halteres 3x12', 'Kipping pull-up: 4x6 com band', 'AMRAP 12: 10 push-ups, 15 kettlebell swings (20/12kg), 200m corrida', 12, 'Priorizar tecnica no kipping antes de retirar a faixa', '2025-07-01 10:00:00'),
(2, 1, 'Lower & Engine', '2025-07-09', 'Back squat 5x5 (progredir 2,5kg se possivel)\\nPeso morto romeno 3x10', 'Duplo under: acumular 60 reps em sets curtos', 'For time 14 cap: 21-15-9 cal row / box jump 60cm / wall ball 9/6kg', 14, 'Aquecimento de joelho antes do row', '2025-07-01 10:10:00'),
(3, 2, 'WOD Ginastica + Barra', '2025-07-10', 'Push press 4x6 (RPE 8)\\nBarbell row 4x10', 'Handstand hold na parede 5x30s', 'EMOM 16: min1 10 burpees, min2 12 toes-to-bar, min3 14 alt. lunges c/ halter 15/10kg, min4 descanso', 16, 'Manter ombros ativos nos toes-to-bar', '2025-07-01 10:20:00');

INSERT INTO `exercicios` (`id`, `treino_id`, `nome`, `series`, `repeticoes`, `carga`) VALUES
(1, 1, 'Rosca direta', 3, 12, 22.50),
(2, 1, 'Triceps polia', 3, 12, 20.00),
(3, 1, 'Face pull', 3, 15, 12.50),
(4, 2, 'Afundo bulgaro', 3, 10, 25.00),
(5, 2, 'Abdominal GHD', 3, 15, 0.00),
(6, 2, 'Prancha', 3, 60, 0.00),
(7, 3, 'Clean leve tecnica', 4, 3, 35.00),
(8, 3, 'Farmers carry', 4, 40, 24.00),
(9, 3, 'Bike erg ritmada', 4, 90, 0.00);

--
-- Indexes for table `exercicios`
--
ALTER TABLE `exercicios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `treino_id` (`treino_id`);

--
-- Indexes for table `treinos`
--
ALTER TABLE `treinos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `professor_id` (`professor_id`),
  ADD KEY `data_treino` (`data_treino`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `personal_records`
--
ALTER TABLE `personal_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `checkins`
--
ALTER TABLE `checkins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_checkin` (`treino_id`,`usuario_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `exercicios`
--
ALTER TABLE `exercicios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `treinos`
--
ALTER TABLE `treinos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `personal_records`
--
ALTER TABLE `personal_records`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `checkins`
--
ALTER TABLE `checkins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `exercicios`
--
ALTER TABLE `exercicios`
  ADD CONSTRAINT `exercicios_ibfk_1` FOREIGN KEY (`treino_id`) REFERENCES `treinos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `treinos`
--
ALTER TABLE `treinos`
  ADD CONSTRAINT `treinos_ibfk_1` FOREIGN KEY (`professor_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `personal_records`
--
ALTER TABLE `personal_records`
  ADD CONSTRAINT `personal_records_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `checkins`
--
ALTER TABLE `checkins`
  ADD CONSTRAINT `checkins_ibfk_1` FOREIGN KEY (`treino_id`) REFERENCES `treinos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `checkins_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
