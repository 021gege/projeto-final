<?php include('db.php'); ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Novo Item</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 col-md-6">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Cadastrar Novo Item</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Status</label>
                    <input type="text" name="status" maxlength="12" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Nome</label>
                    <input type="text" name="nome" maxlength="100" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Tipo</label>
                    <select name="tipo" class="form-select" required>
                        <option value="">Selecione...</option>
                        <option value="equipamento">Equipamento</option>
                        <option value="sala">Sala</option>
                        <option value="outros">Outros</option>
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
    $nome = $_POST['nome'];
    $tipo = $_POST['tipo'];

    $sql = "INSERT INTO Item (Status, Nome, Tipo) VALUES ('$status', '$nome', '$tipo')";
    if($conn->query($sql)){
        echo "<script>alert('Item cadastrado com sucesso!'); location.href='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Erro: " . $conn->error . "</div>";
    }
}
?>
</body>
</html>
