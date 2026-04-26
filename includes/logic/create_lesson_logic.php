<?php
    require_once __DIR__ . '/../init.php';

    // doar adminii pot crea lectii
    if(!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $admin = DB::getRow("SELECT u.* FROM utilizatori u 
        JOIN admin a ON u.id = a.id_utilizator WHERE u.id = ?", 
        [$_SESSION['user_id']]);

    if(!$admin) {
        header("Location: index.php");
        exit();
    }

    // daca exista id in URL incarcam lectia pentru editare
    $lectie_editata = null;
    $campuri_editare = [];
    $campuri_salvate = [];
    $submitLesson = true;
    $eroare = null;
    $categorii = [];

    if(isset($_GET['id'])) {
        $id_editare = (int) $_GET['id'];
        $lectie_editata = DB::getRow("SELECT * FROM lectii WHERE id = ? AND id_autor = ?", 
            [$id_editare, $_SESSION['user_id']]);
        
        if($lectie_editata) {
            $campuri_editare = DB::getData("SELECT * FROM campuri_lectie 
                WHERE id_lectie = ? ORDER BY ordine ASC", [$id_editare]);
        }
    }

    // ia categoriile pentru select
    $categorii = DB::getData("SELECT id, nume FROM categorii");

    $campuri_salvate = [];
    $submitLesson = true;
    $eroare = null;

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $titlu = $_POST['title'];
        $descriere = $_POST['descriere'];
        $dificultate = $_POST['difficulty'];
        $categorie = (int) $_POST['tag'];
        $tipuri = $_POST['numar_campuri'] ?? [];
        $paragrafe = $_POST['paragrafe'] ?? [];
        $sfaturi = $_POST['sfaturi'] ?? [];
        $status = $_POST['actiune'] === 'publicata' ? 'publicata' : 'draft';

        // validari doar la publicare
        if(empty($titlu)){
            $eroare = "Titlul nu poate fi gol!";
            $submitLesson = false;
        }

        if($status === 'publicata'){
            if(!in_array('3', $tipuri)){
                $eroare = "Lecția trebuie să aibă cel puțin un sfat practic!";
                $submitLesson = false;
            }
            if(!in_array('2', $tipuri)){
                $eroare = "Lecția trebuie să aibă cel puțin o imagine!";
                $submitLesson = false;
            }
            if(!in_array('1', $tipuri)){
                $eroare = "Lecția trebuie să aibă cel puțin un paragraf!";
                $submitLesson = false;
            }
        }

        // pastreaza campurile daca e eroare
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

            // upload banner
            $banner = '';
            if(isset($_FILES['imagine_banner']) && $_FILES['imagine_banner']['error'] === 0 && $_FILES['imagine_banner']['size'] > 0){
                $ext = strtolower(pathinfo($_FILES['imagine_banner']['name'], PATHINFO_EXTENSION));
                if(in_array($ext, ['jpg','jpeg','png','webp'])){
                    $nume = uniqid() . '.' . $ext;
                    $banner = 'images/lectii/' . $nume;
                    move_uploaded_file($_FILES['imagine_banner']['tmp_name'], $banner);
                }
            } elseif($lectie_editata){
                $banner = $_POST['banner_existent'] ?? $lectie_editata['imagine_banner'] ?? '';
            }

            // update sau insert lectie
            if($lectie_editata){
                DB::execute("UPDATE lectii SET titlu=?, descriere=?, dificultate=?, id_categorie=?, moment_propice=?, status=?, imagine_banner=? WHERE id=?",
                    [$titlu, $descriere, $dificultate, $categorie, $_POST['moment_propice'] ?? '', $status, $banner, $lectie_editata['id']]);
                $lesson_id = $lectie_editata['id'];
                DB::execute("DELETE FROM campuri_lectie WHERE id_lectie = ?", [$lesson_id]);
            } else {
                DB::execute("INSERT INTO lectii (titlu, descriere, dificultate, id_categorie, id_autor, moment_propice, status, imagine_banner) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                    [$titlu, $descriere, $dificultate, $categorie, $_SESSION['user_id'], $_POST['moment_propice'] ?? '', $status, $banner]);
                $lesson_id = DB::lastInsertId();
            }

            // salveaza campurile lectiei
            $ordine = 1;
            $p_idx = 0; $s_idx = 0; $img_idx = 0; $col_idx = 0;

            foreach($tipuri as $type){
                if($type == 1){
                    DB::execute("INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES (?, ?, ?, ?)",
                        [$lesson_id, $paragrafe[$p_idx] ?? '', $ordine, 1]);
                    $p_idx++;

                } elseif($type == 2){
                    // upload imagine lectie
                    $cale = '';
                    if($imagini && isset($imagini['tmp_name'][$img_idx]) && $imagini['error'][$img_idx] === 0 && $imagini['size'][$img_idx] > 0){
                        $ext = strtolower(pathinfo($imagini['name'][$img_idx], PATHINFO_EXTENSION));
                        if(in_array($ext, ['jpg','jpeg','png','webp'])){
                            $numeFisier = uniqid() . '.' . $ext;
                            $cale = 'images/lectii/' . $numeFisier;
                            move_uploaded_file($imagini['tmp_name'][$img_idx], $cale);
                        }
                    }
                    // pastreaza imaginea veche daca nu s a uploadat una noua
                    if(empty($cale) && $lectie_editata){
                        $cale = $_POST['imagine_existenta_' . $img_idx] ?? '';
                    }
                    DB::execute("INSERT INTO campuri_lectie (id_lectie, imagine, ordine, tip) VALUES (?, ?, ?, ?)",
                        [$lesson_id, $cale, $ordine, 2]);
                    $img_idx++;

                } elseif($type == 3){
                    DB::execute("INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine, tip) VALUES (?, ?, ?, ?)",
                        [$lesson_id, $sfaturi[$s_idx] ?? '', $ordine, 3]);
                    $s_idx++;

                } elseif($type == 4){
                    // sectiune 2 coloane - upload imagini daca exista
                    $tip_stanga = $_POST['col_stanga_tip'][$col_idx] ?? 'text';
                    $tip_dreapta = $_POST['col_dreapta_tip'][$col_idx] ?? 'text';
                    $text_stanga = $_POST['col_stanga_text'][$col_idx] ?? '';
                    $text_dreapta = $_POST['col_dreapta_text'][$col_idx] ?? '';
                    $img_stanga = '';
                    $img_dreapta = '';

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
                        'tip_stanga' => $tip_stanga, 'tip_dreapta' => $tip_dreapta,
                        'text_stanga' => $text_stanga, 'text_dreapta' => $text_dreapta,
                        'img_stanga' => $img_stanga, 'img_dreapta' => $img_dreapta
                    ]);

                    DB::execute("INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES (?, ?, ?, ?)",
                        [$lesson_id, $continut, $ordine, 4]);
                    $col_idx++;
                }
                $ordine++;
            }

            // redirect dupa salvare
            if($lectie_editata || $status === 'draft') {
                header("Location: drafts.php");
            } else {
                header("Location: lectie.php?id=" . $lesson_id);
            }
            exit();
        }
    }
?>