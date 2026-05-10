<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Clasament</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/clasament.css">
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
        <h1>Clasament</h1>
        <p class="subtitlu">Top grădinari GaT</p>

        <table class="tabel-clasament">
            <thead>
                <tr>
                    <th>Poziție</th>
                    <th>Utilizator</th>
                    <th>Lecții completate</th>
                    <th>Puncte</th>
                </tr>
            </thead>
            <tbody>
                {{randuri}}
            </tbody>
        </table>


        <div class="export-butoane">
            <a href="/Proiect-Tehnologii-Web/clasament.php?action=exportCSV" class="btn-export">Export CSV</a>
            <a href="/Proiect-Tehnologii-Web/clasament.php?action=exportJSON" class="btn-export">Export JSON</a>
            <a href="/Proiect-Tehnologii-Web/rss.php" class="btn-export">Abonare RSS</a>
        </div>
    </main>
</body>
</html>

