<?php
    // Inicia a sessão para podermos guardar informações do usuário logado.
    session_start();

    // Faz a inclusão do arquivo e conecta com o banco de dados.
    include("infra/db/connect.php");

    // Verifica se o formulário foi enviado e se o botão foi clicado.
    if($_SERVER['REQUEST_METHOD'] == "POST"){

        // Pega o nome de usuário e senha que foi digitado no formulário.
        $usuario = $_POST["usuario"];
        $senha = $_POST["senha"];
        
        // Comando que serve para buscar usuario e senha do usuario selecionado.
        $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND senha = '$senha'";

        // Executa a query no banco de dados e guarda o resultado.
        $resultado = $conn->query($sql);

        // Se o resultado encontrar o usuario e senha em pelo menos uma linha.
        if ($resultado->num_rows > 0){
            // Salva o nome do usuário na sessão.
            $_SESSION["usuario"] = $usuario;
            // Redireciona o usuario para tela home.php.
            header("Location: public/home.php");
            exit();
        }else{
            // Se não encontrar o usuário cria uma mensagem de erro
            $erro = "Usuário ou senha inválidos!";
        }
    }
?>

<!-- Formulário de login -->

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Sistema de Login Simples</h1>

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
        <button type="submit">Entrar</button>
    </form>

</body>
</html>