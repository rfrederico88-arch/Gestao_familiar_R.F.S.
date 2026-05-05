<?php include 'conexao.php'; ?>
<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Consanguinidade</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="mb-3">🧬 Verificar Consanguinidade</h3>

        <form method="POST">
            <div class="mb-3">
                <label>ID Pessoa 1</label>
                <input type="number" name="p1" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>ID Pessoa 2</label>
                <input type="number" name="p2" class="form-control" required>
            </div>

            <button class="btn btn-danger">Verificar</button>
            <a href="index.php" class="btn btn-secondary">Voltar</a>
        </form>

<?php

function obter_ancestrais($conn, $id, &$lista = []) {
    $sql = "SELECT pai_id, mae_id FROM pessoa WHERE id = $id";
    $query = $conn->query($sql);
    
    if ($query && $res = $query->fetch_assoc()) { // Verifica se a query retornou algo[cite: 10]
        if (!empty($res['pai_id'])) {
            $lista[] = $res['pai_id'];
            obter_ancestrais($conn, $res['pai_id'], $lista);
        }
        if (!empty($res['mae_id'])) {
            $lista[] = $res['mae_id'];
            obter_ancestrais($conn, $res['mae_id'], $lista);
        }
    }
    return $lista;
}

// 🚀 Processamento
if ($_POST) {

    $p1 = $_POST['p1'];
    $p2 = $_POST['p2'];

    // Verificar se existem
    $check1 = $conn->query("SELECT nome FROM pessoa WHERE id=$p1")->fetch_assoc();
    $check2 = $conn->query("SELECT nome FROM pessoa WHERE id=$p2")->fetch_assoc();

    if (!$check1 || !$check2) {
        echo "<div class='alert alert-danger mt-3'>❌ IDs inválidos!</div>";
    } 
    elseif ($p1 == $p2) {
        echo "<div class='alert alert-warning mt-3'>⚠️ Mesma pessoa!</div>";
    }
    else {

        // Buscar ancestrais
        $a1 = obter_ancestrais($conn, $p1);
        $a2 = obter_ancestrais($conn, $p2);

        // Remover duplicados
        $a1 = array_unique($a1);
        $a2 = array_unique($a2);

        // Interseção
        $comum = array_intersect($a1, $a2);

        echo "<hr>";

        echo "<h5>Resultado:</h5>";

        if (!empty($comum)) {

            echo "<div class='alert alert-danger'>";
            echo "⚠️ Existe consanguinidade!<br>";
            echo "<small>Possuem ancestrais em comum.</small>";
            echo "</div>";

            // Mostrar IDs em comum
            echo "<p><strong>Ancestrais comuns (IDs):</strong> ";
            echo implode(", ", $comum);
            echo "</p>";

        } else {

            echo "<div class='alert alert-success'>";
            echo "✔️ Não existe consanguinidade próxima.";
            echo "</div>";
        }
    }
}
?>

    </div>
</div>

</body>
</html>