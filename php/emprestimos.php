<?php
require_once "../config/sessao.php";

$titulo = "Empréstimos";
$erro = "";
$sucesso = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        if (isset($_POST["devolver"])) {
            $stmt = $pdo->prepare("UPDATE tbl_emprestimos SET data_devolucao = CURDATE() WHERE patrimonio = ? AND data_devolucao IS NULL");
            $stmt->execute([$_POST["devolver"]]);
            $sucesso = "Devolução registrada.";
        } else {
            $stmt = $pdo->prepare("CALL sp_registrar_emprestimo(?, ?, ?)");
            $stmt->execute([strtoupper(trim($_POST['matricula'])), $_POST["patrimonio"], $_POST["data_prevista"]]);
            $sucesso = "Empréstimo registrado.";
        }
    } catch (PDOException $e) {
        $erro = $e->errorInfo[2];
    }
}

$disponiveis = $pdo->query("SELECT
                                e.patrimonio,
                                e.descricao
                                FROM tbl_equipamentos e
                                LEFT JOIN tbl_emprestimos l ON l.patrimonio = e.patrimonio
                                WHERE l.id IS NULL
                            ORDER BY e.patrimonio")->fetchAll();

 $emprestados = $pdo->query(
    "SELECT
    e.matricula,
    l.patrimonio,
    l.descricao,
    e.data_retirada,
    e.data_prevista,
    fn_calcular_dias_atraso(e.data_prevista, e.data_devolucao) AS atraso
FROM tbl_emprestimos e
LEFT JOIN tbl_equipamentos l ON l.patrimonio = e.patrimonio
ORDER BY e.patrimonio"

 )->fetchAll();                           

require "includes/cabecalho.php";
?>
<form class="formulario" method="POST">
    <label>Matrícula do usuário
        <input type="text" name="matricula" maxlength="5" placeholder="Ex.: 3D5CE" required>
    </label>
    <label>Equipamento disponível
        <select name="id_equipamento" required>
            <option value="">Selecione</option>
            <?php foreach ($disponiveis as $d) { ?>
                <option value="<?= $d["patrimonio"] ?>"><?= h($d["descricao"]) ?></option>
            <?php } ?>
        </select>
    </label>
    <label>Devolução prevista
        <input type="date" name="data_prevista" value="<?= date("Y-m-d", strtotime("+7 days")) ?>" min="<?= date("Y-m-d") ?>" required>
    </label>
    <button class="botao" type="submit">Registrar empréstimo</button>
</form>
<h2>Empréstimos em aberto</h2>
<table class="tabela">
    <tr>
        <th>Matrícula</th>
        <th>Equipamento</th>
        <th>Retirada</th>
        <th>Prevista</th>
        <th>Atraso (dias)</th>
        <th></th>
    </tr>
    <?php foreach ($emprestados as $l) { ?>
        <tr>
            <td><?= h($l["matricula"]) ?></td>
            <td><?= h($l["descricao"]) ?></td>
            <td><?= date("d/m/Y", strtotime($l["data_retirada"])) ?></td>
            <td><?= date("d/m/Y", strtotime($l["data_prevista"])) ?></td>
            <td class="<?= $l["atraso"] > 0 ? "atraso" : "" ?>"><?= $l["atraso"] ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="devolver" value="<?= $l["patrimonio"] ?>">
                    <button class="botao pequeno" type="submit">Registrar devolução</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>
<?php require "includes/rodape.php"; ?>