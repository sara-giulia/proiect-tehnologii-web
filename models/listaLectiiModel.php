<?php

class ListaLectiiModel {

    // ia datele categoriei dupa id
    public function getCategorie($id_categorie) {
        return DB::getRow("SELECT c.nume AS categorie, c.descriere, c.imagine_banner 
            FROM categorii c WHERE c.id = ?", [$id_categorie]);
    }

    // ia lectiile publicate din categorie cu poza card
    public function getLectii($id_categorie) {
        return DB::getData("SELECT l.*,
            COALESCE(
                NULLIF(l.imagine_banner, ''),
                (SELECT cl.imagine FROM campuri_lectie cl 
                 WHERE cl.id_lectie = l.id 
                 AND cl.imagine IS NOT NULL AND cl.imagine != '' 
                 ORDER BY cl.ordine ASC LIMIT 1)
            ) AS poza_card
            FROM lectii l 
            WHERE l.id_categorie = ? AND l.status = 'publicata' 
            ORDER BY l.data_publicare DESC", [$id_categorie]);
    }
}

