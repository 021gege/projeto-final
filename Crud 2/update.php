<?php include('db.php');

$id = $_GET['id'];
$sql = "SELECT * FROM Agenda_Reserva WHERE IdReserva=$id";
$res = $conn->query($sql);
$row = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Reserva</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 col-md-6">
    <div class="card shadow-lg">
        <div class="card-header bg-warning">
            <h4 class="mb-0">Editar Reserva</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Status</label>
                    <input type="text" name="status" class="form-control" value="<?= $row['Status'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Data Início</label>
                    <input type="date" name="datainicio" class="form-control" value="<?= $row['DataInicio'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Data Fim</label>
                    <input type="date" name="datafim" class="form-control" value="<?= $row['DataFim'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Usuário</label>
                    <select name="idusuario" class="form-select" required>
                        <?php
                        $usuarios = $conn->query("SELECT * FROM Usuario");
                        while($u = $usuarios->fetch_assoc()){
                            $sel = ($u['IdUsuario'] == $row['IdUsuario']) ? "selected" : "";
                            echo "<option value='{$u['IdUsuario']}' $sel>{$u['Nome']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="text-end">
                    <button type="submit" name="atualizar" class="btn btn-warning">Atualizar</button>
                    <a href="index.php" class="btn btn-secondary">Voltar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
if(isset($_POST['atualizar'])){
    $status = $_POST['status'];
    $datainicio = $_POST['datainicio'];
    $datafim = $_POST['datafim'];
    $idusuario = $_POST['idusuario'];

    $sql = "UPDATE Agenda_Reserva 
            SET Status='$status', DataInicio='$datainicio', DataFim='$datafim', IdUsuario='$idusuario'
            WHERE IdReserva=$id";

    if($conn->query($sql)){
        echo "<script>alert('Reserva atualizada com sucesso!'); location.href='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Erro: " . $conn->error . "</div>";
    }
}
?>
</body>
</html>
