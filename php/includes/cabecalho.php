<?php
$paginaAtual = basename($_SERVER["SCRIPT_NAME"]);

$menu = [
    "painel.php" => "Painel",
    "emprestimos.php" => "Empréstimos"
];

if ($perfil == 4) {
    $menu["equipamentos.php"] = "Equipamentos";
    $menu["categorias.php"] = "Categorias";
    $menu["usuarios.php"] = "Usuários";
    $menu["importacao.php"] = "Importar lote";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="theme-color" content="#140d36">
        <title><?= $titulo ?> | Help Desk</title>
        <link rel="icon" href="../assets/icon/favicon.svg" type="image/svg+xml">
        <link rel="stylesheet" href="../assets/css/style.css">
        <link rel="stylesheet" href="../assets/css/app.css">
    </head>
    <body>
        <div class="background" aria-hidden="true">
            <div class="arc arc-top"></div>
            <div class="arc arc-bottom"></div>
        </div>
        <header class="topo">
            <a class="marca" href="painel.php">
                <svg viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <path d="M5 17v-3a11 11 0 0 1 22 0v3M25 23c0 4-3 6-8 6" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/>
                    <rect x="2" y="14" width="7" height="10" rx="3.5" fill="currentColor"/>
                    <rect x="23" y="14" width="7" height="10" rx="3.5" fill="currentColor"/>
                    <rect x="13" y="26" width="7" height="4" rx="2" fill="currentColor"/>
                </svg>
                <span>Help Desk</span>
            </a>
            <nav class="menu">
                <?php foreach ($menu as $arquivo => $nome) { ?>
                    <a href="<?= $arquivo ?>" class="<?= $paginaAtual == $arquivo ? "ativo" : "" ?>"><?= $nome ?></a>
                <?php } ?>
            </nav>
            <div class="conta">
                <div class="conta-dados">
                    <strong><?= h($_SESSION["nome"]) ?></strong>
                    <small><?= $perfil == 4 ? "Administrador" : "Estagiário" ?></small>
                </div>
                <a class="sair" href="logout.php">Sair</a>
            </div>
        </header>
        <main class="conteudo">
            <h1><?= $titulo ?></h1>
            <?php if (!empty($erro)) { ?>
                <p class="aviso erro"><?= h($erro) ?></p>
            <?php } ?>
            <?php if (!empty($sucesso)) { ?>
                <p class="aviso sucesso"><?= h($sucesso) ?></p>
            <?php } ?>