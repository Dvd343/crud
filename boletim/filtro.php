<?php

include 'banco.php';

$turma = $_POST['turma'];
$ano = $_POST['ano'];

$sql = "SELECT * FROM alunos WHERE turma='$turma' AND ano='$ano'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"]. " - Nome: " . $row["nome"]. " - Turma: " . $row["turma"]. " - Ano: " . $row["ano"]. "<br>";
    }
} else {
    echo "Nenhum registro encontrado.";
}

$conn->close();
