<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "gestao_familiar";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("<div class='alert alert-danger'>Erro de conexão!</div>");
}

// charset (IMPORTANTE)
$conn->set_charset("utf8");
?>