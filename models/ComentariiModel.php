<?php

class ComentariiModel {

    public function getComentarii($id_lectie) {
        return DB::getData("SELECT c.id, c.continut, c.data_publicare,
                                   c.id_utilizator, u.username
                            FROM comentarii c
                            JOIN utilizatori u ON u.id = c.id_utilizator
                            WHERE c.id_lectie = ?
                            ORDER BY c.data_publicare DESC", [$id_lectie]);
    }

    public function addComentariu($id_lectie, $id_utilizator, $continut) {
        DB::execute("INSERT INTO comentarii (id_lectie, id_utilizator, continut)
                     VALUES (?, ?, ?)", [$id_lectie, $id_utilizator, $continut]);
        return DB::lastInsertId();
    }

    public function getComentariu($id) {
        return DB::getRow("SELECT c.id, c.continut, c.data_publicare,
                                  c.id_utilizator, u.username
                           FROM comentarii c
                           JOIN utilizatori u ON u.id = c.id_utilizator
                           WHERE c.id = ?", [$id]);
    }

    public function deleteComentariu($id) {
        DB::execute("DELETE FROM comentarii WHERE id = ?", [$id]);
    }
}
