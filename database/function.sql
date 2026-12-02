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
END