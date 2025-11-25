<?php include('db.php'); ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Vincular Item à Reserva</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 col-md-6">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Vincular Item à Reserva</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Reserva</label>
                    <select name="idreserva" class="form-select" required>
                        <option value="">Selecione...</option>
                        <?php
                        $reservas = $conn->query("SELECT IdReserva, Status FROM Agenda_Reserva ORDER BY IdReserva ASC");
                        while($r = $reservas->fetch_assoc()){
                            echo "<option value='{$r['IdReserva']}'>Reserva #{$r['IdReserva']} - {$r['Status']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Item</label>
                    <select name="iditem" class="form-select" required>
                        <option value="">Selecione...</option>
                        <?php
                        $itens = $conn->query("SELECT IdItem, Nome, Tipo FROM Item ORDER BY Nome ASC");
                        while($i = $itens->fetch_assoc()){
                            echo "<option value='{$i['IdItem']}'>{$i['Nome']} ({$i['Tipo']})</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="text-end">
                    <button type="submit" name="salvar" class="btn btn-success">Salvar</button>
                    <a href="index.php" class="btn btn-secondary">Voltar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
if(isset($_POST['salvar'])){
    $idreserva = $_POST['idreserva'];
    $iditem = $_POST['iditem'];

    $verifica = $conn->query("SELECT * FROM Contem WHERE IdReserva='$idreserva' AND IdItem='$iditem'");
    if($verifica->num_rows > 0){
        echo "<script>alert('Este item já está vinculado a essa reserva!');</script>";
    } else {
        $sql = "INSERT INTO Contem (IdReserva, IdItem) VALUES ('$idreserva', '$iditem')";
        if($conn->query($sql)){
            echo "<script>alert('Vínculo criado com sucesso!'); location.href='index.php';</script>";
        } else {
            echo "<div class='alert alert-danger'>Erro: " . $conn->error . "</div>";
        }
    }
}
?>
</body>
</html>
