<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{titlu_lectie}} - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/test.css">
</head>
<body id="test_body">
    <header>
        {{#include partials/nav.tpl}}
    </header>

    <main>
        <div id="question_top">
            <div id="submitButton"></div>
            <p id="question_counter"></p>
            <div class="timer">
                <p>TIMP RAMAS: </p>
                <div class="time_left"><span id="timer"></span></div>
            </div>
        </div>
        <div id="test_container" class="test_container"></div>

    </main>
    <footer>
        <p>© 2026 GaT - Gardening Tutor. Toate drepturile rezervate.</p>
    </footer>
    <script src="/Proiect-Tehnologii-Web/javascripts/global.js"></script>
    <script src="/Proiect-Tehnologii-Web/javascripts/test.js"></script>
</body>
</html>
