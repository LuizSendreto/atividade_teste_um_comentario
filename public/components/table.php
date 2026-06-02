<!-- Título da tabela -->
<h3>Usuários Cadastrados</h3>

<!-- Criação da tabela -->
<table border="1" cellpadding="3">

<!-- Cabeçalho da tabela -->
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Senha</th>
    </tr>

    <?php
    
    // Comando SQL para buscar todos os usuários cadastrados
    $sqlUsuarios = "SELECT * FROM users";
      // Executa a consulta no banco de dados
    $resultadoUsuarios = $conn->query($sqlUsuarios);
    
     // Percorre todos os registros retornados pela consulta
    while($linha = $resultadoUsuarios->fetch_assoc()){

         // Exibe cada usuário em uma linha da tabela
        echo "
        <tr>
            <td>" . $linha["id"]."</td>
            <td>" . $linha["username"]."</td>
            <td>" . $linha["password"]."</td>
        </tr>
        ";

    }


    ?>

</table>