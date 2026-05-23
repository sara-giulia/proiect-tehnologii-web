<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Acasă</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/index.css">
</head>
<body class="homebody">
    <main>
        <div class="banner">
            <div class="banner-text">
                <h1>Gardening Tutor</h1>
                <p>Învață grădinăritul pas cu pas - descoperă tehnici, sfaturi și activități pentru orice nivel.</p>
                <a href="#categorii" class="buton">Începe acum</a>
            </div>
        </div>

        <nav>
            <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>
            <a href="#categorii">Lecții</a>
            <a href="/Proiect-Tehnologii-Web/gradina">Grădina mea</a>
            <a href="/Proiect-Tehnologii-Web/clasament">Clasament</a>
            {{#if user_id}}<a href="/Proiect-Tehnologii-Web/profil">Contul meu: {{username}}</a>{{else}}<a href="/Proiect-Tehnologii-Web/login">Intră în cont</a>{{/if}}
        </nav>

        <div class="categorii" id="categorii">
            {{#foreach categorii}}
            <a href="/Proiect-Tehnologii-Web/categorie/{{slug}}" class="card">
                <img src="/Proiect-Tehnologii-Web/{{imagine}}" alt="{{nume}}">
                <span>{{nume}}</span>
            </a>
            {{/foreach}}
        </div>
    </main>
</body>
</html>
