<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Drafturi</title>
    <link rel="stylesheet" href="{{base_path}}/css/global.css">
    <link rel="stylesheet" href="{{base_path}}/css/lista_lectii.css">
</head>
<body>
    <header>
        {{#include partials/nav.tpl}}
    </header>

    <main>
        <h1>Drafturi</h1>
        <div id="drafts-container" class="lista-lectii"></div>
    </main>
    <footer>
        {{#include partials/global_footer.tpl}}
    </footer>
    <script src="{{base_path}}/javascripts/global.js"></script>
    <script src="{{base_path}}/javascripts/drafts.js"></script>
</body>
</html>

