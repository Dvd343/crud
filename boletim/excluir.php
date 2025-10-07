<?php

include 'banco.php';

$id = $_POST['id'];

$sql = "DELETE FROM alunos WHERE id='$id'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

echo "Registro excluído com sucesso.";

$stmt->close();
$conn->close();
