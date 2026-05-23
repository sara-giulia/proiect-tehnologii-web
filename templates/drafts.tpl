<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Drafturi</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/lista_lectii.css">
</head>
<body>
    <nav>
        <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>
        <a href="/Proiect-Tehnologii-Web/#categorii">Lecții</a>
        <a href="/Proiect-Tehnologii-Web/gradina">Grădina mea</a>
        <a href="/Proiect-Tehnologii-Web/clasament">Clasament</a>
        <a href="/Proiect-Tehnologii-Web/profil">Contul meu: {{username}}</a>
    </nav>

    <main>
        <h1>Drafturi</h1>
        <div class="lista-lectii">
            {{#foreach drafts}}
            <a href="/Proiect-Tehnologii-Web/create-lesson?id={{id}}" class="card-lectie">
                <div class="card-lectie-info">
                    <h2>{{titlu}}</h2>
                    <p>{{descriere}}</p>
                    <span class="badge-dificultate">{{dificultate}}</span>
                    <span class="badge-categorie">{{categorie}}</span>
                </div>
                <span class="card-lectie-arrow">›</span>
            </a>
            {{/foreach}}
        </div>
    </main>
</body>
</html>
