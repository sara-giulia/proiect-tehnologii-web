
<?php require_once 'includes/logic/register_logic.php'; ?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/login.css">    
    <title>GaT - Înregistrare</title>
</head>
<body class="registerbody">
    <div class="inregistrare">
        <h1>Înregistrare</h1>
        <?php if(isset($eroare)): ?>
            <div class="eroare"><?= htmlspecialchars($eroare) ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" autocomplete="off">
            <input type="text" name="email" placeholder="Email">
            <input type="password" name="parola" placeholder="Parolă">
            <input type="password" name="parola_confirmare" placeholder="Confirmare parolă">
            <button type="submit">Creează cont</button>
            <p class="textul-meu">Ai deja cont? <a href="login.php">Autentifică-te</a></p>
        </form>
    </div>
</body>
</html>