<?php

class ClasamentModel {

    // ia toti utilizatorii normali ordonati dupa puncte, atata timp cat nu sunt banati
    public function getRezultat($limit = null) {
        $sql = "SELECT u.username, u.poza_profil, un.puncte,
            (SELECT COUNT(*) FROM progres p
             WHERE p.id_utilizator = u.id AND p.finalizat = 1) AS lectii_completate
            FROM utilizatori u
            JOIN utilizatori_normali un ON u.id = un.id_utilizator
            WHERE u.status_cont = 'Activ'
            ORDER BY un.puncte DESC";
        if ($limit !== null) $sql .= ' LIMIT ' . (int)$limit;
        return DB::getData($sql);
    }

    // ia datele pentru export
    public function getDateExport() {
        return DB::getData("SELECT u.username, un.puncte,
            (SELECT COUNT(*) FROM progres p 
            WHERE p.id_utilizator = u.id AND p.finalizat = 1) AS lectii_completate
            FROM utilizatori u
            JOIN utilizatori_normali un ON u.id = un.id_utilizator 
            WHERE u.status_cont = 'Activ'
            ORDER BY un.puncte DESC");
    }
}

