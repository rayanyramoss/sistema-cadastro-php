<?php

include 'db.php';
$id = $_GET['id'];

$sql = "SELECT* FROM usuarios WHERE id=$id";
$result=$conn->query($sql);
$usuario = $result->fetch_assoc();

if($_SERVER["REQUEST_METHOD"] == "POST"){

$nome= $_POST['nome'];
$email= $_POST['email'];

$sql = "UPDATE usuarios
        SET nome='$nome', email='$email'
        WHERE id=$id";
            if ($conn->query($sql) === TRUE){
        echo "Usuário atualizado com sucesso! <a href='listar.php'>Voltar</a>";
        exit;
    } else {
        echo "Erro: " . $conn->error;
    }


}
?>
<link rel="stylesheet" href="style.css">

<h2>Editar Usuário</h2>

<form method="POST">

Nome:<br>
<input type="text" name="nome" value="<?php echo $usuario['nome']; ?>" required><br><br>

Email:<br>
<input type="email" name="email" value="<?php echo $usuario['email']; ?>" required><br><br>

<input type="submit" value="Atualizar">

</form>