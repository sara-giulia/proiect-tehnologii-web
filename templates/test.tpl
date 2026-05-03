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
    <nav>
    <a href="/Proiect-Tehnologii-Web/index.php">Gardening Tutor</a>
    <a href="/Proiect-Tehnologii-Web/index.php#categorii">Lecții</a>
    <a href="/Proiect-Tehnologii-Web/gradina.php">Grădina mea</a>
    <a href="/Proiect-Tehnologii-Web/clasament.php">Clasament</a>
    <a href="/Proiect-Tehnologii-Web/profil.php">Contul meu: {{username}}</a>
    </nav>

    <main>
        <div class="badges">
            <span class="badge-categorie"><?= htmlspecialchars($lectie['categorie']) ?></span>
            <span class="badge-dificultate"><?= htmlspecialchars($lectie['dificultate']) ?></span>
        </div>

        <h1>Test {{titlu_lectie}}</h1>
        <div id="prize_container" class = "prize-container"></div>
        
        <form method="POST" autocomplete="off" id="takeTestForm" action="test.php?action=submitTest&id={{test_attempt}}">

            <div id="test_container"></div>
            <button type="submit">Finalizeaza test</button>
        </form>
        <div class="timer">
            <p>TIMP RAMAS: </p>
            <div class="time_left">{{timp_total}}</div>
        </div>
    </main>
    <script src="/Proiect-Tehnologii-Web/javascripts/test.js"></script>
</body>
</html>