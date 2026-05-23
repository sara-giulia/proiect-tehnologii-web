<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{titlu}} - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/lectie.css">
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
        <div class="info-lectie">
            <a href="/Proiect-Tehnologii-Web/">Lecții</a> ›
            <a href="/Proiect-Tehnologii-Web/categorie/{{slug_categorie}}">{{categorie}}</a> ›
            <span>{{titlu}}</span>
        </div>

        <div class="badges">
            <span class="badge-categorie">{{categorie}}</span>
            <span class="badge-dificultate">{{dificultate}}</span>
        </div>

        <h1>{{titlu}}</h1>
        <p class="descriere">{{descriere}}</p>

        <div class="continut">
            {{#foreach campuri}}
            {{#if is_paragraf}}<p>{{text}}</p>{{/if}}
            {{#if is_imagine}}<img src="/Proiect-Tehnologii-Web/{{src}}" class="imagine-mijloc" alt="Imagine lectie">{{/if}}
            {{#if is_sfat}}
            <div class="sfat-practic">
                <p class="sfat-titlu">Sfat practic</p>
                <p>{{sfat}}</p>
            </div>
            {{/if}}
            {{#if is_2col}}
            <div class="sectiune-2col-preview">
                <div class="coloana-preview">
                    {{#if stanga_paragraf}}<p>{{stanga_paragraf}}</p>{{/if}}
                    {{#if stanga_imagine}}<img src="/Proiect-Tehnologii-Web/{{stanga_imagine}}" class="imagine-lateral" alt="Imagine">{{/if}}
                </div>
                <div class="coloana-preview">
                    {{#if dreapta_paragraf}}<p>{{dreapta_paragraf}}</p>{{/if}}
                    {{#if dreapta_imagine}}<img src="/Proiect-Tehnologii-Web/{{dreapta_imagine}}" class="imagine-lateral" alt="Imagine">{{/if}}
                </div>
            </div>
            {{/if}}
            {{/foreach}}
        </div>

        {{#if moment_propice}}
        <div class="moment-propice">
            <p class="moment-titlu">Momentul propice</p>
            <p>{{moment_propice}}</p>
        </div>
        {{/if}}

        {{#if test_id}}<a href="/Proiect-Tehnologii-Web/test/{{test_id}}" class="buton-test">Mergi la test</a>{{/if}}
    </main>
</body>
</html>
