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

    function uploadImagine($numeCamp) {
        if (isset($_FILES[$numeCamp]) && $_FILES[$numeCamp]['error'] === 0) {
            $extensii_permise = ['jpg', 'jpeg', 'png', 'webp'];
            $extensie = strtolower(pathinfo($_FILES[$numeCamp]['name'], PATHINFO_EXTENSION));
            
            if (!in_array($extensie, $extensii_permise)) {
                return '';
            }
            
            $numeFisier = uniqid() . '.' . $extensie;
            $cale = 'images/' . $numeFisier;
            
            if (move_uploaded_file($_FILES[$numeCamp]['tmp_name'], $cale)) {
                return $cale;
            }
        }
        return '';
    }

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $titlu = $_POST['title'];
        $descriere = $_POST['descriere'];
        $dificultate = $_POST['difficulty'];
        $categorie = (int) $_POST['tag'];
        $continut = $_POST['content'];
        $submitLesson = true;

        if(empty($titlu)){
            echo '<span style="color: red;">Titlul nu poate fi gol!</span>';
            $submitLesson = false;
        }

        if(empty($continut)){
            echo '<span style="color: red;">Continutul lectiei nu poate fi gol!</span>';
            $submitLesson = false;
        }

        if($submitLesson) {
            $stmt = $conn->prepare("INSERT INTO lectii (titlu, descriere, continut, dificultate, id_categorie, id_autor, imagine_1, text_1, sfat_practic, imagine_2, text_2, imagine_3, text_3, imagine_4, text_4, moment_propice)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $titlu, $descriere, $continut, $dificultate, $categorie, $_SESSION['user_id'],
                uploadImagine('imagine_1'), $_POST['text_1'] ?? '',
                $_POST['sfat_practic'] ?? '',
                uploadImagine('imagine_2'), $_POST['text_2'] ?? '',
                uploadImagine('imagine_3'), $_POST['text_3'] ?? '',
                uploadImagine('imagine_4'), $_POST['text_4'] ?? '',
                $_POST['moment_propice'] ?? ''
            ]);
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

                <label>Conținut principal</label>
                <textarea name="content" id="content" placeholder="Conținut lecție" rows="4"></textarea>

                <label>Imagine 1</label>
                <input type="file" name="imagine_1" id="imagine_1" accept="lesson_images/*">

                <label>Text 1</label>
                <textarea name="text_1" id="text_1" rows="3" placeholder="Text după imaginea principală"></textarea>

                <label>Sfat practic</label>
                <textarea name="sfat_practic" id="sfat_practic" rows="2" placeholder="Sfat practic"></textarea>

                <label>Imagine 2</label>
                <input type="file" name="imagine_2" id="imagine_2" accept="lesson_images/*">

                <label>Text 2</label>
                <textarea name="text_2" id="text_2" rows="3"></textarea>

                <label>Imagine 3</label>
                <input type="file" name="imagine_3" id="imagine_3" accept="lesson_images/*">

                <label>Text 3</label>
                <textarea name="text_3" id="text_3" rows="3"></textarea>

                <label>Imagine 4</label>
                <input type="file" name="imagine_4" id="imagine_4" accept="lesson_images/*">

                <label>Text 4</label>
                <textarea name="text_4" id="text_4" rows="3"></textarea>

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
        
        document.querySelectorAll('input[type="file"]').forEach(input => {
            if (input.dataset.previewUrl) {
                date.append(input.name + '_preview', input.dataset.previewUrl);
            }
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
    </script>
</body>
</html>