<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Login</title>
    <link rel="stylesheet" href="{{base_path}}/css/global.css">
    <link rel="stylesheet" href="{{base_path}}/css/login.css">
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
            <p class="textul-meu">Nu ai cont? <a href="{{base_path}}/register">Înregistrează-te</a></p>
        </form>
    </div>
    </main>
    <script src="{{base_path}}/javascripts/login.js"></script>
    <footer>
        {{#include partials/global_footer.tpl}}
    </footer>
</body>
</html>

