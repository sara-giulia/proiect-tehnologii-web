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
    <main>
    <div class="login">
        <h1>Login</h1>
        <div class="eroare" id="eroare-login"></div>
        <form id="form-login" autocomplete="off">
            <label for="username" class="label-ascuns">Username sau Email</label>
            <input type="text" id="username" name="username" placeholder="Username sau Email">
            <label for="parola" class="label-ascuns">Parolă</label>
            <input type="password" id="parola" name="parola" placeholder="Parolă">
            <button type="submit">Autentifică-te</button>
            <p class="textul-meu">Nu ai cont? <a href="/Proiect-Tehnologii-Web/register">Înregistrează-te</a></p>
        </form>
    </div>
    </main>
    <script src="/Proiect-Tehnologii-Web/javascripts/login.js"></script>
    <footer>
        <p>© 2026 <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>. Toate drepturile rezervate.</p>
    </footer>
</body>
</html>
