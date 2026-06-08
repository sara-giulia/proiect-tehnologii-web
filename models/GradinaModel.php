<?php

// Model pentru pagina /gradina si endpoint-ul /api/gradina
// O "planta" = o lectie publicata care are cel putin un test cu camp 'premiu' setat (path catre imaginea premiului)
// Fiecare planta apare in gradina user-ului ca placeholder; cand user-ul promoveaza testul, devine "castigata"
class GradinaModel {

    // Returneaza toate plantele cu marcaj castigat/blocate pentru un user specific
    // Format randuri returnate: { id, titlu, slug, premiu, categorie, castigat }
    //   - castigat = id-ul progresului daca user-ul a finalizat lectia, altfel null (folosit ca boolean in JS)
    
    public function getPlante($user_id) {
        return DB::getData("
            SELECT l.id, l.titlu, l.slug, MIN(t.premiu) AS premiu, c.nume AS categorie,
            (SELECT p.id FROM progres p
            WHERE p.id_utilizator = ? AND p.id_lectie = l.id AND p.finalizat = 1
            LIMIT 1) AS castigat
            FROM lectii l
            JOIN teste t ON t.id_lectie = l.id
            JOIN categorii c ON l.id_categorie = c.id
            WHERE l.status = 'publicata' AND t.premiu IS NOT NULL AND t.premiu != ''
            GROUP BY l.id, l.titlu, l.slug, c.nume
            ORDER BY c.nume, l.id
        ", [$user_id]);
    }
}
