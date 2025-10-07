<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "boletim";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>