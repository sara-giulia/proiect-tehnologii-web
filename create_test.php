<?php require_once "includes/logic/CreateTestLogic.php" ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creează test</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/create_test.css">    
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/test.css">
</head>
<body>
    <nav>
        <a href="index.php">Gardening Tutor</a>
        <a href="#">Lecții</a>
        <a href="clasament.php">Clasament</a>
        <a href="profil.php">Contul meu</a>
    </nav>

    <div class="editor-layout">
        <div class="formular">
            <h2>Creează un test nou</h2>
            <form method="POST" autocomplete="off" id="formTest" enctype="multipart/form-data">
                <label>Lectia
                <select name="lectie" id="lectie">
                    <?php
                    $queryLectii = "SELECT id, titlu FROM lectii WHERE id_autor = ?";
                    $lectii = DB::getData($queryLectii, [$_SESSION['user_id']]);
                    foreach($lectii as $lectie) {
                    ?>
                    <option value="<?= $lectie['id'] ?>"><?= $lectie['titlu'] ?></option>
                    <?php } ?>
                </select>
                    </label>
                <label>Punctaj maxim
                <input type="number" name="punctaj_maxim" id="punctaj_maxim" placeholder="Punctaj maxim" min="35" max="100" required>
                    </label>
                <label>Punctaj minim de trecere
                <input type="number" name="punctaj_minim" id="punctaj_minim" placeholder="Punctaj minim de trecere" min="1" max="100" required>
                    </label>

                <label>Timp limita
                <input type="number" name="timp_limita" placeholder="Timp limita (secunde)" min="60" required>
                    </label>
                <div id="fields-container"></div>

                <div class="buttons">
                <button type="button" id="btnAdaugaPremiu" onclick="adaugaPremiu()">Adaugă Premiu</button>
                <button type="button" onclick="adaugaIntrebari()">Adaugă Intrebare</button>
                </div>

                <button type="submit">Creează test</button>
            </form>
        </div>

        <div class="preview" id="preview">
            <h2>Preview</h2>
            <div id="preview-continut">
                <p style="color: gray;">Începe să scrii pentru a vedea preview-ul...</p>
            </div>
        </div>
    </div>

    <script src="./javascripts/create_test.js"></script>
</body>
</html>