<?php

class GradinaModel {

    // ia toate plantele disponibile cu status castigat/blocate
    public function getPlante($user_id) {
        return DB::getData("
            SELECT l.id, l.titlu, t.premiu, c.nume AS categorie,
            (SELECT g.id FROM gradina g 
             WHERE g.id_utilizator = ? AND g.id_lectie = l.id 
             LIMIT 1) AS castigat
            FROM lectii l
            JOIN teste t ON t.id_lectie = l.id
            JOIN categorii c ON l.id_categorie = c.id
            WHERE l.status = 'publicata' AND t.premiu IS NOT NULL AND t.premiu != ''
            ORDER BY c.nume, l.id
        ", [$user_id]);
    }
}

