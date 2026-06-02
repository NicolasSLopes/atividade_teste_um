<?php

// Inicia a sessão para podermos guardar informações do usuário logado.
session_start();
if(!isset($_SESSION["usuario"])){
    header("Location: ../index.php");
    exit();
}

// Faz a inclusão do arquivo e conecta com o banco de dados.
include("../infra/db/connect.php");

// Faz o envio de usuario e senha para o banco de dados.
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $novoUsuario = $_POST['usuario'];
    $novaSenha = $_POST['senha'];

    // Insere os dados enviados na tabela usuarios, coluna usuario e senha.
    $sql = "INSERT INTO usuarios (usuario,senha) 
    VALUES ('$novoUsuario','$novaSenha')";  

    // Executa a query no banco de dados e insere o resultado de sucesso no html.
    if($conn->query($sql) === TRUE){
        echo "<script> alert('Usuário cadastrado com sucesso!')</script>";
    }else{
        echo "<script> alert('Erro ao cadastrar')</script>";
    }

};

?>

<!-- Formulário de cadastro -->

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <!-- Puxa o usuario que foi cadastrado -->
    <h3>Bem-Vindo! <?php echo $_SESSION["usuario"]; ?></h3>
    <a href="logout.php"> Sair</a>

    <hr>
    <h4>Cadastro de Novo Usuário.</h4>
    <form method="POST">
        <label>Usuário:</label>
        <input type="text" name="usuario">
        <br>
        <label>Senha:</label>
        <input type="password" name="senha">
        <br>

        <!-- Código PHP para mostrar a mensagem de erro na tela -->
        <?php

            // Se tiver erro escreve a mensagem de erro na tela.
            if(isset($erro)){
                echo $erro;
            };
        
        ?>
        <br>
        <button type="submit">Cadastrar</button>
    </form>
    <hr>
    <?php
    
    //Inclui o Usuario e senha digitados no formulario e envia para table.php
    include("components/table.php")

    ?>



</body>
</html>