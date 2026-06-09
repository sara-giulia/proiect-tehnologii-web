<?php

class LectieModel {

    // Lectia + numele/slug-ul categoriei (JOIN). Filtru status='publicata' => draft-urile nu ies pe ruta publica.
    public function getLectie(int $id) {
        return DB::getRow("SELECT l.*, c.nume AS categorie, c.id AS id_categorie, c.slug AS slug_categorie
            FROM lectii l
            JOIN categorii c ON l.id_categorie = c.id
            WHERE l.id = ? AND l.status = 'publicata'", [$id]);
    }

    // Aceeasi lectie, dar cautata dupa slug (folosit pe API pentru URL-uri friendly)
    public function getLectieBySlug(string $slug) {
        return DB::getRow("SELECT l.*, c.nume AS categorie, c.id AS id_categorie, c.slug AS slug_categorie
            FROM lectii l
            JOIN categorii c ON l.id_categorie = c.id
            WHERE l.slug = ? AND l.status = 'publicata'", [$slug]);
    }

    // Campurile (paragrafe, imagini, sfaturi, quiz) in ordinea de afisare. Tiebreaker pe id pt ordine stabila.
    public function getCampuri(int $id_lectie) {
        return DB::getData("SELECT * FROM campuri_lectie
            WHERE id_lectie = ? ORDER BY ordine ASC, id ASC", [$id_lectie]);
    }

    // O lectie are 0 sau 1 test asociat -> getRow e suficient
    public function getTest(int $id_lectie) {
        return DB::getRow("SELECT id, timp_limita, punctaj_maxim, punctaj_minim
            FROM teste WHERE id_lectie = ?", [$id_lectie]);
    }

    // Scorul final salvat in `progres`. null = "nu are progres inca", 0 = "a luat 0" (distinct semantic).
    public function getFinalScore(int $id_lectie, int $user_id): ?int {
        $row = DB::getRow("SELECT scor FROM progres
                           WHERE id_lectie = ?
                           AND id_utilizator = ?", [$id_lectie, $user_id]);
        return $row ? (int)$row['scor'] : null;
    }

    // Ultimul attempt al userului pe testul asta (ORDER BY id DESC = ultimul creat, fiindca id e auto_increment)
    public function getTestAttempt(int $id_test, int $user_id) {
        return DB::getRow("SELECT id, score, passed, attempt_status
            FROM test_attempt
            WHERE id_test = ? AND id_utilizator = ?
            ORDER BY id DESC LIMIT 1", [$id_test, $user_id]);
    }

    // Helper folosit de CreateTest* pentru a construi URL-ul de redirect dupa salvare
    public function getLessonSlug(int $id): string {
        $row = DB::getRow("SELECT slug FROM lectii WHERE id = ?", [$id]);
        return $row ? $row['slug'] : '';
    }

    // null cand lectia nu exista (vs string de status). Apelantul TREBUIE sa trateze null = "lectie stearsa/inexistenta".
    public function getLessonStatus(int $id): ?string {
        $row = DB::getRow("SELECT status FROM lectii WHERE id = ?", [$id]);
        return $row ? $row['status'] : null;
    }

}
