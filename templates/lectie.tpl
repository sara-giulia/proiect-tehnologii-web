<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{titlu}} - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/lectie.css">
</head>
<body>
    <header>
        <nav>
            <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>
            <a href="/Proiect-Tehnologii-Web/#categorii">Lecții</a>
            <a href="/Proiect-Tehnologii-Web/gradina">Grădina mea</a>
            <a href="/Proiect-Tehnologii-Web/clasament">Clasament</a>
            {{#if user_id}}<a href="/Proiect-Tehnologii-Web/profil">Contul meu: {{username}}</a>{{else}}<a href="/Proiect-Tehnologii-Web/login">Intră în cont</a>{{/if}}
        </nav>
    </header>

    <main id="lectie-page" data-slug="{{slug}}">
        <div id="lectie-header"></div>
        <div id="lectie-continut"></div>
    </main>
    <footer>
        <p>© 2026 <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>. Toate drepturile rezervate.</p>
    </footer>
    <script src="/Proiect-Tehnologii-Web/javascripts/global.js"></script>
    <script src="/Proiect-Tehnologii-Web/javascripts/lectie.js"></script>
</body>
</html>
