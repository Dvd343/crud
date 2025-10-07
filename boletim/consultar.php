<?php
    $conn = new mysqli("localhost", "root", "", "boletim");
    if ($conn->connect_error) {
        die("Conexão falhou: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM alunos";
    $resultado = $conn->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        while ($linha = $resultado->fetch_assoc()) {
            echo "Nome: " . $linha['nome'] . "<br>";
            echo "Turma: " . $linha['turma'] . "<br>";
            echo "Ano: " . $linha['ano'] . "<br>";
            echo "Português: " . $linha['portugues'] . "<br>";
            echo "Matemática: " . $linha['matematica'] . "<br>";
            echo "Química: " . $linha['quimica'] . "<br>";
            echo "Física: " . $linha['fisica'] . "<br>";
            echo "História: " . $linha['historia'] . "<br>";
            echo "Geografia: " . $linha['geografia'] . "<br>";
            echo "Ed. Física: " . $linha['edfisica'] . "<br>";
            echo "Ensino Religioso: " . $linha['ensinoreligioso'] . "<br><hr>";
        }
    } else {
        echo "Nenhum aluno encontrado.";
    }
    $conn->close();
    ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Alunos</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <h1>Consultar Alunos</h1>
    <a href="index.html">Voltar</a>