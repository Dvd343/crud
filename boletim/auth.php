<?php
session_start();
require 'banco.php'; 

$nome = $_POST['nome'];
$senha = $_POST['senha'];

if (empty($nome) || empty($senha)) {
    header('Location: login.php?err=Por favor, preencha todos os campos.');
    exit();
}

$sql = "SELECT id, senha FROM usuarios WHERE nome = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    header('Location: login.php?err=' . urlencode('Erro no servidor.'));
    exit();
}

$stmt->bind_param("s", $nome);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    
    if (password_verify($senha, $row['senha'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $row['id'];
        $_SESSION['nome'] = $nome;
        header('Location: index.html');
        exit();
    }
}


header('Location: login.php?err=' . urlencode('Nome ou senha incorretos'));
exit();
?>
