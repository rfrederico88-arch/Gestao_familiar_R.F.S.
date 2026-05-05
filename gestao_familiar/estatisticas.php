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
        <h3>📊 Estatísticas</h3>

<?php
// Pirâmide etária
$c = $conn->query("SELECT COUNT(*) as t FROM pessoa WHERE idade < 18")->fetch_assoc()['t'];
$j = $conn->query("SELECT COUNT(*) as t FROM pessoa WHERE idade BETWEEN 18 AND 35")->fetch_assoc()['t'];
$a = $conn->query("SELECT COUNT(*) as t FROM pessoa WHERE idade BETWEEN 36 AND 65")->fetch_assoc()['t'];
$i = $conn->query("SELECT COUNT(*) as t FROM pessoa WHERE idade > 65")->fetch_assoc()['t'];

// Dependência
$dep = $conn->query("SELECT COUNT(*) as t FROM pessoa WHERE idade < 18 OR idade > 65")->fetch_assoc()['t'];
$ativos = $conn->query("SELECT COUNT(*) as t FROM pessoa WHERE idade BETWEEN 18 AND 65")->fetch_assoc()['t'];
$taxa = ($ativos > 0) ? $dep / $ativos : 0;

// Média filhos
$res = $conn->query("
SELECT COUNT(*) as filhos, pai_id 
FROM pessoa 
WHERE pai_id IS NOT NULL 
GROUP BY pai_id
");

$total = 0;
$casais = 0;

while ($row = $res->fetch_assoc()) {
    $total += $row['filhos'];
    $casais++;
}

$media = ($casais > 0) ? $total / $casais : 0;
?>

<div class="row text-center">

    <div class="col-md-3">
        <div class="card bg-primary text-white p-3">
            Crianças<br><strong><?php echo $c; ?></strong>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white p-3">
            Jovens<br><strong><?php echo $j; ?></strong>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-dark p-3">
            Adultos<br><strong><?php echo $a; ?></strong>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-danger text-white p-3">
            Idosos<br><strong><?php echo $i; ?></strong>
        </div>
    </div>

</div>

<hr>

<p><strong>Taxa de Dependência:</strong> <?php echo round($taxa,2); ?></p>
<p><strong>Média de Filhos:</strong> <?php echo round($media,2); ?></p>

<a href="index.php" class="btn btn-secondary">Voltar</a>

    </div>
</div>

</body>
</html>