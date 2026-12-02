<?php
require_once "../config/sessao.php";

somenteAdministrador($perfil);

$titulo = "Usuários";
$erro = "";
$sucesso = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        if (isset($_POST["excluir"])) {
            if ($_POST["excluir"] == $_SESSION["id"]) {
                throw new Exception("Você não pode excluir o próprio usuário.");
            }
            $stmt = $pdo->prepare("DELETE FROM tbl_usuarios WHERE id = ?");
            $stmt->execute([$_POST["excluir"]]);
            $sucesso = "Usuário excluído.";
        } elseif (isset($_POST["alternar_bloqueio"])) {
            $stmt = $pdo->prepare("UPDATE tbl_usuarios SET status_bloqueio = 1 - status_bloqueio WHERE id = ?");
            $stmt->execute([$_POST["alternar_bloqueio"]]);
            $sucesso = "Bloqueio atualizado.";
        } else {
            $sql = "UPDATE tbl_usuarios
                    SET nome = ?, sobrenome = ?, email = ?, tipo_usuario = ?, status_bloqueio = ?
                    WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_POST["nome"], $_POST["sobrenome"], $_POST["email"], $_POST["tipo_usuario"], $_POST["status_bloqueio"], $_POST["id"]]);
            $sucesso = "Usuário atualizado.";
        }
    } catch (PDOException $e) {
        $erro = isset($_POST["excluir"]) ? "Não é possível excluir: o usuário tem empréstimos. Bloqueie-o." : $e->errorInfo[2];
    } catch (Exception $e) {
        $erro = $e->getMessage();
    }
}

$editar = null;

if (isset($_GET["editar"])) {
    $stmt = $pdo->prepare("SELECT id, nome, sobrenome, email, tipo_usuario, status_bloqueio FROM tbl_usuarios WHERE id = ?");
    $stmt->execute([$_GET["editar"]]);
    $editar = $stmt->fetch() ?: null;
}

$tipos = $pdo->query("SELECT id, nome FROM tbl_tipo_usuario ORDER BY id")->fetchAll();

$usuarios = $pdo->query("SELECT u.id, u.matricula, u.email, u.status_bloqueio, t.nome AS tipo,
                                CONCAT(u.nome, ' ', u.sobrenome) AS nome_completo
                         FROM tbl_usuarios u
                         INNER JOIN tbl_tipo_usuario t ON t.id = u.tipo_usuario
                         ORDER BY u.nome")->fetchAll();

require "includes/cabecalho.php";
?>
<p><a class="botao" href="cadastro.php">Novo usuário</a></p>
<?php if ($editar) { ?>
    <form class="formulario" method="POST" action="usuarios.php">
        <input type="hidden" name="id" value="<?= $editar["id"] ?>">
        <label>Nome
            <input type="text" name="nome" maxlength="30" value="<?= h($editar["nome"]) ?>" required>
        </label>
        <label>Sobrenome
            <input type="text" name="sobrenome" maxlength="30" value="<?= h($editar["sobrenome"]) ?>" required>
        </label>
        <label>E-mail
            <input type="email" name="email" maxlength="60" value="<?= h($editar["email"]) ?>" required>
        </label>
        <label>Tipo
            <select name="tipo_usuario">
                <?php foreach ($tipos as $t) { ?>
                    <option value="<?= $t["id"] ?>" <?= $editar["tipo_usuario"] == $t["id"] ? "selected" : "" ?>><?= h($t["nome"]) ?></option>
                <?php } ?>
            </select>
        </label>
        <label>Bloqueio
            <select name="status_bloqueio">
                <option value="0" <?= $editar["status_bloqueio"] == 0 ? "selected" : "" ?>>Liberado</option>
                <option value="1" <?= $editar["status_bloqueio"] == 1 ? "selected" : "" ?>>Bloqueado</option>
            </select>
        </label>
        <button class="botao" type="submit">Salvar alterações</button>
        <a class="botao" href="usuarios.php">Cancelar</a>
    </form>
<?php } ?>
<table class="tabela">
    <tr>
        <th>Matrícula</th>
        <th>Nome</th>
        <th>E-mail</th>
        <th>Tipo</th>
        <th>Situação</th>
        <th></th>
    </tr>
    <?php foreach ($usuarios as $u) { ?>
        <tr>
            <td><?= h($u["matricula"]) ?></td>
            <td><?= h($u["nome_completo"]) ?></td>
            <td><?= h($u["email"]) ?></td>
            <td><?= h($u["tipo"]) ?></td>
            <td class="<?= $u["status_bloqueio"] ? "atraso" : "" ?>"><?= $u["status_bloqueio"] ? "Bloqueado" : "Liberado" ?></td>
            <td>
                <a class="botao pequeno" href="usuarios.php?editar=<?= $u["id"] ?>">Editar</a>
                <form method="POST">
                    <input type="hidden" name="alternar_bloqueio" value="<?= $u["id"] ?>">
                    <button class="botao pequeno" type="submit"><?= $u["status_bloqueio"] ? "Desbloquear" : "Bloquear" ?></button>
                </form>
                <form method="POST" onsubmit="return confirm('Excluir este usuário?')">
                    <input type="hidden" name="excluir" value="<?= $u["id"] ?>">
                    <button class="botao pequeno perigo" type="submit">Excluir</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>
<?php require "includes/rodape.php"; ?>
