<?php

    //se a sessão iniciar sem nenhum erro, redireciona para o index.
    session_start();
    if(!isset($_SESSION["usuario"])){
        header("Location: ../index.php");
        //fechar estrutura
        exit();
    }

    //uso do include para conectar com a pasta connect.php
    include("../infra/db/connect.php");

    
    // /Verifica se o formulário foi enviado pelo método POST
    if($_SERVER["REQUEST_METHOD"] == "POST"){

        // Recebe o nome de usuário digitado no formulário
        $novoUsuario = $_POST["usuario"];
        // Recebe a senha digitada no formulário
        $novaSenha = $_POST["senha"];

        // Comando SQL para inserir o usuário e a senha na tabela users
        $sql = "INSERT INTO users(username, password) VALUES ('$novoUsuario','$novaSenha')";

        // Executa o comando SQL no banco de dados
        if($conn->query($sql) === TRUE){

            // exibe mensagem caso aconteça algo
            echo "<script> alert('Usuário Cadastrado com Sucesso!');</script>";

        }else{
            echo "<script> alert('Erro: Usuário Não Cadastrado!');</script>";  
        }

    }

?>
<html lang="en">
<head>
    <title>Home</title>
    <link rel="stylesheet" href="../styles/style.css">
</head>
<body>

    <?php
    include("components/navbar.php")
    ?>

    <!-- Dizer bem vindo, + o nome de usuario na pagina inicial -->
    <h1>Bem vindo, <?php echo $_SESSION["usuario"]; ?> </h1>

    <!-- link de sair baseado na pagina logout -->
    <a href="logout.php">Sair</a>

    <hr>
    <h3>Cadastrar Novos Usuários</h3>
    <form method="POST">

        <!-- estrutura basica de formulario -->
        <label>Usuario</label>
        <input type="text" name="usuario"> <br>
        <label>Senha</label>
        <input type="password" name="senha"> <br>
        <br>
        <button type="submit">cadastrar</button>
    </form>

    <hr>

    <?php
    //inclui a pasta de componentes
    include("components/table.php")
    ?>


</body>
</html>