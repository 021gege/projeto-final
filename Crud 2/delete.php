<?php
include('db.php');

$id = $_GET['id'];
$sql = "DELETE FROM Agenda_Reserva WHERE IdReserva=$id";

if($conn->query($sql)){
    echo "<script>alert('Reserva excluída com sucesso!'); location.href='index.php';</script>";
} else {
    echo "<script>alert('Erro ao excluir: " . $conn->error . "'); location.href='index.php';</script>";
}
?>
