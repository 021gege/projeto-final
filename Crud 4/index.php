<?php include('db.php'); ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Itens em Reservas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Itens Vinculados às Reservas</h4>
            <a href="create.php" class="btn btn-light btn-sm">+ Novo Vínculo</a>
        </div>
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID Reserva</th>
                        <th>Status Reserva</th>
                        <th>Item</th>
                        <th>Tipo</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT c.IdReserva, a.Status AS StatusReserva, i.Nome AS NomeItem, i.Tipo
                            FROM Contem c
                            JOIN Agenda_Reserva a ON c.IdReserva = a.IdReserva
                            JOIN Item i ON c.IdItem = i.IdItem
                            ORDER BY c.IdReserva ASC";
                    $result = $conn->query($sql);

                    if($result->num_rows > 0):
                        while($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= $row['IdReserva'] ?></td>
                        <td><?= $row['StatusReserva'] ?></td>
                        <td><?= $row['NomeItem'] ?></td>
                        <td><?= ucfirst($row['Tipo']) ?></td>
                        <td>
                            <a href="delete.php?idreserva=<?= $row['IdReserva'] ?>&iditem=<?= $row['IdItem'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Remover este vínculo?')">Excluir</a>
                        </td>
                    </tr>
                    <?php
                        endwhile;
                    else:
                        echo "<tr><td colspan='5' class='text-center text-muted'>Nenhum vínculo encontrado.</td></tr>";
                    endif;
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
