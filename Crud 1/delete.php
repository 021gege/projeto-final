<?php
include('db.php');

$id = $_GET['id'];
$sql = "DELETE FROM Usuario WHERE IdUsuario=$id";

if($conn->query($sql)){
    echo "<script>alert('Usuário excluído com sucesso!'); location.href='index.php';</script>";
} else {
    echo "<script>alert('Erro ao excluir: " . $conn->error . "'); location.href='index.php';</script>";
}
?>
