<!DOCTYPE html>
<html>
<head>
    <title>Gestão Familiar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <?php include 'navbar.php'; ?>


</head>


<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Sistema de Gestão Familiar</h2>

    <div class="row g-3">

        <div class="col-md-4">
            <a href="adicionar.php" class="btn btn-primary w-100">Adicionar Pessoa</a>
        </div>

        <div class="col-md-4">
            <a href="listar.php" class="btn btn-success w-100">Listar Pessoas</a>
        </div>

        <div class="col-md-4">
            <a href="pais.php" class="btn btn-warning w-100">Definir Pais</a>
        </div>

        <div class="col-md-4">
            <a href="casar.php" class="btn btn-info w-100">Casar</a>
        </div>

        <div class="col-md-4">
            <a href="estatisticas.php" class="btn btn-dark w-100">Estatísticas</a>
        </div>

        <div class="col-md-4">
            <a href="consanguinidade.php" class="btn btn-danger w-100">Consanguinidade</a>
        </div>

        <div class="col-md-4">
            <a href="exportar_excel.php" class="btn btn-secondary w-100">Exportar Excel</a>
        </div>

       
        

    </div>
</div>

</body>
</html>
