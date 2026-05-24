<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{titlu_lectie}} - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/test.css">
</head>
<body id="test_body">
    <header>
        <nav>
            <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>
            <a href="/Proiect-Tehnologii-Web/#categorii">Lecții</a>
            <a href="/Proiect-Tehnologii-Web/gradina">Grădina mea</a>
            <a href="/Proiect-Tehnologii-Web/clasament">Clasament</a>
            <a href="/Proiect-Tehnologii-Web/profil">Contul meu: {{username}}</a>
        </nav>
    </header>

    <main>
        <div id="test_container" class="test_container"></div>
        <div id="submitButton"></div>
        <div class="timer">
            <p>TIMP RAMAS: </p>
            <div class="time_left"><span id="timer"></span></div>
        </div>
    </main>
    <footer>
        <p>© 2026 <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>. Toate drepturile rezervate.</p>
    </footer>
    <script src="/Proiect-Tehnologii-Web/javascripts/global.js"></script>
    <script src="/Proiect-Tehnologii-Web/javascripts/test.js"></script>
</body>
</html>