<?php

class DraftsModel {

    // verifica daca utilizatorul e admin
    public function getAdmin($user_id) {
        return DB::getRow("SELECT u.* FROM utilizatori u 
            JOIN admin a ON u.id = a.id_utilizator WHERE u.id = ?", 
            [$user_id]);
    }

    // ia toate drafturile autorului curent
    public function getDrafts($user_id) {
        return DB::getData("SELECT l.*, c.nume AS categorie FROM lectii l 
            JOIN categorii c ON l.id_categorie = c.id
            WHERE l.id_autor = ? AND l.status = 'draft'
            ORDER BY l.data_publicare DESC", 
            [$user_id]);
    }
}

