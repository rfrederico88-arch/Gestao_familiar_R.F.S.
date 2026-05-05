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
        <h3>👨‍👩‍👧 Definir Pais</h3>

        <form method="POST">
            <div class="mb-3">
                <label>ID do Filho</label>
                <input type="number" name="filho" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>ID do Pai</label>
                <input type="number" name="pai" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>ID da Mãe</label>
                <input type="number" name="mae" class="form-control" required>
            </div>

            <button class="btn btn-primary">Guardar</button>
            <a href="index.php" class="btn btn-secondary">Voltar</a>
        </form>

<?php
if ($_POST) {
    $filho = $_POST['filho'];
    $pai = $_POST['pai'];
    $mae = $_POST['mae'];

    if ($filho == $pai || $filho == $mae) {
        echo "<div class='alert alert-danger mt-3'>Erro: relação inválida!</div>";
    } else {
        $conn->query("UPDATE pessoa SET pai_id=$pai, mae_id=$mae WHERE id=$filho");
        echo "<div class='alert alert-success mt-3'>Pais definidos com sucesso!</div>";
    }
}
?>

    </div>
</div>

</body>
</html>