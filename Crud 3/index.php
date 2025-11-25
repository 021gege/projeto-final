<?php include('db.php'); ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Itens Cadastrados</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Lista de Itens</h4>
            <a href="create.php" class="btn btn-light btn-sm">+ Novo Item</a>
        </div>
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Status</th>
                        <th>Nome</th>
                        <th>Tipo</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM Item";
                    $result = $conn->query($sql);

                    while($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= $row['IdItem'] ?></td>
                        <td><?= $row['Status'] ?></td>
                        <td><?= $row['Nome'] ?></td>
                        <td><?= ucfirst($row['Tipo']) ?></td>
                        <td>
                            <a href="update.php?id=<?= $row['IdItem'] ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="delete.php?id=<?= $row['IdItem'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Excluir este item?')">Excluir</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
