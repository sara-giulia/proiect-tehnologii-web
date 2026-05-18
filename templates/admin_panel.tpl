<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panou Admin - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/admin_panel.css">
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
        <h1>Panou de administrare</h1>

        <!-- Mesaj feedback -->
        <div id="mesaj" class="mesaj" style="display:none"></div>

        <!-- Lectiile proprii — vizibil pentru toți adminii -->
        <section class="sectiune">
            <div class="sectiune-header">
                <h2>Lecțiile mele</h2>
                <a href="/Proiect-Tehnologii-Web/create_lesson.php" class="btn-nou">+ Lecție nouă</a>
                <a href="/Proiect-Tehnologii-Web/create_test.php" class="btn-nou">+ Test nou</a>
            </div>
            <div id="tabel-lectii" class="tabel">
                <p class="loading">Se încarcă...</p>
            </div>
        </section>


        <section class="sectiune">
            <h2>Drafturi</h2>
            <div id="tabel-drafturi" class="tabel">
                <p class="loading">Se încarcă...</p>
            </div>
        </section>


        <section class="sectiune" style="display:{{show_users}}">
            <h2>Utilizatori</h2>
            <div id="tabel-useri" class="tabel">
                <p class="loading">Se incarca...</p>
            </div>
        </section>


        <section class="sectiune" style="display:{{show_admins}}">
            <h2>Admini</h2>
            <div id="tabel-admini" class="tabel">
                <p class="loading">Se incarca...</p>
            </div>
        </section>
    </main>

    <script src="/Proiect-Tehnologii-Web/javascripts/admin.js"></script>
</body>
</html>