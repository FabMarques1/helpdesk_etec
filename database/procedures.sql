DELIMITER //

CREATE PROCEDURE sp_registrar_emprestimo(p_patrimonio SMALLINT UNSIGNED, p_matricula CHAR(5), p_data_prevista DATE)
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
END //

DELIMITER ;
