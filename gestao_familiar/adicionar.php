<?php include 'conexao.php'; ?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<?php include 'navbar.php'; ?>
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3 class="mb-3">Adicionar Pessoa</h3>

        <form method="POST">
            <div class="mb-3">
                <label>Nome</label>
                <input type="text" name="nome" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Apelido</label>
                <input type="text" name="apelido" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Idade</label>
                <input type="number" name="idade" class="form-control" required>
            </div>

            <button class="btn btn-primary" name="guardar">Guardar</button>
            <a href="index.php" class="btn btn-secondary">Voltar</a>
        </form>

        <?php
        if (isset($_POST['guardar'])) {

            $nome = $_POST['nome'];
            $apelido = $_POST['apelido'];
            $idade = $_POST['idade'];

            $stmt = $conn->prepare("INSERT INTO pessoa (nome, apelido, idade) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $nome, $apelido, $idade);
            $stmt->execute();

            echo "<div class='alert alert-success mt-3'>Pessoa adicionada com sucesso!</div>";
        }
        ?>
    </div>
</div>

</body>
</html>