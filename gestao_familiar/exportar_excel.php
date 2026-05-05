<?php
include 'conexao.php';

// Cabeçalhos para download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=gestao_familiar.xls");

// Título
echo "GESTÃO FAMILIAR\n";
echo "-----------------------------\n\n";

// Cabeçalhos das colunas
echo "ID\tNome\tIdade\tEstado Civil\n";

// Dados
$res = $conn->query("SELECT * FROM pessoa");

while ($row = $res->fetch_assoc()) {
    echo "{$row['id']}\t{$row['nome']}\t{$row['idade']}\t{$row['estado_civil']}\n";
}
?>