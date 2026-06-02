<!-- Serve para destruir a sessão, fazer logout do usuario. -->
<?php

    session_start();
    // Destrói a sessão no servidor
    session_destroy();
    // Redireciona o usuário
    header("Location: ../index.php");
    exit();

?>