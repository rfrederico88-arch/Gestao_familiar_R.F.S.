<?php include 'conexao.php'; ?>
<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="mb-3">💍 Casamento</h3>

        <form method="POST">
            <div class="mb-3">
                <label>ID Pessoa 1</label>
                <input type="number" name="p1" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>ID Pessoa 2</label>
                <input type="number" name="p2" class="form-control" required>
            </div>

            <button class="btn btn-primary">Casar</button>
            <a href="index.php" class="btn btn-secondary">Voltar</a>
        </form>

<?php
if ($_POST) {
    $p1 = $_POST['p1'];
    $p2 = $_POST['p2'];

    $r1 = $conn->query("SELECT idade, estado_civil FROM pessoa WHERE id=$p1")->fetch_assoc();
    $r2 = $conn->query("SELECT idade, estado_civil FROM pessoa WHERE id=$p2")->fetch_assoc();

    if (!$r1 || !$r2) {
        echo "<div class='alert alert-danger mt-3'>IDs inválidos!</div>";
    }
    elseif ($r1['idade'] < 18 || $r2['idade'] < 18) {
        echo "<div class='alert alert-danger mt-3'>Menores não podem casar!</div>";
    }
    elseif ($r1['estado_civil'] == 'Casado' || $r2['estado_civil'] == 'Casado') {
        echo "<div class='alert alert-warning mt-3'>Uma das pessoas já está casada!</div>";
    }
    else {
        $conn->query("UPDATE pessoa SET estado_civil='Casado', conjuge_id=$p2 WHERE id=$p1");
        $conn->query("UPDATE pessoa SET estado_civil='Casado', conjuge_id=$p1 WHERE id=$p2");

        echo "<div class='alert alert-success mt-3'>Casamento realizado com sucesso!</div>";
    }
}
?>

    </div>
</div>

</body>
</html>