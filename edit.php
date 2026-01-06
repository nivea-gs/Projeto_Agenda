<?php

include_once "config/connection.php";
include_once "config/process.php";
include_once "templates/header.php";
include_once "templates/backbtn.php";

// Recebe os dados do banco
$contato = $data;

?>

<div class="container-edit">
    <h2 class="agenda">Editar contato</h2>

    <form action="config/process.php?action=update" method="POST">
        <input type="hidden" name="id" value=" <?= $contato['id'] ?> ">

        <div class="mb-3">
            <label>Nome:</label>
            <input type="text" name="nome" value=" <?= $contato['nome'] ?> " class="form-control">
        </div>

        <div class="mb-3">
            <label>Telefone:</label>
            <input type="text" name="telefone" value=" <?= $contato['telefone'] ?> " class="form-control">
        </div>

        <div class="mb-3">
            <label>Observações:</label>
            <textarea name="observacoes" class="form-control"> <?= $contato['observacoes'] ?> </textarea>
        </div>

        <button class="btn btn-ligth btn-slv">Salvar</button>
    </form>
</div>


<?php include_once "templates/footer.php"; ?>