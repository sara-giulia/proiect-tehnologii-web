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
        {{#include partials/nav.tpl}}
    </header>

    <main class="lectie-layout">
        <div class="lectie-continut" id="lectie-page" data-slug="{{slug}}">
            <div id="lectie-header"></div>
            <div id="lectie-continut"></div>
        </div>
        <aside class="lectie-sidebar">
            {{{sidebar}}}
        </aside>
    </main>
    <footer>
        <p>© 2026 GaT - Gardening Tutor. Toate drepturile rezervate.</p>
    </footer>
    <script src="/Proiect-Tehnologii-Web/javascripts/global.js"></script>
    <script src="/Proiect-Tehnologii-Web/javascripts/lectie.js"></script>
</body>
</html>
