<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{titlu}} - GaT</title>
    <link rel="stylesheet" href="{{base_path}}/css/global.css">
    <link rel="stylesheet" href="{{base_path}}/css/lectie.css">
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
        {{#include partials/global_footer.tpl}}
    </footer>
    <script src="{{base_path}}/javascripts/global.js"></script>
    <script src="{{base_path}}/javascripts/lectie.js"></script>
</body>
</html>

