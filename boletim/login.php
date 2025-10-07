<?php

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <h2>Login</h2>

    <?php if (!empty($_GET['err'])): ?>
        <p style="color: red;"><?php echo htmlspecialchars($_GET['err']); ?></p>
    <?php endif; ?>

    <form action="auth.php" method="post">
        <label>Nome:<br>
            <input type="text" name="nome" required>
        </label>
        <br><br>

        <label>Senha:<br>
            <input type="password" name="senha" required>
        </label>
        <br><br>

        <button type="submit">Entrar</button>
    </form>
</body>
</html>
