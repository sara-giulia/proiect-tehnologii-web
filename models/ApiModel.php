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
                'id'          => $user_id,
                'username'    => $isAdmin['username'],
                'email'       => $isAdmin['email'],
                'poza_profil' => $isAdmin['poza_profil'] ?? null,
                'rol'         => 'admin',
                'rang'        => (int)$isAdmin['rank'],
                'luna'        => (new DateTime($isAdmin['data_inregistrare']))->format('m/Y')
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
            'progres_categorii'  => $profilModel->getProgresCategori($user_id),
            'luna'               => (new DateTime($user['data_inregistrare']))->format('m/Y')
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
