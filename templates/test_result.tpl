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
    <nav>
    <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>
        <a href="/Proiect-Tehnologii-Web/#categorii">Lecții</a>
        <a href="/Proiect-Tehnologii-Web/gradina">Grădina mea</a>
        <a href="/Proiect-Tehnologii-Web/clasament">Clasament</a>
    <a href="/Proiect-Tehnologii-Web/profil">Contul meu: {{username}}</a>
    </nav>

    <main class="result-page">
        <h1 class="titlu_pagina">Rezultat Final</h1>
        <p>Scor: {{score}} / {{punctaj_maxim}}</p>
        <p>Prag de trecere: {{punctaj_minim}}</p>
        <p>{{mesaj}}</p>

        <a href="/Proiect-Tehnologii-Web/lectie/{{slug_lectie}}">Înapoi la lecție</a>
        <a href="/Proiect-Tehnologii-Web/clasament">Vezi clasamentul</a>
    </main>
</body>
</html>