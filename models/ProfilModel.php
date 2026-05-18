<?php

class ProfilModel {

    // ia datele utilizatorului normal cu puncte
    public function getNormalUser($user_id) {
        return DB::getRow("SELECT u.*, un.puncte FROM utilizatori u
            JOIN utilizatori_normali un ON u.id = un.id_utilizator WHERE u.id = ?", 
            [$user_id]);
    }

    // verifica daca e admin si ia rank ul
    public function getAdmin($user_id) {
        return DB::getRow("SELECT u.*, a.rank FROM utilizatori u
            JOIN admin a ON u.id = a.id_utilizator WHERE u.id = ?", 
            [$user_id]);
    }

    // numara lectiile completate
    public function getLectiiCompletate($user_id) {
        return DB::getRow("SELECT COUNT(*) AS total FROM progres 
            WHERE id_utilizator = ? AND finalizat = 1", 
            [$user_id])['total'];
    }

    // numara plantele castigate
    public function getPlanteCastigate($user_id) {
        return DB::getRow("SELECT COUNT(*) AS total FROM progres p
            JOIN lectii l ON p.id_lectie = l.id
            JOIN teste t ON t.id_lectie = l.id
            WHERE p.id_utilizator = ? AND p.finalizat = 1
            AND t.premiu IS NOT NULL AND t.premiu != ''", 
            [$user_id])['total'];
    }

    // ia pozitia in clasament
    public function getPozitie($user_id) {
        return DB::getRow("SELECT COUNT(*) + 1 AS pozitie FROM utilizatori_normali 
            WHERE puncte > (SELECT puncte FROM utilizatori_normali WHERE id_utilizator = ?)", 
            [$user_id])['pozitie'];
    }

    // ia ultimele 3 lectii completate
    public function getActivitate($user_id) {
        return DB::getData("SELECT l.titlu, l.id, l.slug, p.data_ultima_actualizare
            FROM progres p JOIN lectii l ON p.id_lectie = l.id
            WHERE p.id_utilizator = ? AND p.finalizat = 1
            ORDER BY p.data_ultima_actualizare DESC
            LIMIT 3", [$user_id]);
    }

    // ia progresul pe categorii
    public function getProgresCategori($user_id) {
        return DB::getData("SELECT c.nume, c.id,
            COUNT(l.id) AS total_lectii,
            COUNT(p.id) AS lectii_completate
            FROM categorii c
            LEFT JOIN lectii l ON l.id_categorie = c.id AND l.status = 'publicata'
            LEFT JOIN progres p ON p.id_lectie = l.id AND p.id_utilizator = ? AND p.finalizat = 1
            GROUP BY c.id, c.nume ORDER BY c.nume", [$user_id]);
    }

    // verifica daca username e deja folosit de altcineva
    public function checkUsername($username, $user_id) {
        return DB::getRow("SELECT id FROM utilizatori WHERE username = ? AND id != ?", 
            [$username, $user_id]);
    }

    // actualizeaza username si email
    public function updateUser($username, $email, $user_id) {
        DB::execute("UPDATE utilizatori SET username = ?, email = ? WHERE id = ?",
            [$username, $email, $user_id]);
    }

    // actualizeaza parola
    public function updateParola($parola_criptata, $user_id) {
        DB::execute("UPDATE utilizatori SET parola = ? WHERE id = ?",
            [$parola_criptata, $user_id]);
    }

    // actualizeaza poza profil
    public function updatePoza($cale, $user_id) {
        DB::execute("UPDATE utilizatori SET poza_profil = ? WHERE id = ?",
            [$cale, $user_id]);
    }
}

