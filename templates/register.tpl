<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Înregistrare</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/login.css">
</head>
<body class="registerbody">
    <div class="inregistrare">
        <h1>Înregistrare</h1>
        <div class="eroare">{{eroare}}</div>
        <form method="POST" autocomplete="off">
            <input type="text" name="username" placeholder="Username">
            <input type="text" name="email" placeholder="Email">
            <input type="password" name="parola" placeholder="Parolă">
            <input type="password" name="parola_confirmare" placeholder="Confirmă parola">
            <button type="submit">Creează cont</button>
            <p class="textul-meu">Ai deja cont? <a href="/Proiect-Tehnologii-Web/login">Autentifică-te</a></p>
        </form>
    </div>
</body>
</html>

