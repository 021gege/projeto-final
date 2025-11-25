<?php include('db.php'); ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Reservas da Agenda</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Reservas da Agenda</h4>
            <a href="create.php" class="btn btn-light btn-sm">+ Nova Reserva</a>
        </div>
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Status</th>
                        <th>Data Início</th>
                        <th>Data Fim</th>
                        <th>Usuário</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT a.IdReserva, a.Status, a.DataInicio, a.DataFim, u.Nome 
                            FROM Agenda_Reserva a 
                            JOIN Usuario u ON a.IdUsuario = u.IdUsuario";
                    $result = $conn->query($sql);

                    while($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= $row['IdReserva'] ?></td>
                        <td><?= $row['Status'] ?></td>
                        <td><?= date('d/m/Y', strtotime($row['DataInicio'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($row['DataFim'])) ?></td>
                        <td><?= $row['Nome'] ?></td>
                        <td>
                            <a href="update.php?id=<?= $row['IdReserva'] ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="delete.php?id=<?= $row['IdReserva'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Excluir esta reserva?')">Excluir</a>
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
