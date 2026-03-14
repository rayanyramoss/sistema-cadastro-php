<?php

include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM usuarios WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: listar.php");
} else {
    echo "Erro ao excluir: " . $conn->error;
}

?>
