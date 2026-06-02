<?php

class LectieModel {

    // ia lectia cu categoria ei
    public function getLectie($id) {
        return DB::getRow("SELECT l.*, c.nume AS categorie, c.id AS id_categorie, c.slug AS slug_categorie
            FROM lectii l
            JOIN categorii c ON l.id_categorie = c.id
            WHERE l.id = ? AND l.status = 'publicata'", [$id]);
    }

    public function getLectieBySlug(string $slug) {
        return DB::getRow("SELECT l.*, c.nume AS categorie, c.id AS id_categorie, c.slug AS slug_categorie
            FROM lectii l
            JOIN categorii c ON l.id_categorie = c.id
            WHERE l.slug = ? AND l.status = 'publicata'", [$slug]);
    }

    // ia campurile lectiei in ordine
    public function getCampuri($id_lectie) {
        return DB::getData("SELECT * FROM campuri_lectie
            WHERE id_lectie = ? ORDER BY ordine ASC", [$id_lectie]);
    }

    // ia testul asociat lectiei daca exista
    public function getTest($id_lectie) {
        return DB::getRow("SELECT id, timp_limita, punctaj_maxim, punctaj_minim
            FROM teste WHERE id_lectie = ?", [$id_lectie]);
    }

    public function getFinalScore($id_lectie, $user_id) {
        $row = DB::getRow("SELECT scor FROM progres
                           WHERE id_lectie = ? 
                           AND id_utilizator = ?", [$id_lectie, $user_id]);
        return $row ? $row['scor'] : 0;
    }

    public function getTestAttempt($id_test, $user_id) {
        return DB::getRow("SELECT id, score, passed, attempt_status
            FROM test_attempt
            WHERE id_test = ? AND id_utilizator = ?
            ORDER BY id DESC LIMIT 1", [$id_test, $user_id]);
    }

    public function getLessonSlug($id) {
        $row = DB::getRow("SELECT slug FROM lectii WHERE id = ?", [$id]);
        return $row ? $row['slug'] : '';
    }

    public function getLessonStatus($id) {
        $row = DB::getRow("SELECT status FROM lectii WHERE id = ?", [$id]);
        return $row ? $row['status'] : 'publicata';
    }

}
