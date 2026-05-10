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
            <a href="/Proiect-Tehnologii-Web/index.php">Gardening Tutor</a>
            <a href="/Proiect-Tehnologii-Web/index.php#categorii">Lecții</a>
            <a href="/Proiect-Tehnologii-Web/gradina.php">Grădina mea</a>
            <a href="/Proiect-Tehnologii-Web/clasament.php">Clasament</a>
            {{nav_user}}
        </nav>

        <div class="categorii" id="categorii">
            {{carduri}}
        </div>
    </main>
</body>
</html>

