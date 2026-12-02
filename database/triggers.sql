DELIMITER $$

CREATE TRIGGER trg_emprestimo_after_insert_1
AFTER INSERT ON tbl_emprestimos
FOR EACH ROW
BEGIN
	UPDATE tbl_equipamentos
    SET id_estado = 2
    WHERE patrimonio = NEW.patrimonio;
END $$

CREATE TRIGGER trg_emprestimo_after_update_1
AFTER UPDATE ON tbl_emprestimos
FOR EACH ROW
BEGIN
	IF (OLD.data_devolucao IS NULL)
        AND (NEW.data_devolucao IS NOT NULL) THEN
        UPDATE tbl_equipamentos
        SET id_estado = 1
        WHERE patrimonio = NEW.patrimonio;

        IF fn_calcular_dias_atraso(NEW.data_prevista, NEW.data_devolucao) > 0 THEN
            UPDATE tbl_usuarios
            SET status_bloqueio = 1
            WHERE matricula = NEW.matricula;
        END IF;
    END IF;
END $$

DELIMITER ;
