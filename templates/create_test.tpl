<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creează test - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/create_test.css">    
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/test.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/preview_test.css">
</head>
<body>
    <header>
        <nav>
            <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>
            <a href="/Proiect-Tehnologii-Web/#categorii">Lecții</a>
            <a href="/Proiect-Tehnologii-Web/gradina">Grădina mea</a>
            <a href="/Proiect-Tehnologii-Web/clasament">Clasament</a>
            <a href="/Proiect-Tehnologii-Web/profil">Contul meu: {{username}}</a>
        </nav>
    </header>

    <div class="editor-layout">
        <div class="formular">
            <h2>Creează un test nou</h2>

            <div class="mesaj_success" style="display: {{display_succes}}"><p>{{succes}}</p></div>
            <div class="mesaj_eroare" id = "mesaj_eroare" style="display: {{display_eroare}}"><p>{{eroare}}</p></div>
            

            <form method="POST" autocomplete="off" id="formTest" enctype="multipart/form-data">

                <!-- selecteaza lectia pentru care se creeaza testul -->
                <label>Lecția</label>
                <select name="lectie" id="lectie" value="{{lectie}}">
                    {{{lectii}}}
                </select>

                <label>Punctaj maxim</label>
                <input type="number" name="punctaj_maxim" id="punctaj_maxim" placeholder="Punctaj maxim (35-100)" value="{{punctaj_maxim}}">

                <label>Punctaj minim de trecere</label>
                <input type="number" name="punctaj_minim" id="punctaj_minim" placeholder="Punctaj minim de trecere" value="{{punctaj_minim}}">

                <label>Timp limită (secunde)</label>
                <input type="number" name="timp_limita" placeholder="ex: 120" value="{{timp_limita}}">

                <!-- campurile dinamice pentru intrebari si premiu -->
                <div id="fields-container"></div>

                <div class="buttons">
                    <button type="button" id="btnAdaugaPremiu" onclick="adaugaPremiu()">Adaugă premiu</button>
                    <button type="button" onclick="adaugaIntrebari()">Adaugă întrebare</button>
                </div>

                <div id="prize_container"></div>

                <button type="submit">Creează test</button>
            </form>
        </div>

        <div class="preview" id="preview">
            <h2>Preview</h2>
            <div id="preview-continut">
                <p class="preview-placeholder">Adauga intrebari pentru a putea vedea preview-ul...</p>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2026 <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>. Toate drepturile rezervate.</p>
    </footer>
    <script src="/Proiect-Tehnologii-Web/javascripts/global.js"></script>
    <script src="/Proiect-Tehnologii-Web/javascripts/create_test.js"></script>
</body>
</html>