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
        <a href="/Proiect-Tehnologii-Web/index.php">Gardening Tutor</a>
        <a href="/Proiect-Tehnologii-Web/index.php#categorii">Lecții</a>
        <a href="/Proiect-Tehnologii-Web/gradina.php">Grădina mea</a>
        <a href="/Proiect-Tehnologii-Web/clasament.php">Clasament</a>
        {{nav_user}}
    </nav>

    <main>
        <!-- breadcrumb: Lectii > Categorie > Titlu -->
        <div class="info-lectie">
            <a href="/Proiect-Tehnologii-Web/index.php">Lecții</a> ›
            <a href="/Proiect-Tehnologii-Web/lista_lectii.php?categorie={{id_categorie}}">{{categorie}}</a> ›
            <span>{{titlu}}</span>
        </div>

        <!-- badge uri cu categoria si dificultatea -->
        <div class="badges">
            <span class="badge-categorie">{{categorie}}</span>
            <span class="badge-dificultate">{{dificultate}}</span>
        </div>

        <h1>{{titlu}}</h1>
        <p class="descriere">{{descriere}}</p>

        <!-- continutul lectiei -->
        <div class="continut">
            {{continut}}
        </div>

        {{moment_propice}}

        {{buton_test}}
    </main>
</body>
</html>

