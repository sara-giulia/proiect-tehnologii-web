<?php

class ApiModel {

    // ── Categorii ────────────────────────────────────────────────────────────

    public function getCategorii() {
        return DB::getData("
            SELECT c.id, c.nume, c.descriere, c.slug,
                   COUNT(l.id) AS numar_lectii
            FROM categorii c
            LEFT JOIN lectii l ON l.id_categorie = c.id AND l.status = 'publicata'
            GROUP BY c.id
            ORDER BY c.nume
        ");
    }

    public function getCategorie($slug) {
        return DB::getRow("
            SELECT c.id, c.nume, c.descriere, c.slug,
                   COUNT(l.id) AS numar_lectii
            FROM categorii c
            LEFT JOIN lectii l ON l.id_categorie = c.id AND l.status = 'publicata'
            WHERE c.slug = ?
            GROUP BY c.id
        ", [$slug]);
    }

    public function getLectiiCategorie($slug) {
        return DB::getData("
            SELECT l.id, l.titlu, l.descriere, l.dificultate, l.slug,
                   l.data_publicare, l.moment_propice
            FROM lectii l
            JOIN categorii c ON c.id = l.id_categorie
            WHERE l.status = 'publicata' AND c.slug = ?
            ORDER BY l.data_publicare DESC
        ", [$slug]);
    }

    // ── Lectii ───────────────────────────────────────────────────────────────

    public function getLectii($filtru = []) {
        $where = ["l.status = 'publicata'"];
        $params = [];

        if (!empty($filtru['categorie'])) {
            $where[] = 'c.slug = ?';
            $params[] = $filtru['categorie'];
        }
        if (!empty($filtru['dificultate'])) {
            $where[] = 'l.dificultate = ?';
            $params[] = $filtru['dificultate'];
        }

        $sql = "
            SELECT l.id, l.titlu, l.descriere, l.dificultate, l.slug,
                   l.data_publicare, l.moment_propice,
                   c.nume AS categorie, c.slug AS slug_categorie
            FROM lectii l
            JOIN categorii c ON c.id = l.id_categorie
            WHERE " . implode(' AND ', $where) . "
            ORDER BY l.data_publicare DESC
        ";

        return DB::getData($sql, $params);
    }

    public function getLectie($slug) {
        $lectie = DB::getRow("
            SELECT l.id, l.titlu, l.descriere, l.dificultate, l.slug,
                   l.data_publicare, l.moment_propice,
                   c.nume AS categorie, c.slug AS slug_categorie
            FROM lectii l
            JOIN categorii c ON c.id = l.id_categorie
            WHERE l.slug = ? AND l.status = 'publicata'
        ", [$slug]);

        if (!$lectie) return null;

        $campuri = DB::getData("
            SELECT tip, continut, imagine, sfat_practic, ordine
            FROM campuri_lectie
            WHERE id_lectie = ?
            ORDER BY ordine ASC
        ", [$lectie['id']]);

        $lectie['continut'] = array_map(function ($c) {
            if ($c['tip'] == 4 && $c['continut']) {
                $c['continut'] = json_decode($c['continut'], true);
            }
            return $c;
        }, $campuri);

        return $lectie;
    }

    // ── Teste ────────────────────────────────────────────────────────────────

    public function getTest($id) {
        $test = DB::getRow("
            SELECT t.id, t.timp_limita, t.punctaj_minim, t.punctaj_maxim,
                   l.titlu AS lectie, l.slug AS slug_lectie
            FROM teste t
            JOIN lectii l ON l.id = t.id_lectie
            WHERE t.id = ?
        ", [$id]);

        if (!$test) return null;

        $intrebari = DB::getData("
            SELECT i.id, i.textul_intrebarii, i.imagine_asociata, i.alegeri_multiple, i.punctaj
            FROM intrebare i
            WHERE i.id_test = ?
            ORDER BY i.id
        ", [$id]);

        foreach ($intrebari as &$intrebare) {
            $intrebare['optiuni'] = DB::getData("
                SELECT id, textul_optiunii
                FROM optiuni_intrebare
                WHERE id_intrebare = ?
                ORDER BY id
            ", [$intrebare['id']]);
        }

        $test['intrebari'] = $intrebari;
        return $test;
    }

    public function submitTest($test_id, $user_id, $raspunsuri) {
        $test = DB::getRow("SELECT * FROM teste WHERE id = ?", [$test_id]);

        $intrebari = DB::getData("
            SELECT i.id, i.punctaj, i.alegeri_multiple,
                   o.id AS id_optiune, o.este_corecta
            FROM intrebare i
            JOIN optiuni_intrebare o ON o.id_intrebare = i.id
            WHERE i.id_test = ?
            ORDER BY i.id, o.id
        ", [$test_id]);

        // grupeaza optiunile pe intrebare
        $grouped = [];
        foreach ($intrebari as $row) {
            $qid = $row['id'];
            if (!isset($grouped[$qid])) {
                $grouped[$qid] = [
                    'punctaj'         => (int) $row['punctaj'],
                    'alegeri_multiple' => (bool) $row['alegeri_multiple'],
                    'optiuni'         => []
                ];
            }
            $grouped[$qid]['optiuni'][$row['id_optiune']] = (bool) $row['este_corecta'];
        }

        // calculeaza scorul
        $scor = 0;
        foreach ($raspunsuri as $raspuns) {
            $qid = $raspuns['id_intrebare'] ?? null;
            if (!$qid || !isset($grouped[$qid])) continue;

            $q = $grouped[$qid];

            if ($q['alegeri_multiple']) {
                $ales = array_map('intval', (array)($raspuns['optiuni'] ?? []));
                $corecte = array_keys(array_filter($q['optiuni']));
                sort($ales);
                sort($corecte);
                if ($ales === $corecte) $scor += $q['punctaj'];
            } else {
                $ales = (int)($raspuns['id_optiune'] ?? 0);
                if ($ales && isset($q['optiuni'][$ales]) && $q['optiuni'][$ales]) {
                    $scor += $q['punctaj'];
                }
            }
        }

        $trecut = $scor >= (int)$test['punctaj_minim'];
        $id_lectie = (int)$test['id_lectie'];
        $scor_salvat = $trecut ? $scor : 0;

        // salveaza / actualizeaza progresul
        $progres = DB::getRow(
            "SELECT id, finalizat FROM progres WHERE id_utilizator = ? AND id_lectie = ?",
            [$user_id, $id_lectie]
        );

        if ($progres) {
            if (!$progres['finalizat']) {
                DB::execute(
                    "UPDATE progres SET scor = ?, finalizat = ?, data_ultima_actualizare = NOW()
                     WHERE id_utilizator = ? AND id_lectie = ?",
                    [$scor_salvat, $trecut ? 1 : 0, $user_id, $id_lectie]
                );
                if ($trecut) {
                    DB::execute(
                        "UPDATE utilizatori_normali SET puncte = puncte + ? WHERE id_utilizator = ?",
                        [$scor, $user_id]
                    );
                }
            }
        } else {
            DB::execute(
                "INSERT INTO progres (id_utilizator, id_lectie, scor, finalizat)
                 VALUES (?, ?, ?, ?)",
                [$user_id, $id_lectie, $scor_salvat, $trecut ? 1 : 0]
            );
            if ($trecut) {
                DB::execute(
                    "UPDATE utilizatori_normali SET puncte = puncte + ? WHERE id_utilizator = ?",
                    [$scor, $user_id]
                );
            }
        }

        return [
            'scor'               => $scor,
            'scor_maxim'         => (int)$test['punctaj_maxim'],
            'scor_minim_trecere' => (int)$test['punctaj_minim'],
            'trecut'             => $trecut
        ];
    }

    // ── Clasament ────────────────────────────────────────────────────────────

    public function getClasament($limit = 10) {
        return DB::getData("
            SELECT u.username, u.poza_profil,
                   COALESCE(un.puncte, 0) AS puncte,
                   COUNT(CASE WHEN p.finalizat = 1 THEN 1 END) AS lectii_completate
            FROM utilizatori u
            JOIN utilizatori_normali un ON un.id_utilizator = u.id
            LEFT JOIN progres p ON p.id_utilizator = u.id
            WHERE u.rang = 0
            GROUP BY u.id
            ORDER BY un.puncte DESC, lectii_completate DESC
            LIMIT ?
        ", [$limit]);
    }

    // ── Profil ───────────────────────────────────────────────────────────────

    public function getProfil($user_id) {
        $profilModel = new ProfilModel();
        $isAdmin = $profilModel->getAdmin($user_id);

        if ($isAdmin) {
            return [
                'id'       => $user_id,
                'username' => $isAdmin['username'],
                'email'    => $isAdmin['email'],
                'rol'      => 'admin',
                'rang'     => (int)$isAdmin['rank']
            ];
        }

        $user = $profilModel->getNormalUser($user_id);
        return [
            'id'                 => $user_id,
            'username'           => $user['username'],
            'email'              => $user['email'],
            'poza_profil'        => $user['poza_profil'],
            'rol'                => 'utilizator',
            'puncte'             => (int)$user['puncte'],
            'lectii_completate'  => (int)$profilModel->getLectiiCompletate($user_id),
            'plante_castigate'   => (int)$profilModel->getPlanteCastigate($user_id),
            'pozitie_clasament'  => (int)$profilModel->getPozitie($user_id),
            'activitate_recenta' => $profilModel->getActivitate($user_id),
            'progres_categorii'  => $profilModel->getProgresCategori($user_id)
        ];
    }

    // ── Gradina ──────────────────────────────────────────────────────────────

    public function getGradina($user_id) {
        $gradinaModel = new GradinaModel();
        $plante = $gradinaModel->getPlante($user_id);

        $castigate = 0;
        foreach ($plante as $p) {
            if ($p['castigat']) $castigate++;
        }

        return [
            'plante'    => $plante,
            'castigate' => $castigate,
            'total'     => count($plante)
        ];
    }
}
