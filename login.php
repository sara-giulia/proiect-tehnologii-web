<?php require_once 'includes/logic/login_logic.php'; ?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Login</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/login.css">    
</head>
<body class="loginbody">
    <div class="login">
        <h1>Login</h1>
        <?php if(isset($eroare)): ?>
            <div class="eroare"><?= htmlspecialchars($eroare) ?></div>
        <?php endif; ?>
        <form method="POST" autocomplete="off">
            <input type="text" name="username" placeholder="Username sau mail">
            <input type="password" name="parola" placeholder="Parolă">
            <button type="submit">Autentifică-te</button>
            <p class="textul-meu">Nu ai cont? <a href="register.php">Înregistrează-te</a></p>
        </form>
    </div>
</body>
</html>