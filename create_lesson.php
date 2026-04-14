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

    $lectie_editata = null;
    $campuri_editare = [];

    if(isset($_GET['id'])) {
        $id_editare = (int) $_GET['id'];
        $stmt = $conn->prepare("SELECT * FROM lectii WHERE id = ? AND id_autor = ?");
        $stmt->execute([$id_editare, $_SESSION['user_id']]);
        $lectie_editata = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($lectie_editata) {
            $campuri_stmt = $conn->prepare("SELECT * FROM campuri_lectie WHERE id_lectie = ? ORDER BY ordine ASC");
            $campuri_stmt->execute([$id_editare]);
            $campuri_editare = $campuri_stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    $stmt = $conn->prepare("SELECT u.* FROM utilizatori u JOIN admin a ON u.id = a.id_utilizator WHERE u.id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$user) {
        header("Location: index.php");
        exit();
    }

    $campuri_salvate = [];
    $submitLesson = true;

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $titlu = $_POST['title'];
        $descriere = $_POST['descriere'];
        $dificultate = $_POST['difficulty'];
        $categorie = (int) $_POST['tag'];
        $tipuri = $_POST['numar_campuri'] ?? [];
        $paragrafe = $_POST['paragrafe'] ?? [];
        $sfaturi = $_POST['sfaturi'] ?? [];
        $status = $_POST['actiune'] === 'publicata' ? 'publicata' : 'draft';

        if(empty($titlu)){
            echo '<span style="color: red;">Titlul nu poate fi gol!</span>';
            $submitLesson = false;
        }

        if($status === 'publicata'){
            $are_sfat = in_array('3', $tipuri);
            if(!$are_sfat){
                echo '<span style="color: red;">Lecția trebuie să aibă cel puțin un sfat practic!</span>';
                $submitLesson = false;
            }

            $are_imagine = in_array('2', $tipuri);
            if(!$are_imagine){
                echo '<span style="color: red;">Lecția trebuie să aibă cel puțin o imagine!</span>';
                $submitLesson = false;
            }

            $are_paragraf = in_array('1', $tipuri);
            if(!$are_paragraf){
                echo '<span style="color: red;">Lecția trebuie să aibă cel puțin un paragraf!</span>';
                $submitLesson = false;
            }
        }

        if(!$submitLesson){
            $p = 0; $s = 0; $img = 0; $col = 0;
            foreach($tipuri as $tip){
                if($tip == 1){
                    $campuri_salvate[] = ['tip' => 1, 'valoare' => $_POST['paragrafe'][$p] ?? ''];
                    $p++;
                } elseif($tip == 2){
                    $campuri_salvate[] = ['tip' => 2];
                    $img++;
                } elseif($tip == 3){
                    $campuri_salvate[] = ['tip' => 3, 'valoare' => $_POST['sfaturi'][$s] ?? ''];
                    $s++;
                } elseif($tip == 4){
                    $campuri_salvate[] = [
                        'tip' => 4,
                        'tip_stanga' => $_POST['col_stanga_tip'][$col] ?? 'text',
                        'tip_dreapta' => $_POST['col_dreapta_tip'][$col] ?? 'text',
                        'text_stanga' => $_POST['col_stanga_text'][$col] ?? '',
                        'text_dreapta' => $_POST['col_dreapta_text'][$col] ?? '',
                    ];
                    $col++;
                }
            }
        }

        if($submitLesson){
            $imagini = $_FILES['imageField'] ?? null;

            $banner = '';
            if(isset($_FILES['imagine_banner']) && $_FILES['imagine_banner']['error'] === 0 && $_FILES['imagine_banner']['size'] > 0){
                $ext = strtolower(pathinfo($_FILES['imagine_banner']['name'], PATHINFO_EXTENSION));
                if(in_array($ext, ['jpg','jpeg','png','webp'])){
                    $nume = uniqid() . '.' . $ext;
                    $banner = 'images/lectii/' . $nume;
                    move_uploaded_file($_FILES['imagine_banner']['tmp_name'], $banner);
                }
            } elseif($lectie_editata && empty($banner)){
                $banner = $_POST['banner_existent'] ?? $lectie_editata['imagine_banner'] ?? '';
            }

            if($lectie_editata){
                $stmt = $conn->prepare("UPDATE lectii SET titlu=?, descriere=?, dificultate=?, id_categorie=?, moment_propice=?, status=?, imagine_banner=? WHERE id=?");
                $stmt->execute([
                    $titlu, $descriere, $dificultate, $categorie,
                    $_POST['moment_propice'] ?? '', $status, $lectie_editata['id'], $banner
                ]);
                $lesson_id = $lectie_editata['id'];
                $conn->prepare("DELETE FROM campuri_lectie WHERE id_lectie = ?")->execute([$lesson_id]);
            } else {
                $stmt = $conn->prepare("INSERT INTO lectii (titlu, descriere, dificultate, id_categorie, id_autor, moment_propice, status, imagine_banner) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $titlu, $descriere, $dificultate, $categorie, $_SESSION['user_id'],
                    $_POST['moment_propice'] ?? '', $status, $banner
                ]);
                $lesson_id = $conn->lastInsertId();
            }

            $ordine = 1;
            $p_idx = 0;
            $s_idx = 0;
            $img_idx = 0;
            $col_idx = 0;

            foreach($tipuri as $type){
                if($type == 1){
                    $text = $paragrafe[$p_idx] ?? '';
                    $p_idx++;
                    $stmt = $conn->prepare("INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$lesson_id, $text, $ordine, 1]);

                } elseif($type == 2){
                    $cale = '';
                    
                    if($imagini && isset($imagini['tmp_name'][$img_idx]) && $imagini['error'][$img_idx] === 0 && $imagini['size'][$img_idx] > 0){
                        $extensii_permise = ['jpg', 'jpeg', 'png', 'webp'];
                        $extensie = strtolower(pathinfo($imagini['name'][$img_idx], PATHINFO_EXTENSION));
                        if(in_array($extensie, $extensii_permise)){
                            $numeFisier = uniqid() . '.' . $extensie;
                            $cale = 'images/lectii/' . $numeFisier;
                            move_uploaded_file($imagini['tmp_name'][$img_idx], $cale);
                        }
                    }
                    
                    if(empty($cale) && $lectie_editata){
                        $imagine_veche = $_POST['imagine_existenta_' . $img_idx] ?? '';
                        $cale = $imagine_veche;
                    }
                    
                    $stmt = $conn->prepare("INSERT INTO campuri_lectie (id_lectie, imagine, ordine, tip) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$lesson_id, $cale, $ordine, 2]);
                    $img_idx++;
                } elseif($type == 3){
                    $text = $sfaturi[$s_idx] ?? '';
                    $s_idx++;
                    $stmt = $conn->prepare("INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine, tip) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$lesson_id, $text, $ordine, 3]);

                } elseif($type == 4){
                    $tip_stanga = $_POST['col_stanga_tip'][$col_idx] ?? 'text';
                    $tip_dreapta = $_POST['col_dreapta_tip'][$col_idx] ?? 'text';
                    $text_stanga = $_POST['col_stanga_text'][$col_idx] ?? '';
                    $text_dreapta = $_POST['col_dreapta_text'][$col_idx] ?? '';

                    $img_stanga = '';
                    if($tip_stanga === 'imagine' && isset($_FILES['col_stanga_imagine']['tmp_name'][$col_idx])){
                        $f = $_FILES['col_stanga_imagine'];
                        if($f['error'][$col_idx] === 0){
                            $ext = strtolower(pathinfo($f['name'][$col_idx], PATHINFO_EXTENSION));
                            if(in_array($ext, ['jpg','jpeg','png','webp'])){
                                $nume = uniqid() . '.' . $ext;
                                $img_stanga = 'images/lectii/' . $nume;
                                move_uploaded_file($f['tmp_name'][$col_idx], $img_stanga);
                            }
                        }
                    }

                    $img_dreapta = '';
                    if($tip_dreapta === 'imagine' && isset($_FILES['col_dreapta_imagine']['tmp_name'][$col_idx])){
                        $f = $_FILES['col_dreapta_imagine'];
                        if($f['error'][$col_idx] === 0){
                            $ext = strtolower(pathinfo($f['name'][$col_idx], PATHINFO_EXTENSION));
                            if(in_array($ext, ['jpg','jpeg','png','webp'])){
                                $nume = uniqid() . '.' . $ext;
                                $img_dreapta = 'images/lectii/' . $nume;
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

            if($lectie_editata || $status === 'draft') {
                echo '<script>window.location.href = "drafts.php";</script>';
            } else {
                echo '<script>window.location.href = "lectie.php?id=' . $lesson_id . '";</script>';
            }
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
                <input type="text" name="title" id="title" placeholder="Titlu lecție" maxlength="128"
                    value="<?= htmlspecialchars($_POST['title'] ?? $lectie_editata['titlu'] ?? '') ?>">
                <input type="text" name="descriere" id="descriere" placeholder="Descriere scurtă" 
                    value="<?= htmlspecialchars($_POST['descriere'] ?? $lectie_editata['descriere'] ?? '') ?>">
                
                <label>Categorie</label>
                <select name="tag" id="tag">
                    <?php
                    $sql = $conn->query("SELECT id, nume FROM categorii");
                    while ($categorie = $sql->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    <option value="<?= $categorie['id'] ?>" 
                        <?= (isset($_POST['tag']) ? $_POST['tag'] == $categorie['id'] : ($lectie_editata['id_categorie'] ?? 0) == $categorie['id']) ? 'selected' : '' ?>>
                        <?= $categorie['nume'] ?>
                    </option>
                    <?php } ?>
                </select>

                <label>Dificultate</label>
                <select name="difficulty" id="difficulty">
                    <option value="Începător" <?= (isset($_POST['difficulty']) ? $_POST['difficulty'] === 'Începător' : 
                        ($lectie_editata['dificultate'] ?? '') === 'Începător') ? 'selected' : '' ?>>Începător</option>
                    <option value="Intermediar" <?= (isset($_POST['difficulty']) ? $_POST['difficulty'] === 'Intermediar' : 
                        ($lectie_editata['dificultate'] ?? '') === 'Intermediar') ? 'selected' : '' ?>>Intermediar</option>
                    <option value="Avansat" <?= (isset($_POST['difficulty']) ? $_POST['difficulty'] === 'Avansat' : 
                        ($lectie_editata['dificultate'] ?? '') === 'Avansat') ? 'selected' : '' ?>>Avansat</option>
                </select>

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
                    <input type="file" name="imagine_banner" id="imagine_banner" accept="image/*">
                </div>

                <button type="submit" name="actiune" value="draft">Salvează ca draft</button>
                <button type="submit" name="actiune" value="publicata">Publică lecția</button>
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
        const campuriSalvate = <?= json_encode(
            $campuri_salvate ?: array_map(function($c) {
                if($c['tip'] == 1) return ['tip' => 1, 'valoare' => $c['continut']];
                if($c['tip'] == 2) return ['tip' => 2, 'imagine_existenta' => $c['imagine'] ?? ''];
                if($c['tip'] == 3) return ['tip' => 3, 'valoare' => $c['sfat_practic']];
                if($c['tip'] == 4) {
                    $col = json_decode($c['continut'], true);
                    return ['tip' => 4, 
                        'tip_stanga' => $col['tip_stanga'],
                        'tip_dreapta' => $col['tip_dreapta'],
                        'text_stanga' => $col['text_stanga'],
                        'text_dreapta' => $col['text_dreapta']];
                }
            }, $campuri_editare)
        ) ?>;
    </script>
    <script src="./javascripts/create_lesson.js"></script>
</body>
</html>