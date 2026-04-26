<?php require_once __DIR__ . '/includes/logic/CreateTestLogic.php'; ?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creează test - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/create_test.css">    
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/test.css">
</head>
<body>
    <?php require_once 'includes/nav.php'; ?>

    <div class="editor-layout">
        <div class="formular">
            <h2>Creează un test nou</h2>

            <?php if(isset($eroare)): ?>
                <div class="eroare"><?= htmlspecialchars($eroare) ?></div>
            <?php endif; ?>
            <?php if(isset($succes)): ?>
                <div class="succes"><?= htmlspecialchars($succes) ?></div>
            <?php endif; ?>

            <form method="POST" autocomplete="off" id="formTest" enctype="multipart/form-data">

                <!-- selecteaza lectia pentru care se creeaza testul -->
                <label>Lecția</label>
                <select name="lectie" id="lectie">
                    <?php foreach($lectii as $lectie): ?>
                        <option value="<?= $lectie['id'] ?>"><?= htmlspecialchars($lectie['titlu']) ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Punctaj maxim</label>
                <input type="number" name="punctaj_maxim" id="punctaj_maxim" placeholder="Punctaj maxim (35-100)">

                <label>Punctaj minim de trecere</label>
                <input type="number" name="punctaj_minim" id="punctaj_minim" placeholder="Punctaj minim de trecere">

                <label>Timp limită (secunde)</label>
                <input type="number" name="timp_limita" placeholder="ex: 120">

                <!-- campurile dinamice pentru intrebari si premiu -->
                <div id="fields-container"></div>

                <div class="buttons">
                    <button type="button" onclick="adaugaPremiu()">Adaugă premiu</button>
                    <button type="button" onclick="adaugaIntrebari()">Adaugă întrebare</button>
                </div>

                <button type="submit">Creează test</button>
            </form>
        </div>

        <div class="preview" id="preview">
            <h2>Preview</h2>
            <div id="preview-continut">
                <p class="preview-placeholder">Începe să scrii pentru a vedea preview-ul...</p>
            </div>
        </div>
    </div>

    <script src="/Proiect-Tehnologii-Web/javascripts/create_test.js"></script>
</body>
</html>