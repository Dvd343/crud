<?php

include 'banco.php';

$id = $_POST['id'];
$nome = $_POST['nome'];
$turma = $_POST['turma'];
$ano = $_POST['ano'];
$portugues = $_POST['portugues'];
$matematica = $_POST['matematica'];
$quimica = $_POST['quimica'];
$fisica = $_POST['fisica'];
$historia = $_POST['historia'];
$geografia = $_POST['geografia'];
$edfisica = $_POST['edfisica'];
$ensinoreligioso = $_POST['ensinoreligioso'];

$sql = "UPDATE alunos SET nome='$nome', turma='$turma', ano='$ano', portugues='$portugues', matematica='$matematica', quimica='$quimica', fisica='$fisica', historia='$historia', geografia='$geografia', edfisica='$edfisica', ensinoreligioso='$ensinoreligioso' WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
    echo "Registro atualizado com sucesso.";
} else {
    echo "Erro ao atualizar registro: " . $conn->error;
}

$conn->close();