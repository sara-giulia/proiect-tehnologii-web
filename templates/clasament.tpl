<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Clasament</title>
    <link rel="stylesheet" href="{{base_path}}/css/global.css">
    <link rel="stylesheet" href="{{base_path}}/css/clasament.css">
</head>
<body>
    <header>
        {{#include partials/nav.tpl}}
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
            <a href="{{base_path}}/clasament?action=exportCSV" class="btn-export">Export CSV</a>
            <a href="{{base_path}}/clasament?action=exportJSON" class="btn-export">Export JSON</a>
            <a href="{{base_path}}/api/rss/clasament" class="btn-export">Feed RSS</a>
        </div>
    </main>
    <footer>
        {{#include partials/global_footer.tpl}}
    </footer>
    <script src="{{base_path}}/javascripts/global.js"></script>
    <script src="{{base_path}}/javascripts/clasament.js"></script>
</body>
</html>

