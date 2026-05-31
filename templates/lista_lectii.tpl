<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{titlu}} - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/lista_lectii.css">
</head>
<body>
    <header>
        <div id="banner-container"></div>
        {{#include partials/nav.tpl}}
    </header>

    <main id="lista-lectii-page" data-slug="{{slug}}">
        <div id="lista-lectii-container" class="lista-lectii"></div>
        <div id="ll-paginare"></div>
    </main>
    <footer>
        <p>© 2026 GaT - Gardening Tutor. Toate drepturile rezervate.</p>
    </footer>
    <script src="/Proiect-Tehnologii-Web/javascripts/global.js"></script>
    <script src="/Proiect-Tehnologii-Web/javascripts/lista_lectii.js"></script>
</body>
</html>
