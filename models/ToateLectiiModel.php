<?php

// Model pentru pagina /lectii — date despre catalogul de lectii si progresul user-ului curent
class ToateLectiiModel {

    // Returneaza toate categoriile, fiecare cu numarul de lectii PUBLICATE asociate
    // Folosit pentru a randa butoanele de filtru din sidebar ("Categorie (N)")
    public function getCategoriiCuNumar() {
        // LEFT JOIN (nu INNER) ca sa apara si categoriile fara nicio lectie publicata — nr_lectii va fi 0
        // Conditia 'l.status = publicata' e pe ON, nu pe WHERE; daca era pe WHERE, LEFT JOIN-ul devenea efectiv INNER
        return DB::getData("SELECT c.id, c.nume, c.slug, COUNT(l.id) AS nr_lectii
            FROM categorii c
            LEFT JOIN lectii l ON l.id_categorie = c.id AND l.status = 'publicata'
            GROUP BY c.id
            ORDER BY c.nume"); // sortare alfabetica (categoriile sunt in romana, ordonarea default e suficienta)
    }

    // Numarul total de lectii publicate din BD (folosit in subtitlul paginii: "X lectii disponibile")
    public function getTotalLectii() {
        // status='publicata' filtreaza draftele si lectiile arhivate — vedem doar ce e live
        $row = DB::getRow("SELECT COUNT(*) AS total FROM lectii WHERE status = 'publicata'");
        return (int)($row['total'] ?? 0); // cast defensiv: COUNT poate fi string in functie de driver
    }

    // Cate lectii a finalizat user-ul logat (folosit pentru "Y/X completate" din subtitlu)
    // Atentie: nu filtram pe l.status='publicata' aici — daca o lectie a fost depublicata dupa ce user-ul a terminat-o, tot conteaza in progres
    public function getLectiiCompletate($user_id) {
        // ? = placeholder pentru prepared statement (protectie SQL injection)
        // finalizat=1 distinge lectiile cu test promovat de cele doar incepute
        $row = DB::getRow("SELECT COUNT(*) AS total FROM progres
            WHERE id_utilizator = ? AND finalizat = 1", [$user_id]);
        return (int)($row['total'] ?? 0);
    }
}
