<?php
session_start();
include_once "connection.php";

// Verifica se existe um ID na URL
if(!empty($_GET["id"])){

    $id = $_GET["id"];

    // Buscar 1 contato
    $sql = "SELECT * FROM contatos WHERE id = :id";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(":id", $id);

    $stmt->execute();

    $data = $stmt->fetch(PDO::FETCH_ASSOC);

} else {
    
    // Se não encontrar o ID, busca TODOS os contatos

    $id = 0;
    $sql = "SELECT * FROM contatos WHERE id > :id";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(":id", $id);

    $stmt->execute();

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

}
  
// Verificar a existência de um parâmetro na URL
if(isset($_GET["action"])){
    $action = $_GET["action"];
} else{
    $action = null;
}

/* CREATE */
if($action === "create"){

    // Recebe os dados enviados pelo formulário
    $data = $_POST;

    // Verificação se o botão de formulário foi clicado
    if(isset($data["formulario"]) && $data["formulario"] === "cadastrar"){

        $nome = $_POST["nome"];
        $telefone = $_POST["telefone"];
        $observacoes = $_POST["observacoes"];


        $stmt = $conn->prepare("INSERT INTO contatos (nome, telefone, observacoes) VALUES (:nome, :telefone, :observacoes)");

        $stmt->bindParam(":nome", $nome);
        $stmt->bindParam(":telefone", $telefone);
        $stmt->bindParam(":observacoes", $observacoes);

        if($stmt->execute()){

            // Mensagem de sucesso
            $_SESSION["status"] = "Contato cadastrado com sucesso!";

            // Redireciona o navegador do usuário para outra página (index.php)
            header("Location: ../index.php?create=true");

        } else{
            echo "Erro ao cadastrar contato!";
        }

    }

}

/* UPDATE */
if($action == "update"){

    $id = $_POST["id"];
    $nome = $_POST["nome"];
    $telefone = $_POST["telefone"];
    $observacoes = $_POST["observacoes"];

    $stmt = $conn->prepare("UPDATE contatos SET nome = :nome, telefone = :telefone, observacoes = :observacoes WHERE id = :id");

    $stmt->bindParam(":nome", $nome);
    $stmt->bindParam(":telefone", $telefone);
    $stmt->bindParam(":observacoes", $observacoes);
    $stmt->bindParam(":id", $id);

    if($stmt->execute()){

        $_SESSION["status"] = "Contato atualizado com sucesso!";
        header("Location: ../index.php");

    } else{
        echo "Erro ao editar contato!";
    }
        
}


/* DELETE */

if($action == "delete"){

    $id = $_GET["id"];
    $stmt = $conn->prepare("DELETE FROM contatos WHERE id = :id");

    $stmt->bindParam(":id", $id);

    if($stmt->execute()){

        $_SESSION["status"] = "Contato excluído com sucesso!";
        header("Location: ../index.php?delete=true");

    } else{
        echo "Erro ao excluir contato";
    }

}



?>