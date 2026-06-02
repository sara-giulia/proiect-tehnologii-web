<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Înregistrare</title>
    <link rel="stylesheet" href="{{base_path}}/css/global.css">
    <link rel="stylesheet" href="{{base_path}}/css/login.css">
</head>
<body class="registerbody">
    <main>
    <div class="inregistrare">
        <h1>Înregistrare</h1>
        <div class="eroare" id="eroare-register"></div>
        <form id="form-register" autocomplete="off">
            <label for="username" class="label-ascuns">Username</label>
            <input type="text" id="username" name="username" placeholder="Username">
            <label for="email" class="label-ascuns">Email</label>
            <input type="text" id="email" name="email" placeholder="Email">
            <label for="parola" class="label-ascuns">Parolă</label>
            <input type="password" id="parola" name="parola" placeholder="Parolă">
            <label for="parola_confirmare" class="label-ascuns">Confirmă parola</label>
            <input type="password" id="parola_confirmare" name="parola_confirmare" placeholder="Confirmă parola">
            <button type="submit">Creează cont</button>
            <p class="textul-meu">Ai deja cont? <a href="{{base_path}}/login">Autentifică-te</a></p>
        </form>
    </div>
    </main>
    <script src="{{base_path}}/javascripts/register.js"></script>
    <footer>
        {{#include partials/global_footer.tpl}}
    </footer>
</body>
</html>

