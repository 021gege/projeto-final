<?php include('db.php');

$id = $_GET['id'];
$sql = "SELECT * FROM Item WHERE IdItem=$id";
$res = $conn->query($sql);
$row = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Item</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 col-md-6">
    <div class="card shadow-lg">
        <div class="card-header bg-warning">
            <h4 class="mb-0">Editar Item</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Status</label>
                    <input type="text" name="status" class="form-control" value="<?= $row['Status'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Nome</label>
                    <input type="text" name="nome" class="form-control" value="<?= $row['Nome'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Tipo</label>
                    <select name="tipo" class="form-select" required>
                        <option value="equipamento" <?= $row['Tipo']=='equipamento'?'selected':'' ?>>Equipamento</option>
                        <option value="sala" <?= $row['Tipo']=='sala'?'selected':'' ?>>Sala</option>
                        <option value="outros" <?= $row['Tipo']=='outros'?'selected':'' ?>>Outros</option>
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
    $nome = $_POST['nome'];
    $tipo = $_POST['tipo'];

    $sql = "UPDATE Item SET Status='$status', Nome='$nome', Tipo='$tipo' WHERE IdItem=$id";

    if($conn->query($sql)){
        echo "<script>alert('Item atualizado com sucesso!'); location.href='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Erro: " . $conn->error . "</div>";
    }
}
?>
</body>
</html>
