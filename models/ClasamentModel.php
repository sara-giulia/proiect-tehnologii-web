<?php

class ClasamentModel {

    // pozitia + datele unui utilizator in clasament (folosit cand user-ul curent NU e in top N)
    // pozitia = numarul de utilizatori cu mai multe puncte + 1 (ties impart aceeasi pozitie)
    public function getPozitieUtilizator($userId) {
        return DB::getRow("SELECT
            u.username, u.poza_profil, un.puncte,
            (SELECT COUNT(*) FROM progres p
             WHERE p.id_utilizator = u.id AND p.finalizat = 1) AS lectii_completate,
            (SELECT COUNT(*) + 1
             FROM utilizatori_normali un2
             JOIN utilizatori u2 ON u2.id = un2.id_utilizator
             WHERE u2.status_cont = 'Activ'
               AND (un2.puncte > un.puncte OR (un2.puncte = un.puncte AND u2.id < u.id))) AS pozitie /* tie-break pe id ca sa se acorde cu getRezultat */
            FROM utilizatori u
            JOIN utilizatori_normali un ON u.id = un.id_utilizator
            WHERE u.id = ? AND u.status_cont = 'Activ'", [$userId]);
    }

    // ia toti utilizatorii normali ordonati dupa puncte, atata timp cat nu sunt banati
    public function getRezultat($limit = null) {
        $sql = "SELECT u.username, u.poza_profil, un.puncte,
            (SELECT COUNT(*) FROM progres p
             WHERE p.id_utilizator = u.id AND p.finalizat = 1) AS lectii_completate
            FROM utilizatori u
            JOIN utilizatori_normali un ON u.id = un.id_utilizator
            WHERE u.status_cont = 'Activ'
            ORDER BY un.puncte DESC, u.id ASC"; /* tie-break pe id ca pozitia calculata in getPozitieUtilizator sa coincida */
        if ($limit !== null) $sql .= ' LIMIT ' . (int)$limit;
        return DB::getData($sql);
    }

}

