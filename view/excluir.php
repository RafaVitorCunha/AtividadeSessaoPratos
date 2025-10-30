<?php
require_once(__DIR__ . "/../util/config.php");
require_once(__DIR__ . "/../controller/PratoController.php");
require_once(__DIR__ . "/../model/Prato.php");

$pratoCont = new PratoController();
$pratoCont->apagarSessao();

header("location: ../index.php");



    # 1.    Fazer a página de inserir os dados e inicar a sessão.

    # 2.    Remover os dados da sessão com os metodos do Controller (que pega do Service).

    # 3.    Redirecionar pra página principal (index.php).