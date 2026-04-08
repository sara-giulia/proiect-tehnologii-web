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
            foreach ($tipuri as $type) {

                if ($type == 1) {
                    $text = $paragrafe[$p_idx] ?? '';
                    $p_idx++;
                    $stmt = $conn->prepare("INSERT INTO campuri_lectie (id_lectie, continut, ordine)
                    VALUES (?, ?, ?)");
                    $stmt->execute([
                    $lesson_id, $text, $ordine
                    ]);

                } 
                elseif ($type == 2) {
                    $cale = '';
    
                    if ($imagini && isset($imagini['tmp_name'][$img_idx]) && $imagini['error'][$img_idx] === 0) {
                        $extensii_permise = ['jpg', 'jpeg', 'png', 'webp'];
                        $extensie = strtolower(pathinfo($imagini['name'][$img_idx], PATHINFO_EXTENSION));
        
                        if (in_array($extensie, $extensii_permise)) {
                            $numeFisier = uniqid() . '.' . $extensie;
                            $cale = 'images/' . $numeFisier;
                            move_uploaded_file($imagini['tmp_name'][$img_idx], $cale);
                        }
                    }
    
                    $stmt = $conn->prepare("INSERT INTO campuri_lectie (id_lectie, imagine, ordine) VALUES (?, ?, ?)");
                    $stmt->execute([$lesson_id, $cale, $ordine]);
    
                    $img_idx++;
                } 
                elseif ($type == 3) {
                    $text = $sfaturi[$s_idx] ?? '';
                    $s_idx++;
                    $stmt = $conn->prepare("INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine)
                    VALUES (?, ?, ?)");
                    $stmt->execute([
                    $lesson_id, $text, $ordine
                    ]);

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
            <label>Imagine ${index}<br>
            <div class="image_field">
            <input type="file" name="imageField[]">
            </label>
            <input type="hidden" name="numar_campuri[]" value="2">
            </div>
            <button type="button" onclick="stergeCamp(this)">Șterge</button>
        `;

        container.appendChild(div);

        adaugaListener(div);
        actualizeazaPreview()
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
    </script>
</body>
</html>