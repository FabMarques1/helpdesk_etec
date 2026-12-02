-- MySQL dump 10.13  Distrib 8.0.32, for Win64 (x86_64)
--
-- Host: localhost    Database: helpdesk_etec_db
-- ------------------------------------------------------
-- Server version	8.0.32

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `tbl_categoria`
--

DROP TABLE IF EXISTS `tbl_categoria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_categoria` (
  `id` smallint unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_categoria`
--

LOCK TABLES `tbl_categoria` WRITE;
/*!40000 ALTER TABLE `tbl_categoria` DISABLE KEYS */;
INSERT INTO `tbl_categoria` VALUES (1,'Computadores'),(2,'Cabos');
/*!40000 ALTER TABLE `tbl_categoria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_emprestimos`
--

DROP TABLE IF EXISTS `tbl_emprestimos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_emprestimos` (
  `id` smallint unsigned NOT NULL AUTO_INCREMENT,
  `matricula` char(5) NOT NULL,
  `patrimonio` smallint unsigned NOT NULL,
  `data_retirada` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `data_prevista` date DEFAULT NULL,
  `data_devolucao` date DEFAULT NULL,
  PRIMARY KEY (`id`,`patrimonio`,`matricula`),
  KEY `idx_data_prevista` (`data_prevista`),
  KEY `fk_tbl_emprestimos_tbl_usuarios1_idx` (`matricula`),
  KEY `fk_tbl_emprestimos_tbl_equipamentos2` (`patrimonio`),
  CONSTRAINT `fk_tbl_emprestimos_tbl_equipamentos2` FOREIGN KEY (`patrimonio`) REFERENCES `tbl_equipamentos` (`patrimonio`),
  CONSTRAINT `fk_tbl_emprestimos_tbl_usuarios1` FOREIGN KEY (`matricula`) REFERENCES `tbl_usuarios` (`matricula`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_emprestimos`
--

LOCK TABLES `tbl_emprestimos` WRITE;
/*!40000 ALTER TABLE `tbl_emprestimos` DISABLE KEYS */;
INSERT INTO `tbl_emprestimos` VALUES (1,'05632',12345,'2026-12-02 21:11:32','2026-12-09','2026-12-10');
/*!40000 ALTER TABLE `tbl_emprestimos` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_emprestimo_after_insert_1` AFTER INSERT ON `tbl_emprestimos` FOR EACH ROW BEGIN
	UPDATE tbl_equipamentos
    SET id_estado = 2
    WHERE patrimonio = NEW.patrimonio;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_emprestimo_after_update_1` AFTER UPDATE ON `tbl_emprestimos` FOR EACH ROW BEGIN
    IF (OLD.data_devolucao IS NULL)
        AND (NEW.data_devolucao IS NOT NULL) THEN
        UPDATE tbl_equipamentos
        SET id_estado = 1
        WHERE patrimonio = NEW.patrimonio;
        -- Devolução com atraso bloqueia o usuário
        IF fn_calcular_dias_atraso(NEW.data_prevista, NEW.data_devolucao) > 0 THEN
            UPDATE tbl_usuarios
            SET status_bloqueio = 1
            WHERE matricula = NEW.matricula;
        END IF;
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `tbl_equipamentos`
--

DROP TABLE IF EXISTS `tbl_equipamentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_equipamentos` (
  `id` smallint unsigned NOT NULL AUTO_INCREMENT,
  `patrimonio` smallint unsigned NOT NULL,
  `descricao` varchar(255) NOT NULL,
  `id_categoria` smallint unsigned NOT NULL,
  `id_estado` tinyint unsigned NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `patrimonio_UNIQUE` (`patrimonio`),
  KEY `fk_tbl_equipamentos_tbl_estado_equipamento1_idx` (`id_estado`),
  KEY `fk_tbl_equipamentos_tbl_categoria1_idx` (`id_categoria`),
  KEY `idx_descricao` (`descricao`),
  CONSTRAINT `fk_tbl_equipamentos_tbl_categoria1` FOREIGN KEY (`id_categoria`) REFERENCES `tbl_categoria` (`id`),
  CONSTRAINT `fk_tbl_equipamentos_tbl_estado_equipamento1` FOREIGN KEY (`id_estado`) REFERENCES `tbl_estado_equipamento` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_equipamentos`
--

LOCK TABLES `tbl_equipamentos` WRITE;
/*!40000 ALTER TABLE `tbl_equipamentos` DISABLE KEYS */;
INSERT INTO `tbl_equipamentos` VALUES (1,12345,'Computador 01 - Avulso',1,1),(2,34612,'Computador 02 - Avulso',1,1);
/*!40000 ALTER TABLE `tbl_equipamentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_estado_equipamento`
--

DROP TABLE IF EXISTS `tbl_estado_equipamento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_estado_equipamento` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_estado_equipamento`
--

LOCK TABLES `tbl_estado_equipamento` WRITE;
/*!40000 ALTER TABLE `tbl_estado_equipamento` DISABLE KEYS */;
INSERT INTO `tbl_estado_equipamento` VALUES (1,'Disponível'),(2,'Empréstimo'),(3,'Manutenção');
/*!40000 ALTER TABLE `tbl_estado_equipamento` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_tipo_usuario`
--

DROP TABLE IF EXISTS `tbl_tipo_usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_tipo_usuario` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(15) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_tipo_usuario`
--

LOCK TABLES `tbl_tipo_usuario` WRITE;
/*!40000 ALTER TABLE `tbl_tipo_usuario` DISABLE KEYS */;
INSERT INTO `tbl_tipo_usuario` VALUES (1,'Aluno'),(2,'Professor'),(3,'Estagiário'),(4,'Administrador');
/*!40000 ALTER TABLE `tbl_tipo_usuario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_usuarios`
--

DROP TABLE IF EXISTS `tbl_usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_usuarios` (
  `id` smallint unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(30) NOT NULL,
  `sobrenome` varchar(30) NOT NULL,
  `senha` char(64) DEFAULT NULL,
  `matricula` char(5) NOT NULL,
  `email` varchar(60) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status_bloqueio` tinyint NOT NULL DEFAULT '0',
  `tipo_usuario` tinyint unsigned NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `matricula_UNIQUE` (`matricula`),
  KEY `fk_tbl_usuarios_tbl_tipo_usuario_idx` (`tipo_usuario`),
  CONSTRAINT `fk_tbl_usuarios_tbl_tipo_usuario` FOREIGN KEY (`tipo_usuario`) REFERENCES `tbl_tipo_usuario` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_usuarios`
--

LOCK TABLES `tbl_usuarios` WRITE;
/*!40000 ALTER TABLE `tbl_usuarios` DISABLE KEYS */;
INSERT INTO `tbl_usuarios` VALUES (3,'Bruno','Azevedo','$2y$10$i4.xBhEKdFMbHwzUgntFjuy2Lvng71DxV8VS9v2me3BuAADNUiqmS','6DD73','brunoazevedo@gmail.com','2026-12-02 20:24:22',0,3),(4,'Fabricio','Henrique','$2y$10$QDgDMaUC6Pk1AjOdEPMAj.VfYMpFA52z8T.RQroYrDAesP7XqD89e','05632','fabricioolimpio734@gmail.com','2026-12-02 20:27:35',0,1);
/*!40000 ALTER TABLE `tbl_usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `vw_equipamentos_disponiveis`
--

DROP TABLE IF EXISTS `vw_equipamentos_disponiveis`;
/*!50001 DROP VIEW IF EXISTS `vw_equipamentos_disponiveis`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vw_equipamentos_disponiveis` AS SELECT 
 1 AS `id`,
 1 AS `Patrimônio`,
 1 AS `Descrição`,
 1 AS `Categoria`*/;
SET character_set_client = @saved_cs_client;

--
-- Dumping events for database 'helpdesk_etec_db'
--

--
-- Dumping routines for database 'helpdesk_etec_db'
--
/*!50003 DROP FUNCTION IF EXISTS `fn_calcular_dias_atraso` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` FUNCTION `fn_calcular_dias_atraso`(p_data_prevista DATE, p_data_devolucao DATE) RETURNS smallint
    DETERMINISTIC
BEGIN
	DECLARE dias_atraso SMALLINT;

	IF (p_data_prevista IS NULL OR p_data_devolucao IS NULL) THEN
		SET dias_atraso = 0;
	ELSEIF (DATEDIFF(p_data_devolucao, p_data_prevista) < 0) THEN
		SET dias_atraso = 0;
    ELSE
		SET dias_atraso = DATEDIFF(p_data_devolucao, p_data_prevista);
	END IF;

RETURN dias_atraso;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_registrar_emprestimo` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_registrar_emprestimo`(p_matricula CHAR(5), p_patrimonio SMALLINT, p_data_prevista DATE)
BEGIN
    DECLARE estado_usuario TINYINT;
    DECLARE estado_disponibilidade TINYINT;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;
    
    SELECT status_bloqueio INTO estado_usuario 
    FROM tbl_usuarios 
    WHERE matricula = p_matricula;
    
    SELECT id_estado INTO estado_disponibilidade 
    FROM tbl_equipamentos 
    WHERE patrimonio = p_patrimonio;

    IF (estado_usuario IS NULL OR estado_disponibilidade IS NULL) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Erro: Usuário ou equipamento não encontrado.';
    ELSEIF (estado_usuario = 1 OR estado_disponibilidade >= 2) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Erro: Equipamento não disponível ou usuário está bloqueado para empréstimo.';
    ELSE
        INSERT INTO tbl_emprestimos (matricula, patrimonio, data_prevista) 
        VALUES (p_matricula, p_patrimonio, p_data_prevista);
    END IF;

    COMMIT;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Final view structure for view `vw_equipamentos_disponiveis`
--

/*!50001 DROP VIEW IF EXISTS `vw_equipamentos_disponiveis`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vw_equipamentos_disponiveis` AS select `e`.`id` AS `id`,`e`.`patrimonio` AS `Patrimônio`,`e`.`descricao` AS `Descrição`,`c`.`nome` AS `Categoria` from (`tbl_equipamentos` `e` join `tbl_categoria` `c` on((`e`.`id_categoria` = `c`.`id`))) where (`e`.`id_estado` = 1) */
/*!50002 WITH CASCADED CHECK OPTION */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-02 19:05:54
