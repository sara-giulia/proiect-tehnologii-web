<?php

class ToateLectiiModel {

    public function getCategoriiCuNumar() {
        return DB::getData("SELECT c.id, c.nume, c.slug, COUNT(l.id) AS nr_lectii
            FROM categorii c
            LEFT JOIN lectii l ON l.id_categorie = c.id AND l.status = 'publicata'
            GROUP BY c.id
            ORDER BY c.nume");
    }

    public function getTotalLectii() {
        $row = DB::getRow("SELECT COUNT(*) AS total FROM lectii WHERE status = 'publicata'");
        return (int)($row['total'] ?? 0);
    }

    public function getLectiiCompletate($user_id) {
        $row = DB::getRow("SELECT COUNT(*) AS total FROM progres
            WHERE id_utilizator = ? AND finalizat = 1", [$user_id]);
        return (int)($row['total'] ?? 0);
    }
}
