<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Pagina nu a fost găsită | GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/error_pages.css">
</head>
<body>
    <header>
        {{#include partials/nav.tpl}}
    </header>

    <main>
        <div class="pagina-404">
            <div class="cod-404">404</div>
            <h2>Pagina nu a fost găsită</h2>
            <div class="linie-verde-404"></div>
            <p>Se pare că pagina pe care o cauți s-a ofilit și a dispărut din grădina noastră. Poate a fost mutată sau nu a existat niciodată.</p>
            <div class="floare-ofilita">🥀</div>
            <div class="butoane-404">
                <a href="/Proiect-Tehnologii-Web/" class="buton-primar">Înapoi acasă</a>
                <a href="/Proiect-Tehnologii-Web/lectii" class="buton-secundar">Explorează lecțiile</a>
            </div>
        </div>
    </main>

    <footer>
        <p>© 2026 GaT - Gardening Tutor. Toate drepturile rezervate.</p>
    </footer>
    <script src="/Proiect-Tehnologii-Web/javascripts/global.js"></script>
</body>
</html>
