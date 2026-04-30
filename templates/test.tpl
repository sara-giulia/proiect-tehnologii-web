<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{titlu_lectie}} - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/test.css">
</head>
<body>

    <main>
        <div class="badges">
            <span class="badge-categorie"><?= htmlspecialchars($lectie['categorie']) ?></span>
            <span class="badge-dificultate"><?= htmlspecialchars($lectie['dificultate']) ?></span>
        </div>

        <h1>Test {{titlu_lectie}}</h1>

        <div id="prize_container" class = "prize-container"></div>
        <div id="test_container">

        </div>
    </main>
    <script src="/Proiect-Tehnologii-Web/javascripts/test.js"></script>
</body>
</html>