<?php include('db.php'); ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Nova Reserva</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 col-md-6">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Cadastrar Reserva</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Status</label>
                    <input type="text" name="status" maxlength="10" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Data Início</label>
                    <input type="date" name="datainicio" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Data Fim</label>
                    <input type="date" name="datafim" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Usuário</label>
                    <select name="idusuario" class="form-select" required>
                        <option value="">Selecione</option>
                        <?php
                        $usuarios = $conn->query("SELECT * FROM Usuario");
                        while($u = $usuarios->fetch_assoc()){
                            echo "<option value='{$u['IdUsuario']}'>{$u['Nome']}</option>";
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
    $status = $_POST['status'];
    $datainicio = $_POST['datainicio'];
    $datafim = $_POST['datafim'];
    $idusuario = $_POST['idusuario'];

    $sql = "INSERT INTO Agenda_Reserva (Status, DataInicio, DataFim, IdUsuario)
            VALUES ('$status', '$datainicio', '$datafim', '$idusuario')";
    if($conn->query($sql)){
        echo "<script>alert('Reserva cadastrada com sucesso!'); location.href='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Erro: " . $conn->error . "</div>";
    }
}
?>
</body>
</html>
