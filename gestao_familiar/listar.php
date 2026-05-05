<?php include 'conexao.php'; ?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<?php include 'navbar.php'; ?>
</head>

<body class="bg-light">

<div class="container mt-5">
    <h3>Lista de Pessoas</h3>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Idade</th>
                <th>Estado Civil</th>
                <th>Bilhete</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $res = $conn->query("SELECT * FROM pessoa");

        while ($row = $res->fetch_assoc()) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nome']}</td>
                <td>{$row['idade']}</td>
                <td>{$row['estado_civil']}</td>
                <td>
            <a href='pdf.php?id={$row['id']}' class='btn btn-sm btn-danger btn-sm'>
                bilhete
            </a>
        </td>
            </tr>";
        }
        ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-secondary">Voltar</a>
</div>

</body>
</html>
