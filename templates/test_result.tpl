<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezultat test - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/test_result.css">
</head>
<body>
    <main class="result-page">
        <div class="result-card passed">
            <h1>Rezultat final</h1>

            <div class="score-circle">
                <p class="score">{{score}}</p>
                <p class="max_score">/ {{punctaj_maxim}}</p>
            </div>
            <div class="penalty-section" style="display: {{display_penalty}}">
                <p class="penalty-message">Total încercări: {{total_attempts}}.</p>
                <p class="penalty-message">Punctaj final dupa penalizări: {{punctaj_final}}.</p>
            </div>

            <p class="result-message">{{mesaj}}</p>

            <div class="prize_container" style="display: {{display_prize}}">
                <img class="prize" src="{{prize_path}}" alt="Premiul obținut">
            </div>


            <div id="btn-result">
                <a class="btn-link" href="/Proiect-Tehnologii-Web/lectie/{{slug_lectie}}">Înapoi la lecție</a>
                <a class="btn-link" href="/Proiect-Tehnologii-Web/clasament">Vezi clasamentul</a>
                <a class="btn-link" href="/Proiect-Tehnologii-Web/gradina">Vizitează grădina</a>
            </div>
        </div>
    </main>
    <footer>
        <p>© 2026 GaT - Gardening Tutor. Toate drepturile rezervate.</p>
    </footer>
    <script src="/Proiect-Tehnologii-Web/javascripts/global.js"></script>
</body>
</html>