<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panou Admin - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/clasament.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/admin_panel.css">
</head>
<body>
    <header>
        {{#include partials/nav.tpl}}
    </header>

    <main>
        <h1>Panou de administrare</h1>


        <div id="mesaj" class="mesaj" style="display:none"></div>

        <div class="sectiune">
            <h2>Lecțiile mele publice</h2>
            <div class="sectiune-header">
                <a href="/Proiect-Tehnologii-Web/create-lesson" class="btn-nou">+ Lecție nouă</a>
                <a href="/Proiect-Tehnologii-Web/create-test" class="btn-nou">+ Test nou</a>
            </div>
            <div id="tabel-lectii" class="tabel">
                <p class="loading">Se încarcă...</p>
            </div>
        </div>

        <div id="drafts"><div>

        <div class="sectiune">
            <h2>Drafturile mele</h2>
            <div id="tabel-drafturi" class="tabel">
                <p class="loading">Se încarcă...</p>
            </div>
        </div>

        <div class="sectiune" style="display:{{show_users}}">
            <h2>Administrează lecții administratori </h2>
            <div id="tabel-lectii-others" class="tabel">
                <p class="loading">Se încarcă...</p>
            </div>
        </div>

        <div class="sectiune">
            <h2>Administratori</h2>
            <div id="tabel-administratori" class="tabel">
                <p class="loading">Se incarca...</p>
            </div>
        </div>


        <div class="sectiune" style="display:{{show_users}}">
            <h2>Gestionează utilizatori</h2>
            <div id="tabel-useri" class="tabel">
                <p class="loading">Se incarca...</p>
            </div>
        </div>

        <div class="sectiune" style="display:{{show_users}}">
            <h2>Gestionează utilizatori banați</h2>
            <div id="tabel-bannedUsers" class="tabel">
                <p class="loading">Se incarca...</p>
            </div>
        </div>


        <div class="sectiune" style="display:{{show_admins}}">
            <h2>Gestionează administratori</h2>
            <div id="tabel-admini" class="tabel">
                <p class="loading">Se incarca...</p>
            </div>
        </div>
    </main>

    <footer>
        {{#include partials/global_footer.tpl}}
    </footer>
    <script src="/Proiect-Tehnologii-Web/javascripts/global.js"></script>
    <script src="/Proiect-Tehnologii-Web/javascripts/admin_panel.js"></script>
</body>
</html>