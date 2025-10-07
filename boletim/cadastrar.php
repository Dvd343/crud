<?php
require_once 'banco.php'; 

$nome = $_POST['nome'] ?? '';
$senha = $_POST['senha'] ?? '';

if (empty($nome) || empty($senha)) {
    die("Todos os campos são obrigatórios.");
}

$senha_hash = password_hash($senha, PASSWORD_DEFAULT);


$sql = "INSERT INTO usuarios (nome, senha) VALUES (?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    
    die("Erro na preparação do statement: " . $conn->error);
}

$stmt->bind_param("ss", $nome, $senha_hash);

if ($stmt->execute()) {
    echo "Usuário cadastrado com sucesso!";
    echo '<br><a href="login.php">Ir para login</a>';
} else {
    echo "Erro ao executar: " . $stmt->error;
}

$stmt->close();
$conn->close();
