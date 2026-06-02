<?php

class CreateLessonModel {

    // ia categoriile pentru select
    public function getCategorii() {
        return DB::getData("SELECT id, nume FROM categorii");
    }

    // ia lectia pentru editare (doar daca apartine autorului)
    public function getLectieEditata($id, $user_id) {
        return DB::getRow("SELECT * FROM lectii WHERE id = ? AND id_autor = ?", 
            [$id, $user_id]);
    }

    // ia campurile lectiei pentru editare
    public function getCampuriEditare($id_lectie) {
        return DB::getData("SELECT * FROM campuri_lectie WHERE id_lectie = ? ORDER BY ordine ASC", 
            [$id_lectie]);
    }

    // valideaza datele lectiei
    public function verifyLessonData($data) {
        $titlu = $data['titlu'];
        $status = $data['status'];
        $tipuri = $data['tipuri'];

        if(empty($titlu)) {
            return ['success' => false, 'message' => 'Titlul nu poate fi gol!'];
        }

        if($status === 'publicata') {
            if(!in_array('1', $tipuri)) {
                return ['success' => false, 'message' => 'Lecția trebuie să aibă cel puțin un paragraf!'];
            }
            if(!in_array('2', $tipuri) && !in_array('4', $tipuri)) {
                return ['success' => false, 'message' => 'Lecția trebuie să aibă cel puțin o imagine!'];
            }
            if(!in_array('3', $tipuri)) {
                return ['success' => false, 'message' => 'Lecția trebuie să aibă cel puțin un sfat practic!'];
            }
        }

        return ['success' => true, 'message' => ''];
    }

    // salveaza sau actualizeaza lectia
    public function saveLectie($data, $user_id, $lectie_editata) {
        try {
            DB::beginTransaction();
            
            $banner = $this->uploadBanner($lectie_editata);

            // genereaza slug din titlu
            $slug = mb_strtolower($data['titlu']);
            $diacritice = [
                'ă'=>'a', 'â'=>'a', 'î'=>'i', 'ș'=>'s', 'ț'=>'t',
                'Ă'=>'a', 'Â'=>'a', 'Î'=>'i', 'Ș'=>'s', 'Ț'=>'t',
                'ş'=>'s', 'ţ'=>'t', 'Ş'=>'s', 'Ţ'=>'t'
            ];
            $slug = strtr($slug, $diacritice);
            $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
            $slug = trim($slug, '-');

            // verifica unicitatea slugului
            $exists = DB::getRow("SELECT id FROM lectii WHERE slug = ?", [$slug]);
            if($exists && (!$lectie_editata || $exists['id'] != $lectie_editata['id'])) {
                $slug = $slug . '-' . time();
            }

            if($lectie_editata) {
                DB::execute("UPDATE lectii SET titlu=?, descriere=?, dificultate=?, id_categorie=?, moment_propice=?, status=?, imagine_banner=?, slug=? WHERE id=?",
                    [$data['titlu'], $data['descriere'], $data['dificultate'], $data['categorie'],
                    $data['moment_propice'], $data['status'], $banner, $slug, $lectie_editata['id']]);
                $lesson_id = $lectie_editata['id'];
                DB::execute("DELETE FROM campuri_lectie WHERE id_lectie = ?", [$lesson_id]);
            } else {
                DB::execute("INSERT INTO lectii (titlu, descriere, dificultate, id_categorie, id_autor, moment_propice, status, imagine_banner, slug) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
                    [$data['titlu'], $data['descriere'], $data['dificultate'], $data['categorie'],
                    $user_id, $data['moment_propice'], $data['status'], $banner, $slug]);
                $lesson_id = DB::lastInsertId();
            }

            $this->saveCampuri($data['tipuri'], $lesson_id, $data);

            DB::commit();
            return ['id' => $lesson_id, 'slug' => $slug];
            
        } catch(Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    // upload banner lectie
    private function uploadBanner($lectie_editata) {
        if(isset($_FILES['imagine_banner']) && $_FILES['imagine_banner']['error'] === 0 && $_FILES['imagine_banner']['size'] > 0) {
            $ext = strtolower(pathinfo($_FILES['imagine_banner']['name'], PATHINFO_EXTENSION));
            if(in_array($ext, ['jpg','jpeg','png','webp'])) {
                $dir = DIRECTORY_SITE . SLASH . 'images' . SLASH . 'lectii';
                if(!is_dir($dir)) mkdir($dir, 0777, true);
                $nume = uniqid() . '.' . $ext;
                $banner = 'images/lectii/' . $nume;
                move_uploaded_file($_FILES['imagine_banner']['tmp_name'], $dir . SLASH . $nume);
                return $banner;
            }
        }
        // pastreaza banner ul vechi daca nu s-a uploadat unul nou
        return $_POST['banner_existent'] ?? ($lectie_editata['imagine_banner'] ?? '');
    }

    // salveaza campurile lectiei in bd
    private function saveCampuri($tipuri, $lesson_id, $data) {
        $imagini = $_FILES['imageField'] ?? null;
        $ordine = 1;
        $p_idx = 0; $s_idx = 0; $img_idx = 0; $col_idx = 0;

        foreach($tipuri as $type) {
            if($type == 1) {
                // paragraf de text
                DB::execute("INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES (?, ?, ?, ?)",
                    [$lesson_id, $data['paragrafe'][$p_idx] ?? '', $ordine, 1]);
                $p_idx++;

            } elseif($type == 2) {
                // imagine - upload sau pastreaza imaginea veche
                $cale = '';
                if($imagini && isset($imagini['tmp_name'][$img_idx]) && $imagini['error'][$img_idx] === 0 && $imagini['size'][$img_idx] > 0) {
                    $ext = strtolower(pathinfo($imagini['name'][$img_idx], PATHINFO_EXTENSION));
                    if(in_array($ext, ['jpg','jpeg','png','webp'])) {
                        $dir = DIRECTORY_SITE . SLASH . 'images' . SLASH . 'lectii';
                        if(!is_dir($dir)) mkdir($dir, 0777, true);
                        $numeFisier = uniqid() . '.' . $ext;
                        $cale = 'images/lectii/' . $numeFisier;
                        move_uploaded_file($imagini['tmp_name'][$img_idx], $dir . SLASH . $numeFisier);
                    }
                }
                if(empty($cale)) {
                    $cale = $_POST['imagine_existenta_' . $img_idx] ?? '';
                }
                DB::execute("INSERT INTO campuri_lectie (id_lectie, imagine, ordine, tip) VALUES (?, ?, ?, ?)",
                    [$lesson_id, $cale, $ordine, 2]);
                $img_idx++;

            } elseif($type == 3) {
                // sfat practic
                DB::execute("INSERT INTO campuri_lectie (id_lectie, sfat_practic, ordine, tip) VALUES (?, ?, ?, ?)",
                    [$lesson_id, $data['sfaturi'][$s_idx] ?? '', $ordine, 3]);
                $s_idx++;

            } elseif($type == 4) {
                // sectiune 2 coloane - stocata ca JSON
                $tip_stanga = $_POST['col_stanga_tip'][$col_idx] ?? 'text';
                $tip_dreapta = $_POST['col_dreapta_tip'][$col_idx] ?? 'text';
                $img_stanga = $this->uploadColImg('col_stanga_imagine', $col_idx);
                $img_dreapta = $this->uploadColImg('col_dreapta_imagine', $col_idx);

                $continut = json_encode([
                    'tip_stanga' => $tip_stanga,
                    'tip_dreapta' => $tip_dreapta,
                    'text_stanga' => $_POST['col_stanga_text'][$col_idx] ?? '',
                    'text_dreapta' => $_POST['col_dreapta_text'][$col_idx] ?? '',
                    'img_stanga' => $img_stanga,
                    'img_dreapta' => $img_dreapta
                ]);

                DB::execute("INSERT INTO campuri_lectie (id_lectie, continut, ordine, tip) VALUES (?, ?, ?, ?)",
                    [$lesson_id, $continut, $ordine, 4]);
                $col_idx++;
            }
            $ordine++;
        }
    }

    // upload imagine pentru coloana sectiunii 2col
    private function uploadColImg($field, $col_idx) {
        if(isset($_FILES[$field]['tmp_name'][$col_idx])) {
            $f = $_FILES[$field];
            if($f['error'][$col_idx] === 0) {
                $ext = strtolower(pathinfo($f['name'][$col_idx], PATHINFO_EXTENSION));
                if(in_array($ext, ['jpg','jpeg','png','webp'])) {
                    $dir = DIRECTORY_SITE . SLASH . 'images' . SLASH . 'lectii';
                    if(!is_dir($dir)) mkdir($dir, 0777, true);
                    $nume = uniqid() . '.' . $ext;
                    $cale = 'images/lectii/' . $nume;
                    move_uploaded_file($f['tmp_name'][$col_idx], $dir . SLASH . $nume);
                    return $cale;
                }
            }
        }
        return $_POST[$field . '_existenta'][$col_idx] ?? '';
    }

    // ia datele din POST pentru salvare
    public function getLessonData() {
        return [
            'titlu' => $_POST['title'] ?? '',
            'descriere' => $_POST['descriere'] ?? '',
            'dificultate' => $_POST['difficulty'] ?? 'Începător',
            'categorie' => (int) ($_POST['tag'] ?? 0),
            'tipuri' => $_POST['numar_campuri'] ?? [],
            'paragrafe' => $_POST['paragrafe'] ?? [],
            'sfaturi' => $_POST['sfaturi'] ?? [],
            'moment_propice' => $_POST['moment_propice'] ?? '',
            'status' => ($_POST['actiune'] ?? '') === 'publicata' ? 'publicata' : 'draft'
        ];
    }

    // ia datele pentru campuri salvate la eroare
    public function getCampuriSalvate($tipuri) {
        $campuri_salvate = [];
        $p = 0; $s = 0; $img = 0; $col = 0;

        foreach($tipuri as $tip) {
            if($tip == 1) {
                $campuri_salvate[] = ['tip' => 1, 'valoare' => $_POST['paragrafe'][$p] ?? ''];
                $p++;
            } elseif($tip == 2) {
                $campuri_salvate[] = ['tip' => 2];
                $img++;
            } elseif($tip == 3) {
                $campuri_salvate[] = ['tip' => 3, 'valoare' => $_POST['sfaturi'][$s] ?? ''];
                $s++;
            } elseif($tip == 4) {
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
        return $campuri_salvate;
    }
}

