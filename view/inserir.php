<?php

require_once(__DIR__ . "/../controller/PratoController.php");
require_once(__DIR__ . "/../model/Prato.php");

$prato = new Prato(1, "Arroz", "100g de arroz");

$pratoCont = new PratoController();
$erro = $pratoCont->salvarPratoSession($prato);

if($erro)
    header("location: ../index.php?erro=" . $erro);
else 
    header("location: ../index.php");



/*

$prato = new Prato(2, "Feijão", "100g de feijão");
array_push($pratos, $prato);

$prato = new Prato(3, "Paleta Sete", "125g de carne bovina");
array_push($pratos, $prato);

print_r($pratos);
*/

