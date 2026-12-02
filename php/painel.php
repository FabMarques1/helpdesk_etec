<?php
require_once "../config/sessao.php";

$titulo = "Painel de equipamentos";
$categoria = $_GET["categoria"] ?? "";
$estado = $_GET["estado"] ?? "";

if ($perfil == 4) {
    $sql = "SELECT CONCAT('PAT-', LPAD(e.patrimonio, 5, '0'), ' | ', e.descricao) AS etiqueta,
                   c.nome AS categoria,
                   s.nome AS estado,
                   CONCAT(u.nome, ' ', u.sobrenome) AS usuario,
                   l.data_prevista,
                   GREATEST(DATEDIFF(CURDATE(), l.data_prevista), 0) AS atraso
            FROM tbl_equipamentos e
            INNER JOIN tbl_categoria c ON c.id = e.id_categoria
            INNER JOIN tbl_estado_equipamento s ON s.id = e.id_estado
            LEFT JOIN tbl_emprestimos l ON l.patrimonio = e.patrimonio AND l.data_devolucao IS NULL
            LEFT JOIN tbl_usuarios u ON u.matricula = l.matricula
            WHERE (? = '' OR e.id_categoria = ?)
            AND (? = '' OR e.id_estado = ?)
            ORDER BY e.patrimonio";
    $valores = [$categoria, $categoria, $estado, $estado];
    $categorias = $pdo->query("SELECT id AS valor, nome FROM tbl_categoria ORDER BY nome")->fetchAll();
    $estados = $pdo->query("SELECT id, nome FROM tbl_estado_equipamento ORDER BY id")->fetchAll();
} else {
    $sql = "SELECT CONCAT('PAT-', LPAD(`Patrimônio`, 5, '0'), ' | ', `Descrição`) AS etiqueta,
                   `Categoria` AS categoria
            FROM vw_equipamentos_disponiveis
            WHERE (? = '' OR `Categoria` = ?)
            ORDER BY `Patrimônio`";
    $valores = [$categoria, $categoria];
    $categorias = $pdo->query("SELECT DISTINCT `Categoria` AS valor, `Categoria` AS nome
                               FROM vw_equipamentos_disponiveis
                               ORDER BY 1")->fetchAll();
}

$stmt = $pdo->prepare($sql);
$stmt->execute($valores);
$equipamentos = $stmt->fetchAll();

require "includes/cabecalho.php";
?>
<form class="formulario" method="GET">
    <label>Categoria
        <select name="categoria">
            <option value="">Todas</option>
            <?php foreach ($categorias as $c) { ?>
                <option value="<?= h($c["valor"]) ?>" <?= $categoria == $c["valor"] ? "selected" : "" ?>><?= h($c["nome"]) ?></option>
            <?php } ?>
        </select>
    </label>
    <?php if ($perfil == 4) { ?>
        <label>Estado
            <select name="estado">
                <option value="">Todos</option>
                <?php foreach ($estados as $s) { ?>
                    <option value="<?= $s["id"] ?>" <?= $estado == $s["id"] ? "selected" : "" ?>><?= h($s["nome"]) ?></option>
                <?php } ?>
            </select>
        </label>
    <?php } ?>
    <button class="botao" type="submit">Filtrar</button>
</form>
<table class="tabela">
    <tr>
        <th>Equipamento</th>
        <th>Categoria</th>
        <?php if ($perfil == 4) { ?>
            <th>Estado</th>
            <th>Com quem está</th>
            <th>Devolução prevista</th>
            <th>Atraso (dias)</th>
        <?php } ?>
    </tr>
    <?php foreach ($equipamentos as $e) { ?>
        <tr>
            <td><?= h($e["etiqueta"]) ?></td>
            <td><?= h($e["categoria"]) ?></td>
            <?php if ($perfil == 4) { ?>
                <td><?= h($e["estado"]) ?></td>
                <td><?= h($e["matricula"] ?? "-") ?></td>
                <td><?= $e["data_prevista"] ? date("d/m/Y", strtotime($e["data_prevista"])) : "-" ?></td>
                <td class="<?= $e["atraso"] > 0 ? "atraso" : "" ?>"><?= $e["atraso"] ?? "-" ?></td>
            <?php } ?>
        </tr>
    <?php } ?>
</table>
<?php require "includes/rodape.php"; ?>