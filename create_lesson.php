<?php require_once __DIR__ . '/includes/logic/create_lesson_logic.php';?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creează lecție - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/create_lesson.css">    
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/lectie.css">
</head>
<body>
    <?php require_once 'includes/nav.php'; ?>

    <div class="editor-layout">
        <div class="formular">
            <h2><?= $lectie_editata ? 'Editează lecția' : 'Creează o lecție nouă' ?></h2>

            <?php if($eroare): ?>
                <div class="eroare"><?= htmlspecialchars($eroare) ?></div>
            <?php endif; ?>

            <form method="POST" autocomplete="off" id="formLectie" enctype="multipart/form-data">

                <input type="text" name="title" id="title" placeholder="Titlu lecție"
                    value="<?= htmlspecialchars($_POST['title'] ?? $lectie_editata['titlu'] ?? '') ?>">

                <input type="text" name="descriere" id="descriere" placeholder="Descriere scurtă" 
                    value="<?= htmlspecialchars($_POST['descriere'] ?? $lectie_editata['descriere'] ?? '') ?>">
                
                <!-- selecteaza categoria lectiei -->
                <label>Categorie</label>
                <select name="tag" id="tag">
                    <?php foreach($categorii as $cat): ?>
                        <option value="<?= $cat['id'] ?>" 
                            <?= (isset($_POST['tag']) ? $_POST['tag'] == $cat['id'] : ($lectie_editata['id_categorie'] ?? 0) == $cat['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['nume']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <!-- selecteaza dificultatea lectiei -->
                <label>Dificultate</label>
                <select name="difficulty" id="difficulty">
                    <?php foreach(['Începător', 'Intermediar', 'Avansat'] as $dif): ?>
                        <option value="<?= $dif ?>" 
                            <?= (isset($_POST['difficulty']) ? $_POST['difficulty'] === $dif : ($lectie_editata['dificultate'] ?? '') === $dif) ? 'selected' : '' ?>>
                            <?= $dif ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <!-- campuri dinamice generate de javascript -->
                <div id="fields-container"></div>

                <div class="buttons">
                    <button type="button" onclick="adaugaParagraf()">Adaugă paragraf</button>
                    <button type="button" onclick="adaugaImagine()">Adaugă imagine</button>
                    <button type="button" onclick="adaugaSfat()">Adaugă sfat</button>
                    <button type="button" onclick="adaugaSectiune2Col()">Adaugă secțiune cu 2 coloane</button>
                </div>

                <label>Momentul propice</label>
                <input type="text" name="moment_propice" id="moment_propice" placeholder="ex: Februarie - Martie" 
                    value="<?= htmlspecialchars($_POST['moment_propice'] ?? $lectie_editata['moment_propice'] ?? '') ?>">

                <label>Imagine banner</label>
                <div class="image_field" id="banner_field">
                    <input type="file" name="imagine_banner" accept="image/*">
                </div>

                <button type="submit" name="actiune" value="draft">Salvează ca draft</button>
                <button type="submit" name="actiune" value="publicata">Publică lecția</button>
            </form>
        </div>

        <div class="preview" id="preview">
            <h2>Preview</h2>
            <div id="preview-continut">
                <p class="preview-placeholder">Începe să scrii pentru a vedea preview-ul...</p>
            </div>
        </div>
    </div>

    <!-- datele campurilor existente pentru restaurare in javascript -->
    <script>
        const campuriSalvate = <?= json_encode(
            $campuri_salvate ?: array_map(function($c) {
                if($c['tip'] == 1) return ['tip' => 1, 'valoare' => $c['continut']];
                if($c['tip'] == 2) return ['tip' => 2, 'imagine_existenta' => $c['imagine'] ?? ''];
                if($c['tip'] == 3) return ['tip' => 3, 'valoare' => $c['sfat_practic']];
                if($c['tip'] == 4) {
                    $col = json_decode($c['continut'], true);
                    return ['tip' => 4, 
                        'tip_stanga' => $col['tip_stanga'], 'tip_dreapta' => $col['tip_dreapta'],
                        'text_stanga' => $col['text_stanga'], 'text_dreapta' => $col['text_dreapta']];
                }
            }, $campuri_editare)
        ) ?>;
    </script>
    <script src="/Proiect-Tehnologii-Web/javascripts/create_lesson.js"></script>
</body>
</html>