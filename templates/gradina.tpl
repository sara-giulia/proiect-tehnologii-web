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
            <div class="statistici">
                <span class="stat-numar">{{castigate}}/{{total}}</span>
                <span class="stat-label">plante obținute</span>
            </div>
        </div>

        <div class="progress-bar-container">
            <div class="progress-bar" style="width: {{procent}}%"></div>
        </div>

        {{#foreach sectiuni}}
        <div class="categorie-sectiune">
            <h2>{{categorie}}</h2>
            <div class="gradina-grid">
                {{#foreach plante}}
                <a href="/Proiect-Tehnologii-Web/lectie/{{slug}}" class="planta {{clasa}}">
                    <div class="planta-imagine">
                        <img src="/Proiect-Tehnologii-Web/{{premiu}}" alt="{{titlu}}" {{#if grayscale}}style="{{grayscale}}"{{/if}}>
                        {{#if lacat}}<div class="lacat">🔒</div>{{/if}}
                    </div>
                    <p class="planta-nume">{{titlu}}</p>
                </a>
                {{/foreach}}
            </div>
        </div>
        {{/foreach}}
    </main>
</body>
</html>
