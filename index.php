<?php

include_once "config/process.php";
include_once "templates/header.php";

// Recebe os dados do banco
$contatos = $data;

?>

<div class="container">

    <div class="d-flex justify-content-beetween mb-3">
        <h2 class="agenda">Minha Agenda</h2>
    </div>

    <div class="exib-msg">
        <?php if(isset($_SESSION["status"])): ?>

            <!-- Exibe a mensagem na tela para o usuário -->
            <?php echo $_SESSION["status"]; 

            // Depois de mostrar a mensagem, apagamos ela da sessão
            // pra não ficar aparecendo novamente quando recarregar a página
            unset($_SESSION["status"]); ?>

        <?php endif; ?>
    </div>
    
    <div class="container-body">

        <?php if(count($contatos) > 0):?>

        <table class="table">
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Telefone</th>
            </tr>

            <?php foreach($contatos as $contato): ?>
            <tr>
                <td> <?= $contato['id']; ?> </td>
                <td> <?= $contato['nome']; ?> </td>
                <td> <?= $contato['telefone']; ?> </td>
                <td> 
                    <a class="olho" href="show.php?id= <?= $contato['id']; ?>"><ion-icon name="eye-outline"></ion-icon></a> 
                    <a href="edit.php?id= <?= $contato['id']; ?>"><ion-icon name="pencil-outline"></ion-icon></a> 
                    <a class= "lixeira" href="config/process.php?action=delete&id= <?= $contato['id']; ?>"><ion-icon name="trash-outline"></ion-icon></a> 
                </td>     
            </tr>
            <?php endforeach; ?>

        </table>

    <?php else: ?>
        
        <p class="p-ctt">Você ainda não possui nenhum contato, <a href="create.php">clique aqui para adicionar um novo contato.</a> </p>

    <?php endif; ?>
    

    </div>
</div>

<?php include_once "templates/footer.php"; ?>
