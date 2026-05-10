<?php

class ClasamentModel {

    // ia toti utilizatorii normali ordonati dupa puncte
    public function getRezultat() {
        return DB::getData("SELECT u.username, u.poza_profil, un.puncte,
            (SELECT COUNT(*) FROM progres p 
             WHERE p.id_utilizator = u.id AND p.finalizat = 1) AS lectii_completate
            FROM utilizatori u
            JOIN utilizatori_normali un ON u.id = un.id_utilizator 
            ORDER BY un.puncte DESC");
    }

    // ia datele pentru export
    public function getDateExport() {
        return DB::getData("SELECT u.username, un.puncte,
            (SELECT COUNT(*) FROM progres p 
            WHERE p.id_utilizator = u.id AND p.finalizat = 1) AS lectii_completate
            FROM utilizatori u
            JOIN utilizatori_normali un ON u.id = un.id_utilizator 
            ORDER BY un.puncte DESC");
    }
}

