<!-- Tabela de usuarios -->
<h4>Usuários Cadastrados</h4>

<table border="1" cellpadding="3">

    <tr>
        <th>ID</th>
        <th>Usuário</th>
        <th>Senha</th>
    </tr>

    <?php
    
    // Cria uma query SQL para buscar todos os usuarios.
    $sqlTodosUsuarios = "SELECT * FROM usuarios";

    // Executa a query de busca de usuarios.
    $resultadoTodosUsuarios = $conn->query($sqlTodosUsuarios);

    // O while repete o bloco de código para cada linha do banco.
    // O fetch_assoc() transforma a linha atual em um array onde as chaves são os nomes das colunas.
    while($linha = $resultadoTodosUsuarios->fetch_assoc()){

    // Exibe o id, usuario e senha em html.
        echo "  <tr>
                    <td>". $linha['id'] . "</td>
                    <td>". $linha['usuario'] . "</td>
                    <td>". $linha['senha'] . "</td>
                </tr>
        ";

    }
    
    ?>

    


</table>