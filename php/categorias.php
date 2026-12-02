<?php
require_once "../config/sessao.php";

somenteAdministrador($perfil);

$titulo = "Categorias";
$erro = "";
$sucesso = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        if (isset($_POST["excluir"])) {
            $stmt = $pdo->prepare("DELETE FROM tbl_categoria WHERE id = ?");
            $stmt->execute([$_POST["excluir"]]);
            $sucesso = "Categoria excluída.";
        } elseif ($_POST["id"] != "") {
            $stmt = $pdo->prepare("UPDATE tbl_categoria SET nome = ? WHERE id = ?");
            $stmt->execute([$_POST["nome"], $_POST["id"]]);
            $sucesso = "Categoria atualizada.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO tbl_categoria (nome) VALUES (?)");
            $stmt->execute([$_POST["nome"]]);
            $sucesso = "Categoria cadastrada.";
        }
    } catch (PDOException $e) {
        $erro = isset($_POST["excluir"]) ? "Não é possível excluir: existem equipamentos nesta categoria." : $e->errorInfo[2];
    }
}

$editar = ["id" => "", "nome" => ""];

if (isset($_GET["editar"])) {
    $stmt = $pdo->prepare("SELECT id, nome FROM tbl_categoria WHERE id = ?");
    $stmt->execute([$_GET["editar"]]);
    $editar = $stmt->fetch() ?: $editar;
}

$categorias = $pdo->query("SELECT id, nome FROM tbl_categoria ORDER BY nome")->fetchAll();

require "includes/cabecalho.php";
?>
<form class="formulario" method="POST" action="categorias.php">
    <input type="hidden" name="id" value="<?= $editar["id"] ?>">
    <label>Nome da categoria
        <input type="text" name="nome" maxlength="20" value="<?= h($editar["nome"]) ?>" required>
    </label>
    <button class="botao" type="submit"><?= $editar["id"] ? "Salvar alterações" : "Cadastrar" ?></button>
    <?php if ($editar["id"]) { ?>
        <a class="botao" href="categorias.php">Cancelar</a>
    <?php } ?>
</form>
<table class="tabela">
    <tr>
        <th>Nome</th>
        <th></th>
    </tr>
    <?php foreach ($categorias as $c) { ?>
        <tr>
            <td><?= h($c["nome"]) ?></td>
            <td>
                <a class="botao pequeno" href="categorias.php?editar=<?= $c["id"] ?>">Editar</a>
                <form method="POST" onsubmit="return confirm('Excluir esta categoria?')">
                    <input type="hidden" name="excluir" value="<?= $c["id"] ?>">
                    <button class="botao pequeno perigo" type="submit">Excluir</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>
<?php require "includes/rodape.php"; ?>
