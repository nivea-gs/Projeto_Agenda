<?php

include_once "config/process.php";
include_once "templates/header.php";
include_once "templates/backbtn.php";

// Recebe os dados do banco
$contato = $data;

?>


<div class="container-show">

    <p class="perfil"> <ion-icon name="person-circle-outline"></ion-icon> </p>
    <h2 class="show-nome agenda"> <?= $contato['nome'] ?> </h2>

    <div class="informacao-1">
        <p> <strong>Telefone:</strong></p>
        <p>  <?= $contato['telefone'] ?> </p>

        <p> <strong>Observações:</strong></p>
        <p> <?= $contato['observacoes'] ?> </p>
    </div>
    
</div>


<?php include_once "templates/footer.php"; ?>