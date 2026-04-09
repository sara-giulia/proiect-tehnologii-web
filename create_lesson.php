<?php
    session_start();
    if(!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    try {
        $conn = new PDO("mysql:host=localhost;dbname=gat;charset=utf8", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Eroare conexiune: " . $e->getMessage());
    }

    $stmt = $conn->prepare("SELECT u.* FROM utilizatori u JOIN admin a ON u.id = a.id_utilizator WHERE u.id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$user) {
        header("Location: index.php");
        exit();
    }

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $titlu = $_POST['title'];
        $descriere = $_POST['descriere'];
        $dificultate = $_POST['difficulty'];
        $categorie = (int) $_POST['tag'];
        $submitLesson = true;

        $tipuri = $_POST['numar_campuri'] ?? [];
        $paragrafe = $_POST['paragrafe'] ?? [];
        $sfaturi = $_POST['sfaturi'] ?? [];

        $p_idx = 0;
        $s_idx = 0;

        echo "<div>";

        foreach ($tipuri as $type) {

            if ($type == 1) {
                $text = htmlspecialchars($paragrafe[$p_idx] ?? '');
                $p_idx++;

            } 
            elseif ($type == 3) {
            $text = htmlspecialchars($sfaturi[$s_idx] ?? '');
            $s_idx++;
            }
        }

        echo "</div>";

        if(empty($titlu)){
            echo '<span style="color: red;">Titlul nu poate fi gol!</span>';
            $submitLesson = false;
        }

        $are_sfat = in_array('3', $tipuri);
        if (!$are_sfat) {
            echo '<span style="color: red;">Lecția trebuie să aibă cel puțin un sfat practic!</span>';
            $submitLesson = false;
        }

        $are_imagine = in_array('2', $tipuri);
        if (!$are_imagine) {
            echo '<span style="color: red;">Lecția trebuie să aibă cel puțin o imagine!</span>';
            $submitLesson = false;
        }

        if($submitLesson) {

            $paragrafe = $_POST['paragrafe'] ?? null;
            $sfaturi = $_POST['sfaturi'] ?? null;
            $imagini = $_FILES['imageField'] ?? null;

            $stmt = $conn->prepare("INSERT INTO lectii (titlu, descriere, dificultate, id_categorie, id_autor, moment_propice)
            VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $titlu, $descriere, $dificultate, $categorie, $_SESSION['user_id'],
                $_POST['moment_propice'] ?? ''
            ]);

            $lesson_id = $conn->lastInsertId();

            $ordine = 1;
            $p_idx = 0;
            $s_idx = 0;
            $img_idx = 0;
            $col_idx = 0;
            
            foreach ($tipuri as $type) {

                if ($type == 1) {
                    $text = $paragrafe[$p_idx] ?? '';
                    $p_idx++;
                    $stmt = $conn->prepare("INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$lesson_id, $text, $ordine, 1]);

                } elseif ($type == 2) {
                    $cale = '';
                    if ($imagini && isset($imagini['tmp_name'][$img_idx]) && $imagini['error'][$img_idx] === 0) {
                        $extensii_permise = ['jpg', 'jpeg', 'png', 'webp'];
                        $extensie = strtolower(pathinfo($imagini['name'][$img_idx], PATHINFO_EXTENSION));
                        if (in_array($extensie, $extensii_permise)) {
                            $numeFisier = uniqid() . '.' . $extensie;
                            $cale = 'images/lectii/' . $numeFisier;
                            move_uploaded_file($imagini['tmp_name'][$img_idx], $cale);
                        }
                    }
                    $stmt = $conn->prepare("INSERT INTO campuri_lectie (id_lectie, imagine, ordine, tip) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$lesson_id, $cale, $ordine, 2]);
                    $img_idx++;

                } elseif ($type == 3) {
                    $text = $sfaturi[$s_idx] ?? '';
                    $s_idx++;
                    $stmt = $conn->prepare("INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine, tip) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$lesson_id, $text, $ordine, 3]);

                } elseif ($type == 4) {
                    $tip_stanga = $_POST['col_stanga_tip'][$col_idx] ?? 'text';
                    $tip_dreapta = $_POST['col_dreapta_tip'][$col_idx] ?? 'text';
                    $text_stanga = $_POST['col_stanga_text'][$col_idx] ?? '';
                    $text_dreapta = $_POST['col_dreapta_text'][$col_idx] ?? '';

                    $img_stanga = '';
                    if ($tip_stanga === 'imagine' && isset($_FILES['col_stanga_imagine']['tmp_name'][$col_idx])) {
                        $f = $_FILES['col_stanga_imagine'];
                        if ($f['error'][$col_idx] === 0) {
                            $ext = strtolower(pathinfo($f['name'][$col_idx], PATHINFO_EXTENSION));
                            if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                                $nume = uniqid() . '.' . $ext;
                                $img_stanga = 'images/' . $nume;
                                move_uploaded_file($f['tmp_name'][$col_idx], $img_stanga);
                            }
                        }
                    }

                    $img_dreapta = '';
                    if ($tip_dreapta === 'imagine' && isset($_FILES['col_dreapta_imagine']['tmp_name'][$col_idx])) {
                        $f = $_FILES['col_dreapta_imagine'];
                        if ($f['error'][$col_idx] === 0) {
                            $ext = strtolower(pathinfo($f['name'][$col_idx], PATHINFO_EXTENSION));
                            if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                                $nume = uniqid() . '.' . $ext;
                                $img_dreapta = 'images/' . $nume;
                                move_uploaded_file($f['tmp_name'][$col_idx], $img_dreapta);
                            }
                        }
                    }

                    $continut = json_encode([
                        'tip_stanga' => $tip_stanga,
                        'tip_dreapta' => $tip_dreapta,
                        'text_stanga' => $text_stanga,
                        'text_dreapta' => $text_dreapta,
                        'img_stanga' => $img_stanga,
                        'img_dreapta' => $img_dreapta
                    ]);

                    $stmt = $conn->prepare("INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$lesson_id, $continut, $ordine, 4]);
                    $col_idx++;
                }

                $ordine++;
            }

            echo '<span style="color: lime;">Lectie creata cu succes!</span>';
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creează lecție</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/create_lesson.css">    
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/lectie.css">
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
            <h2>Creează o lecție nouă</h2>
            <form method="POST" autocomplete="off" id="formLectie" enctype="multipart/form-data">
                <input type="text" name="title" id="title" placeholder="Titlu lecție" maxlength="128" required>
                <input type="text" name="descriere" id="descriere" placeholder="Descriere scurtă">
                
                <label>Categorie</label>
                <select name="tag" id="tag">
                    <?php
                    $sql = $conn->query("SELECT id, nume FROM categorii");
                    while ($categorie = $sql->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    <option value="<?= $categorie['id'] ?>"><?= $categorie['nume'] ?></option>
                    <?php } ?>
                </select>

                <label>Dificultate</label>
                <select name="difficulty" id="difficulty">
                    <option value="Începător">Începător</option>
                    <option value="Intermediar">Intermediar</option>
                    <option value="Avansat">Avansat</option>
                </select>

                <div id="fields-container"></div>

                <div class="buttons">
                <button type="button" onclick="adaugaParagraf()">Adaugă paragraf</button>
                <button type="button" onclick="adaugaImagine()">Adaugă imagine</button>
                <button type="button" onclick="adaugaSfat()">Adaugă sfat</button>
                <button type="button" onclick="adaugaSectiune2Col()">Adaugă secțiune cu 2 coloane</button>
                </div>

                <label>Momentul propice</label>
                <input type="text" name="moment_propice" id="moment_propice" placeholder="ex: Februarie - Martie">

                <button type="submit">Creează lecție</button>
            </form>
        </div>

        <div class="preview" id="preview">
            <h2>Preview</h2>
            <div id="preview-continut">
                <p style="color: gray;">Începe să scrii pentru a vedea preview-ul...</p>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('#formLectie input[type="text"], #formLectie textarea, #formLectie select').forEach(el => {
        el.addEventListener('input', actualizeazaPreview);
        el.addEventListener('change', actualizeazaPreview);
    });

    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                this.dataset.previewUrl = URL.createObjectURL(this.files[0]);
            }
            actualizeazaPreview();
        });
    });

    function actualizeazaPreview() {
        const date = new FormData();
        document.querySelectorAll('#formLectie input[type="text"], #formLectie textarea, #formLectie select').forEach(input => {
            date.append(input.name, input.value);
        });

        document.querySelectorAll('#formLectie input[type="hidden"]').forEach(input => {
            date.append(input.name, input.value);
        });
    
        let imgIdx = 0;
        document.querySelectorAll('#formLectie input[type="file"]').forEach((input) => {
            if (input.dataset.previewUrl) {
                date.append('img_preview_' + imgIdx, input.dataset.previewUrl);
            }
        imgIdx++; 
        });

        let colIdx = 0;
        document.querySelectorAll('.sectiune-2col').forEach(sectiune => {
            sectiune.querySelectorAll('.coloana').forEach((coloana, i) => {
                const parte = i === 0 ? 'stanga' : 'dreapta';
                const fileInput = coloana.querySelector('input[type="file"]');
                if (fileInput && fileInput.dataset.previewUrl) {
                    date.append('col_' + parte + '_imagine_preview_' + colIdx, fileInput.dataset.previewUrl);
                }
            });
            colIdx++;
        });
    
        fetch('/Proiect-Tehnologii-Web/preview_lectie.php', {
            method: 'POST',
            body: date
        })
        .then(r => r.text())
        .then(html => {
            document.getElementById('preview-continut').innerHTML = html;
        });
    }

    function adaugaListener(div) {
        div.querySelectorAll('textarea').forEach(el => {
            el.addEventListener('input', actualizeazaPreview);
        });

        div.querySelectorAll('select').forEach(el => {
            el.addEventListener('change', actualizeazaPreview);
        });

        div.querySelectorAll('input[type="file"]').forEach(el => {
            el.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    this.dataset.previewUrl = URL.createObjectURL(this.files[0]);
                }
                actualizeazaPreview();
            });
        });
    }

    function adaugaParagraf() {
        const container = document.getElementById('fields-container');

        const index = document.querySelectorAll('textarea[name="paragrafe[]"]').length + 1;

        const div = document.createElement('div');
        div.className = 'field';

        div.innerHTML = `
            <label>Paragraf ${index}<br>
            <div class="paragrafe">
            <textarea name="paragrafe[]"></textarea>
            </label>
            <input type="hidden" name="numar_campuri[]" value="1">
            <button type="button" onclick="stergeCamp(this)">Șterge</button>
            </div>
        `;

        container.appendChild(div);

        adaugaListener(div);
        actualizeazaPreview()
    }

    function adaugaImagine() {
        const container = document.getElementById('fields-container');
        const index = document.querySelectorAll('input[name="imageField[]"]').length + 1;

        const div = document.createElement('div');
        div.className = 'field';

        div.innerHTML = `
            <label>Imagine ${index}</label>
            <div class="image_field">
                <input type="file" name="imageField[]" accept="image/*">
            </div>
            <input type="hidden" name="numar_campuri[]" value="2">
            <button type="button" onclick="stergeCamp(this)">Șterge</button>
        `;

        container.appendChild(div);
        adaugaListener(div);
        actualizeazaPreview();
    }

    function adaugaSfat() {
        const container = document.getElementById('fields-container');
    
        const index = document.querySelectorAll('textarea[name="sfaturi[]"]').length + 1;

        const div = document.createElement('div');

        div.className = 'field';

        div.innerHTML = `
            <label>Sfat ${index}<br>
            <div class="tips_field">
            <textarea name="sfaturi[]"></textarea>
            </label>
            <input type="hidden" name="numar_campuri[]" value="3">
            <button type="button" onclick="stergeCamp(this)">Șterge</button>
            </div>
        `;

        container.appendChild(div);

        adaugaListener(div);
        actualizeazaPreview()
    }


    function stergeCamp(btn) {
        btn.closest('.field').remove();
        actualizeazaPreview()
    }


    adaugaParagraf();

    function adaugaSectiune2Col() {
        const container = document.getElementById('fields-container');
        const index = document.querySelectorAll('.sectiune-2col').length + 1;

        const div = document.createElement('div');
        div.className = 'field sectiune-2col';

        div.innerHTML = `
            <label>Secțiune 2 coloane ${index}</label>
            <div class="doua-coloane">
                <div class="coloana">
                    <select class="tip-coloana" onchange="schimbaTip(this)">
                        <option value="text">Text</option>
                        <option value="imagine">Imagine</option>
                    </select>
                    <textarea name="col_stanga_text[]" rows="4" placeholder="Text stânga..."></textarea>
                    <input type="hidden" name="col_stanga_tip[]" value="text">
                </div>
                <div class="coloana">
                    <select class="tip-coloana" onchange="schimbaTip(this)">
                        <option value="text">Text</option>
                        <option value="imagine">Imagine</option>
                    </select>
                    <textarea name="col_dreapta_text[]" rows="4" placeholder="Text dreapta..."></textarea>
                    <input type="hidden" name="col_dreapta_tip[]" value="text">
                </div>
            </div>
            <input type="hidden" name="numar_campuri[]" value="4">
            <button type="button" onclick="stergeCamp(this)">Șterge</button>
        `;

        container.appendChild(div);
        adaugaListener(div);
        actualizeazaPreview();
    }

    function schimbaTip(select) {
        const coloana = select.parentElement;
        const tip = select.value;
        const hiddenTip = coloana.querySelector('input[type="hidden"]');
        
        coloana.querySelectorAll('textarea, input[type="file"]').forEach(el => el.remove());
        
        if (tip === 'text') {
            const textarea = document.createElement('textarea');
            textarea.rows = 4;
            textarea.placeholder = 'Text...';
            const name = hiddenTip.name.replace('tip', 'text');
            textarea.name = name;
            coloana.appendChild(textarea);
            textarea.addEventListener('input', actualizeazaPreview);
        } else {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/*';
            const name = hiddenTip.name.replace('tip', 'imagine');
            input.name = name;
            coloana.appendChild(input);
            input.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    this.dataset.previewUrl = URL.createObjectURL(this.files[0]);
                }
                actualizeazaPreview();
            });
        }
        
        hiddenTip.value = tip;
        actualizeazaPreview();
    }
    </script>
</body>
</html>