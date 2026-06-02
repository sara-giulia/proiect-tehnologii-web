<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{titlu}} - GaT</title>
    <link rel="stylesheet" href="{{base_path}}/css/global.css">
    <link rel="stylesheet" href="{{base_path}}/css/lista_lectii.css">
</head>
<body>
    <header>
        {{#include partials/nav.tpl}}
    </header>

    <main id="lista-lectii-page" data-slug="{{slug}}">
        <div id="banner-container"></div>
        <div id="lista-lectii-container" class="lista-lectii"></div>
        <div id="ll-paginare"></div>
    </main>
    <footer>
        {{#include partials/global_footer.tpl}}
    </footer>
    <script src="{{base_path}}/javascripts/global.js"></script>
    <script src="{{base_path}}/javascripts/lista_lectii.js"></script>
</body>
</html>

