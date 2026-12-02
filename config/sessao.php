<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: ../index.php");
    exit;
}

$perfil = $_SESSION["perfil"];

$acessos = [
    3 => ["estagiario", "estagiario01"],
    4 => ["root", "&tec77@info!"]
];

$pdo = new PDO(
    "mysql:host=localhost;dbname=helpdesk_etec_db;charset=utf8mb4",
    $acessos[$perfil][0],
    $acessos[$perfil][1]
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

function h($texto) {
    return htmlspecialchars($texto ?? "");
}

function somenteAdministrador($perfil) {
    if ($perfil != 4) {
        header("Location: painel.php");
        exit;
    }
}
