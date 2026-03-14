<?php
include 'db.php'; 

if(isset($_GET['busca'])){
    $busca = $_GET['busca'];
    $sql = "SELECT id, nome, email FROM usuarios WHERE nome LIKE '%$busca%'";
}else{
    $sql = "SELECT id, nome, email FROM usuarios";
}

$result = $conn->query($sql);
?>

<link rel="stylesheet" href="style.css">

<h2>Usuários cadastrados</h2>


<form method="GET">
Buscar usuário:
<input type="text" name="busca">
<input type="submit" value="Buscar">
</form>

<br>


<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Ações</th>
      
    </tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['nome']."</td>
                <td>".$row['email']."</td>
                <td>
                    <a href='editar.php?id=".$row['id']."'>Editar</a>
                     <a href='excluir.php?id=".$row['id']."'>Excluir</a>
                </td>
              
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>Nenhum usuário cadastrado</td></tr>";
}
?>

</table>

<br>
<a href="cadastro.php">Cadastrar novo usuário</a>