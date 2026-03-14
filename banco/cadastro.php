<?php

include __DIR__ . '/db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); 

    $sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome','$email','$senha')";

    if ($conn->query($sql) === TRUE){
        echo "Cadastro realizado com sucesso! <a href='listar.php'>Ver usuários</a>";
    } else {
        echo "Erro: " . $conn->error;
    }  
}

?>

<link rel="stylesheet" href="style.css">

<h2>Cadastro de Usuario</h2>
<form method="POST" action="">
    Nome:<br>
    <input type="text" name="nome" required><br><br>
    Email:<br>
    <input type="email" name="email" required><br><br>
    Senha:<br>
    <input type="password" name="senha" required><br><br>
    <input type="submit" value="Cadastrar">
</form>