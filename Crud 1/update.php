<?php include('db.php');

$id = $_GET['id'];
$sql = "SELECT * FROM Usuario WHERE IdUsuario=$id";
$res = $conn->query($sql);
$row = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Usuário</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 col-md-6">
    <div class="card shadow-lg">
        <div class="card-header bg-warning">
            <h4 class="mb-0">Editar Usuário</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Nome</label>
                    <input type="text" name="nome" class="form-control" value="<?= $row['Nome'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $row['Email'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Tipo</label>
                    <input type="text" name="tipo" class="form-control" value="<?= $row['Tipo'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Nova Senha</label>
                    <input type="password" name="senha" class="form-control">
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
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $tipo = $_POST['tipo'];
    $senha = $_POST['senha'];

    if(!empty($senha)){
        $senha = password_hash($senha, PASSWORD_DEFAULT);
        $sql = "UPDATE Usuario SET Nome='$nome', Email='$email', Tipo='$tipo', Senha='$senha' WHERE IdUsuario=$id";
    } else {
        $sql = "UPDATE Usuario SET Nome='$nome', Email='$email', Tipo='$tipo' WHERE IdUsuario=$id";
    }

    if($conn->query($sql)){
        echo "<script>alert('Usuário atualizado com sucesso!'); location.href='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Erro: " . $conn->error . "</div>";
    }
}
?>
</body>
</html>
