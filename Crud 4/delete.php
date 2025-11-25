<?php
include('db.php');

$idreserva = $_GET['idreserva'];
$iditem = $_GET['iditem'];

$sql = "DELETE FROM Contem WHERE IdReserva=$idreserva AND IdItem=$iditem";

if($conn->query($sql)){
    echo "<script>alert('Vínculo removido com sucesso!'); location.href='index.php';</script>";
} else {
    echo "<script>alert('Erro ao excluir: " . $conn->error . "'); location.href='index.php';</script>";
}
?>
