<?php
require_once "../config/sessao.php";

somenteAdministrador($perfil);

$titulo = "Importar lote de patrimônio";
$erro = "";
$sucesso = "";
$problemas = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $arquivo = $_FILES["arquivo"]["tmp_name"] ?? "";

    if (!$arquivo) {
        $erro = "Selecione um arquivo CSV.";
    } else {
        $novos = 0;
        $atualizados = 0;
        $linha = 0;
        $leitura = fopen($arquivo, "r");

        $sql = "INSERT INTO tbl_equipamentos (patrimonio, descricao, id_categoria, id_estado)
                VALUES (?, ?, ?, ?) AS novo
                ON DUPLICATE KEY UPDATE descricao = novo.descricao,
                                        id_categoria = novo.id_categoria,
                                        id_estado = IF(tbl_equipamentos.id_estado = 2, 2, novo.id_estado)";
        $upsert = $pdo->prepare($sql);
        $buscaCategoria = $pdo->prepare("SELECT id FROM tbl_categoria WHERE nome = ?");
        $buscaEstado = $pdo->prepare("SELECT id FROM tbl_estado_equipamento WHERE nome = ? AND id <> 2");

        while (($dados = fgetcsv($leitura, 1000, ";")) !== false) {
            $linha++;
            $dados[0] = ltrim($dados[0], "\xEF\xBB\xBF");

            // a primeira linha pode ser o cabeçalho
            if ($linha == 1 && !is_numeric($dados[0])) {
                continue;
            }

            // planilhas do Excel costumam salvar em ISO-8859-1
            $dados = array_map(fn($c) => mb_check_encoding($c, "UTF-8") ? $c : mb_convert_encoding($c, "UTF-8", "ISO-8859-1"), $dados);
            [$patrimonio, $descricao, $categoria, $estado] = array_pad($dados, 4, "");
            $buscaCategoria->execute([trim($categoria)]);
            $idCategoria = $buscaCategoria->fetchColumn();
            $buscaEstado->execute([trim($estado) ?: "Disponível"]);
            $idEstado = $buscaEstado->fetchColumn();

            if (!is_numeric($patrimonio) || $patrimonio < 1 || $patrimonio > 65535) {
                $problemas[] = "Linha $linha: patrimônio inválido.";
            } elseif (!$idCategoria) {
                $problemas[] = "Linha $linha: categoria '$categoria' não existe.";
            } elseif (!$idEstado) {
                $problemas[] = "Linha $linha: estado '$estado' inválido (use Disponível ou Manutenção).";
            } else {
                $upsert->execute([$patrimonio, trim($descricao), $idCategoria, $idEstado]);
                // rowCount: 1 = inserido, 2 = atualizado
                if ($upsert->rowCount() == 1) {
                    $novos++;
                } elseif ($upsert->rowCount() == 2) {
                    $atualizados++;
                }
            }
        }

        fclose($leitura);
        $sucesso = "Importação concluída: $novos novos e $atualizados atualizados.";
    }
}

require "includes/cabecalho.php";
?>
<p>Arquivo CSV separado por ponto e vírgula, com as colunas: patrimonio;descricao;categoria;estado. Patrimônios que já existem são atualizados, sem duplicar.</p>
<form class="formulario" method="POST" enctype="multipart/form-data">
    <label>Arquivo CSV
        <input type="file" name="arquivo" accept=".csv,.txt" required>
    </label>
    <button class="botao" type="submit">Importar</button>
</form>
<?php if ($problemas) { ?>
    <h2>Linhas ignoradas</h2>
    <ul>
        <?php foreach ($problemas as $p) { ?>
            <li><?= h($p) ?></li>
        <?php } ?>
    </ul>
<?php } ?>
<?php require "includes/rodape.php"; ?>
