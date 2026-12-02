<?php
require_once "../config/sessao.php";

somenteAdministrador($perfil);

$titulo = "Equipamentos";
$erro = "";
$sucesso = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        if (isset($_POST["excluir"])) {
            $stmt = $pdo->prepare("DELETE FROM tbl_equipamentos WHERE id = ?");
            $stmt->execute([$_POST["excluir"]]);
            $sucesso = "Equipamento excluído.";
        } elseif ($_POST["id"] != "") {
            // equipamento emprestado mantém o estado; só a devolução o libera
            $sql = "UPDATE tbl_equipamentos
                    SET patrimonio = ?, descricao = ?, id_categoria = ?, id_estado = IF(id_estado = 2, 2, ?)
                    WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_POST["patrimonio"], $_POST["descricao"], $_POST["id_categoria"], $_POST["id_estado"], $_POST["id"]]);
            $sucesso = "Equipamento atualizado.";
        } else {
            $sql = "INSERT INTO tbl_equipamentos (patrimonio, descricao, id_categoria, id_estado) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_POST["patrimonio"], $_POST["descricao"], $_POST["id_categoria"], $_POST["id_estado"]]);
            $sucesso = "Equipamento cadastrado.";
        }
    } catch (PDOException $e) {
        if (isset($_POST["excluir"])) {
            $erro = "Não é possível excluir: o equipamento tem empréstimos. Coloque-o em Manutenção.";
        } elseif ($e->getCode() == 23000) {
            $erro = "Este patrimônio já está cadastrado.";
        } else {
            $erro = $e->errorInfo[2];
        }
    }
}

$editar = ["id" => "", "patrimonio" => "", "descricao" => "", "id_categoria" => "", "id_estado" => 1];

if (isset($_GET["editar"])) {
    $stmt = $pdo->prepare("SELECT id, patrimonio, descricao, id_categoria, id_estado FROM tbl_equipamentos WHERE id = ?");
    $stmt->execute([$_GET["editar"]]);
    $editar = $stmt->fetch() ?: $editar;
}

$categorias = $pdo->query("SELECT id, nome FROM tbl_categoria ORDER BY nome")->fetchAll();
$estados = $pdo->query("SELECT id, nome FROM tbl_estado_equipamento WHERE id <> 2 ORDER BY id")->fetchAll();

$equipamentos = $pdo->query("SELECT e.id, e.patrimonio, e.descricao, c.nome AS categoria, s.nome AS estado
                             FROM tbl_equipamentos e
                             INNER JOIN tbl_categoria c ON c.id = e.id_categoria
                             INNER JOIN tbl_estado_equipamento s ON s.id = e.id_estado
                             ORDER BY e.patrimonio")->fetchAll();

require "includes/cabecalho.php";
?>
<form class="formulario" method="POST" action="equipamentos.php">
    <input type="hidden" name="id" value="<?= $editar["id"] ?>">
    <label>Patrimônio
        <input type="number" name="patrimonio" min="1" max="65535" value="<?= $editar["patrimonio"] ?>" required>
    </label>
    <label>Descrição
        <input type="text" name="descricao" maxlength="255" value="<?= h($editar["descricao"]) ?>" required>
    </label>
    <label>Categoria
        <select name="id_categoria" required>
            <option value="">Selecione</option>
            <?php foreach ($categorias as $c) { ?>
                <option value="<?= $c["id"] ?>" <?= $editar["id_categoria"] == $c["id"] ? "selected" : "" ?>><?= h($c["nome"]) ?></option>
            <?php } ?>
        </select>
    </label>
    <label>Estado
        <select name="id_estado">
            <?php foreach ($estados as $s) { ?>
                <option value="<?= $s["id"] ?>" <?= $editar["id_estado"] == $s["id"] ? "selected" : "" ?>><?= h($s["nome"]) ?></option>
            <?php } ?>
        </select>
    </label>
    <button class="botao" type="submit"><?= $editar["id"] ? "Salvar alterações" : "Cadastrar" ?></button>
    <?php if ($editar["id"]) { ?>
        <a class="botao" href="equipamentos.php">Cancelar</a>
    <?php } ?>
</form>
<table class="tabela">
    <tr>
        <th>Patrimônio</th>
        <th>Descrição</th>
        <th>Categoria</th>
        <th>Estado</th>
        <th></th>
    </tr>
    <?php foreach ($equipamentos as $e) { ?>
        <tr>
            <td><?= $e["patrimonio"] ?></td>
            <td><?= h($e["descricao"]) ?></td>
            <td><?= h($e["categoria"]) ?></td>
            <td><?= h($e["estado"]) ?></td>
            <td>
                <a class="botao pequeno" href="equipamentos.php?editar=<?= $e["id"] ?>">Editar</a>
                <form method="POST" onsubmit="return confirm('Excluir este equipamento?')">
                    <input type="hidden" name="excluir" value="<?= $e["id"] ?>">
                    <button class="botao pequeno perigo" type="submit">Excluir</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>
<?php require "includes/rodape.php"; ?>
