<?php

class GradinaModel {

    // ia toate plantele disponibile cu status castigat/blocate
    public function getPlante($user_id) {
    return DB::getData("
            SELECT l.id, l.titlu, l.slug, t.premiu, c.nume AS categorie,
            (SELECT p.id FROM progres p 
            WHERE p.id_utilizator = ? AND p.id_lectie = l.id AND p.finalizat = 1
            LIMIT 1) AS castigat
            FROM lectii l
            JOIN teste t ON t.id_lectie = l.id
            JOIN categorii c ON l.id_categorie = c.id
            WHERE l.status = 'publicata' AND t.premiu IS NOT NULL AND t.premiu != ''
            ORDER BY c.nume, l.id
        ", [$user_id]);
    }
}

