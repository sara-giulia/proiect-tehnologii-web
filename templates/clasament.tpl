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
    <header>
        <nav>
            <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>
            <a href="/Proiect-Tehnologii-Web/#categorii">Lecții</a>
            <a href="/Proiect-Tehnologii-Web/gradina">Grădina mea</a>
            <a href="/Proiect-Tehnologii-Web/clasament">Clasament</a>
            {{#if user_id}}<a href="/Proiect-Tehnologii-Web/profil">Contul meu: {{username}}</a>{{else}}<a href="/Proiect-Tehnologii-Web/login">Intră în cont</a>{{/if}}
        </nav>
    </header>

    <main>
        <h1>Clasament</h1>
        <p class="subtitlu">Top grădinari GaT</p>

        <table class="tabel-clasament" id="tabel-clasament" data-username="{{username}}">
            <thead>
                <tr>
                    <th>Poziție</th>
                    <th>Utilizator</th>
                    <th>Lecții completate</th>
                    <th>Puncte</th>
                </tr>
            </thead>
            <tbody id="tbody-clasament"></tbody>
        </table>

        <div class="export-butoane">
            <a href="/Proiect-Tehnologii-Web/clasament?action=exportCSV" class="btn-export">Export CSV</a>
            <a href="/Proiect-Tehnologii-Web/clasament?action=exportJSON" class="btn-export">Export JSON</a>
            <a href="/Proiect-Tehnologii-Web/rss" class="btn-export">Abonare RSS</a>
        </div>
    </main>
    <footer>
        <p>© 2026 <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>. Toate drepturile rezervate.</p>
    </footer>
    <script src="/Proiect-Tehnologii-Web/javascripts/global.js"></script>
    <script src="/Proiect-Tehnologii-Web/javascripts/clasament.js"></script>
</body>
</html>
