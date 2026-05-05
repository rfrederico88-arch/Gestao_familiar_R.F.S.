<?php 
include 'conexao.php'; // Conexão com o banco[cite: 9]

// Pega o ID da URL. Ex: imprimir_bilhete.php?id=1
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id == 0) {
    die("<div class='container mt-5 alert alert-danger'>Erro: ID não especificado. Volte à <a href='listar.php'>lista</a> e escolha uma pessoa.</div>");
}

// SQL avançado para buscar nomes em vez de IDs[cite: 4, 6, 17]
$sql = "SELECT p.*, 
        pai.nome as nome_pai, 
        mae.nome as nome_mae, 
        conj.nome as nome_conjuge
        FROM pessoa p
        LEFT JOIN pessoa pai ON p.pai_id = pai.id
        LEFT JOIN pessoa mae ON p.mae_id = mae.id
        LEFT JOIN pessoa conj ON p.conjuge_id = conj.id
        WHERE p.id = $id";

$res = $conn->query($sql);
$pessoa = $res->fetch_assoc();

if (!$pessoa) {
    die("<div class='container mt-5 alert alert-warning'>Indivíduo não encontrado no sistema.</div>");
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Bilhete Detalhado - <?php echo $pessoa['nome']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
            body { background-color: white !important; }
            .card { border: 2px solid #000 !important; }
        }
        .info-label { font-weight: bold; color: #555; }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary">🆔 Bilhete de Identidade Familiar</h2>
            <div class="no-print">
                <button onclick="window.print()" class="btn btn-primary">Salvar PDF</button>
                <a href="listar.php" class="btn btn-secondary">Voltar</a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Dados Pessoais -->
            <div class="col-12">
                <h5 class="border-bottom pb-2">Dados Pessoais</h5>
                <div class="row">
                    <div class="col-md-6">
                        <p><span class="info-label">Nome Completo:</span> <?php echo $pessoa['nome']; ?></p>
                        <p><span class="info-label">Idade:</span> <?php echo $pessoa['idade']; ?> anos</p>
                    </div>
                    <div class="col-md-6">
                        <p><span class="info-label">Estado Civil:</span> <?php echo $pessoa['estado_civil']; ?></p>
                        <p><span class="info-label">ID do Sistema:</span> #<?php echo $pessoa['id']; ?></p>
                    </div>
                </div>
            </div>

            <!-- Filiação (Baseado no seu arquivo pais.php) -->
            <div class="col-md-6">
                <h5 class="border-bottom pb-2">Filiação</h5>
                <p><span class="info-label">Pai:</span> <?php echo $pessoa['nome_pai'] ?? 'Não definido'; ?></p>
                <p><span class="info-label">Mãe:</span> <?php echo $pessoa['nome_mae'] ?? 'Não definida'; ?></p>
            </div>

            <!-- Relacionamento (Baseado no seu arquivo casar.php) -->
            <div class="col-md-6">
                <h5 class="border-bottom pb-2">Cônjuge</h5>
                <p><span class="info-label">Casado(a) com:</span> <?php echo $pessoa['nome_conjuge'] ?? 'Ninguém'; ?></p>
            </div>
        </div>

        <hr class="mt-5">
        <div class="text-center text-muted">
            <small>Este documento é um resumo gerado automaticamente pelo Sistema de Gestão Familiar.</small><br>
            <small>Data de emissão: <?php echo date('d/m/Y H:i:s'); ?></small>
        </div>
    </div>
</div>

</body>
</html>