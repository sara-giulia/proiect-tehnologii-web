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
    <header>
        <div class="banner">
            <div class="banner-text">
                <h1>Gardening Tutor</h1>
                <p>Învață grădinăritul pas cu pas - descoperă tehnici, sfaturi și activități pentru orice nivel.</p>
                <a href="#categorii" class="buton">Începe acum</a>
            </div>
        </div>

        <nav>
            <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>
            <a href="#categorii">Lecții</a>
            <a href="/Proiect-Tehnologii-Web/gradina">Grădina mea</a>
            <a href="/Proiect-Tehnologii-Web/clasament">Clasament</a>
            {{#if user_id}}<a href="/Proiect-Tehnologii-Web/profil">Contul meu: {{username}}</a>{{else}}<a href="/Proiect-Tehnologii-Web/login">Intră în cont</a>{{/if}}
        </nav>
    </header>

    <main>
        <div class="categorii" id="categorii">
            {{#foreach categorii}}
            <a href="/Proiect-Tehnologii-Web/categorie/{{slug}}" class="card">
                <img src="/Proiect-Tehnologii-Web/{{imagine}}" alt="{{nume}}">
                <span>{{nume}}</span>
            </a>
            {{/foreach}}
        </div>

        <section class="cum-functioneaza">
            <h2>Cum funcționează</h2>
            <div class="linie-verde"></div>
            <div class="pasi-grid">
                <div class="pas">
                    <div class="pas-numar">1</div>
                    <h3>Alege o lecție</h3>
                    <p>Alege din categoriile disponibile</p>
                </div>
                <div class="pas">
                    <div class="pas-numar">2</div>
                    <h3>Parcurge conținutul</h3>
                    <p>Sfaturi practice și informații</p>
                </div>
                <div class="pas">
                    <div class="pas-numar">3</div>
                    <h3>Dă testul și câștigă</h3>
                    <p>Plante în grădina ta virtuală</p>
                </div>
            </div>
        </section>

        <section class="top-gradinari">
            <h2>Top grădinari</h2>
            <div class="linie-verde"></div>
            <div id="top-gradinari-list"></div>
        </section>
    </main>
    <footer>
        <p>© 2026 <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>. Toate drepturile rezervate.</p>
    </footer>
    <script src="/Proiect-Tehnologii-Web/javascripts/global.js"></script>
    <script src="/Proiect-Tehnologii-Web/javascripts/index.js"></script>
</body>
</html>
