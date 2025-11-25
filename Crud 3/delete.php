<?php
include('db.php');

$id = $_GET['id'];
$sql = "DELETE FROM Item WHERE IdItem=$id";

if($conn->query($sql)){
    echo "<script>alert('Item excluído com sucesso!'); location.href='index.php';</script>";
} else {
    echo "<script>alert('Erro ao excluir: " . $conn->error . "'); location.href='index.php';</script>";
}
?>
