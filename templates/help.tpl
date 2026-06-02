<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajutor - GaT</title>
    <link rel="stylesheet" href="{{base_path}}/css/global.css">
    <link rel="stylesheet" href="{{base_path}}/css/help.css">
</head>
<body>
    <header>{{#include partials/nav.tpl}}</header>
    <main>
        <div class="help-hero">
            <h1>Centrul de ajutor</h1>
            <p>Află cum să folosești platforma Gardening Tutor</p>
        </div>
        <div class="help-layout">
            <aside class="help-sidebar" id="help-sidebar"></aside>
            <div class="help-continut" id="help-continut"></div>
        </div>
    </main>
    <footer>
        {{#include partials/global_footer.tpl}}
    </footer>
    <script>const IS_ADMIN = {{is_admin}};</script>
    <script src="{{base_path}}/javascripts/global.js"></script>
    <script src="{{base_path}}/javascripts/help.js"></script>
</body>
</html>

