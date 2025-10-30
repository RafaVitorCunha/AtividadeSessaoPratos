<?php

require_once(__DIR__ . "/controller/PratoController.php");
require_once(__DIR__ . "/model/Prato.php");

//Receber o erro



$pratoCont = new PratoController();
$pratos = $pratoCont->buscarPratosSession();
print_r($pratos);






include_once(__DIR__ . "/view/include/header.php");
?>

<a class="btn btn-success" href="view/inserir.php">Inserir</a>
<a class="btn btn-primary" href="view/alterar.php">Alterar</a>
<a class="btn btn-danger" href="view/excluir.php">Remover</a>

<!-- Mostrar os Pratos -->
 


<!-- Mostrar os Erro -->



<?php 
    include_once(__DIR__ . "/view/include/footer.php");
?>