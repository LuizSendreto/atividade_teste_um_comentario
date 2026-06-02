<?php

    // iniciar sessão
    session_start();

    // destruir sessão
    session_destroy();
     
    //redireciona para a paginado index
    header("Location: ../index.php");
    exit();

?>