<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Grădina mea</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/gradina.css">
</head>
<body>
    <nav>
        <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>
        <a href="/Proiect-Tehnologii-Web/#categorii">Lecții</a>
        <a href="/Proiect-Tehnologii-Web/gradina">Grădina mea</a>
        <a href="/Proiect-Tehnologii-Web/clasament">Clasament</a>
        {{#if user_id}}<a href="/Proiect-Tehnologii-Web/profil">Contul meu: {{username}}</a>{{else}}<a href="/Proiect-Tehnologii-Web/login">Intră în cont</a>{{/if}}
    </nav>

    <main>
        <div class="gradina-header">
            <div>
                <h1>Grădina mea</h1>
                <p class="subtitlu">Completează lecțiile pentru a-ți umple grădina!</p>
            </div>
            <div class="statistici" id="gradina-stats"></div>
        </div>

        <div class="progress-bar-container">
            <div class="progress-bar" id="gradina-progress-bar" style="width: 0%"></div>
        </div>

        <div id="gradina-sectiuni"></div>
    </main>
    <script src="/Proiect-Tehnologii-Web/javascripts/gradina.js"></script>
</body>
</html>
