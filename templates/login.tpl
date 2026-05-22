<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Login</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/login.css">
</head>
<body class="loginbody">
    <div class="login">
        <h1>Login</h1>
        <div class="eroare">{{eroare}}</div>
        <form method="POST" autocomplete="off">
            <input type="text" name="username" placeholder="Username sau Email">
            <input type="password" name="parola" placeholder="Parolă">
            <button type="submit">Autentifică-te</button>
            <p class="textul-meu">Nu ai cont? <a href="/Proiect-Tehnologii-Web/register">Înregistrează-te</a></p>
        </form>
    </div>
</body>
</html>

