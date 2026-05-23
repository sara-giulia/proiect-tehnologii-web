<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{titlu}} - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/lista_lectii.css">
</head>
<body>
    <nav>
        <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>
        <a href="/Proiect-Tehnologii-Web/#categorii">Lecții</a>
        <a href="/Proiect-Tehnologii-Web/gradina">Grădina mea</a>
        <a href="/Proiect-Tehnologii-Web/clasament">Clasament</a>
        {{#if user_id}}<a href="/Proiect-Tehnologii-Web/profil">Contul meu: {{username}}</a>{{else}}<a href="/Proiect-Tehnologii-Web/login">Intră în cont</a>{{/if}}
    </nav>

    {{#if banner_imagine}}
    <div class="banner-categorie">
        <img src="/Proiect-Tehnologii-Web/{{banner_imagine}}" alt="{{banner_titlu}}">
        <div class="banner-text">
            <h1>{{banner_titlu}}</h1>
            <p>{{banner_descriere}}</p>
        </div>
    </div>
    {{/if}}

    <main>
        <div class="lista-lectii">
            {{#foreach lectii}}
            <a href="/Proiect-Tehnologii-Web/lectie/{{slug}}" class="card-lectie">
                <div class="card-lectie-imagine">
                    {{#if poza_card}}<img src="/Proiect-Tehnologii-Web/{{poza_card}}" alt="{{titlu}}">{{else}}<div class="imagine-placeholder-card"></div>{{/if}}
                </div>
                <div class="card-lectie-info">
                    <h2>{{titlu}}</h2>
                    <p>{{descriere}}</p>
                    <span class="badge-dificultate">{{dificultate}}</span>
                </div>
                <span class="card-lectie-arrow">›</span>
            </a>
            {{/foreach}}
        </div>
    </main>
</body>
</html>
