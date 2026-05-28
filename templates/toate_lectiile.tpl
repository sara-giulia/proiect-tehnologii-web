<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toate lecțiile - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/toate_lectiile.css">
</head>
<body>
    <header>
        {{#include partials/nav.tpl}}
    </header>
    <main>
        <div class="tl-header">
            <h1>Toate lecțiile</h1>
            <p class="tl-subtitlu">{{total}} lecții disponibile{{progres_text}}</p>
        </div>
        <div class="tl-layout">
            <aside class="tl-sidebar">
                <div class="tl-sidebar-section">
                    <p class="tl-sidebar-titlu">Categorii</p>
                    <div class="tl-filtre" id="filtre-categorii">
                        {{{categorii_filtre}}}
                    </div>
                </div>
                <div class="tl-sidebar-section">
                    <p class="tl-sidebar-titlu">Dificultate</p>
                    <div class="tl-filtre" id="filtre-dificultate"></div>
                </div>
            </aside>
            <div class="tl-continut">
                <div class="tl-stats" id="tl-stats"></div>
                <div id="tl-lista"></div>
                <div id="tl-paginare"></div>
            </div>
        </div>
    </main>
    <footer>
        <p>© 2026 GaT - Gardening Tutor. Toate drepturile rezervate.</p>
    </footer>
    <script src="/Proiect-Tehnologii-Web/javascripts/global.js"></script>
    <script src="/Proiect-Tehnologii-Web/javascripts/toate_lectiile.js"></script>
</body>
</html>
