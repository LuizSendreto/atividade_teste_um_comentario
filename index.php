<?php

// iniciar sessão no servidor
session_start();

//incluir conexão com o banco
include("infra/db/connect.php");

// Utilizei o metodo post para enviar o formulario
if($_SERVER["REQUEST_METHOD"] == "POST"){

    // variaveis enviadas para o formulario 
    $usuario = $_POST["usuario"];
    $senha = $_POST["senha"];

    //ira aparecer no console
    echo "<script> console.log('usuario captado com sucesso $usuario') </script>";
    echo "<script> console.log('senha captado com sucesso $senha') </script>";

    //ira selecionar no banco o username for usuario e password for senha
    $sql = "SELECT * FROM users WHERE username ='$usuario' AND password ='$senha'";

    //para executar uma instrução em sql direta no banco de dados
    $resultado = $conn -> query($sql);

    //verifica se retornou algum resultado
    if($resultado->num_rows > 0){
        $_SESSION["usuario"] = $usuario;
        header("Location: public/home.php");
        exit();
    }else{
        $erro = "Usuário ou senha inválidos.";
    }
}
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Login</title>
    <link rel="stylesheet" href="styles/style.css">

</head>
<body>
    <!-- vai puxar a navbar dos components para essa pagina -->
    <?php
    include("public/components/navbar.php")
    ?>
    <h1>Tela de Login - PHP</h1>
    <form method="POST">

        <!-- tabela de formulario -->
        <label>Usuario</label>
        <input type="text" name="usuario"> <br>
        <label>Senha</label>
        <input type="password" name="senha"> <br>
        <?php
        
        // se houver algum erro sera exibido
        if(isset($erro)){
            echo $erro;
        }
        
        ?>
        <br>

        <!-- botao de entrar -->
        <button type="submit">Entrar</button>
    </form>
</body>
</html>