<?php
include 'banco.php';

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


$sql = "INSERT INTO alunos (nome, turma, ano, portugues, matematica, quimica, fisica, historia, geografia, edfisica, ensinoreligioso) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Erro na preparação da SQL: " . $conn->error);
}
$stmt->bind_param("siidddddddd", 
    $nome, $turma, $ano,
    $portugues, $matematica, $quimica,
    $fisica, $historia, $geografia,
    $edfisica, $ensinoreligioso
);

if ($stmt->execute()) {

    echo "Dados salvos com sucesso!";
    echo "<meta http-equiv='refresh' content='3;url=index.html'>"; 
    
    exit();
} else {
    echo "Erro ao salvar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
