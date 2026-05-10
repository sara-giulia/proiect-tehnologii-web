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
        <a href="/Proiect-Tehnologii-Web/index.php">Gardening Tutor</a>
        <a href="/Proiect-Tehnologii-Web/index.php#categorii">Lecții</a>
        <a href="/Proiect-Tehnologii-Web/gradina.php">Grădina mea</a>
        <a href="/Proiect-Tehnologii-Web/clasament.php">Clasament</a>
        {{nav_user}}
    </nav>

    <main>
        <h1>Drafturi</h1>
        <div class="lista-lectii">
            {{carduri}}
        </div>
    </main>
</body>
</html>

