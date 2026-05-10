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
        <a href="/Proiect-Tehnologii-Web/index.php">Gardening Tutor</a>
        <a href="/Proiect-Tehnologii-Web/index.php#categorii">Lecții</a>
        <a href="/Proiect-Tehnologii-Web/gradina.php">Grădina mea</a>
        <a href="/Proiect-Tehnologii-Web/clasament.php">Clasament</a>
        {{nav_user}}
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

        <!-- bara de progres -->
        <div class="progress-bar-container">
            <div class="progress-bar" style="width: {{procent}}%"></div>
        </div>

        {{sectiuni}}
    </main>
</body>
</html>

