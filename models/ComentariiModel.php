<?php

class ComentariiModel {

    // Listele de comentarii ale unei lectii, cu username-ul autorului. Cel mai nou primul.
    // Tiebreaker pe id DESC pentru ordine stabila daca data_publicare e identica (inserturi rapide).
    public function getComentarii(int $id_lectie) {
        return DB::getData("SELECT c.id, c.continut, c.data_publicare,
                                   c.id_utilizator, u.username
                            FROM comentarii c
                            JOIN utilizatori u ON u.id = c.id_utilizator
                            WHERE c.id_lectie = ?
                            ORDER BY c.data_publicare DESC, c.id DESC", [$id_lectie]);
    }

    // data_publicare se completeaza automat de BD (DEFAULT CURRENT_TIMESTAMP)
    public function addComentariu(int $id_lectie, int $id_utilizator, string $continut): int {
        DB::execute("INSERT INTO comentarii (id_lectie, id_utilizator, continut)
                     VALUES (?, ?, ?)", [$id_lectie, $id_utilizator, $continut]);
        return (int)DB::lastInsertId();
    }

    // Readback dupa INSERT: API-ul are nevoie de username + data_publicare ca sa raspunda complet la POST
    public function getComentariu(int $id) {
        return DB::getRow("SELECT c.id, c.continut, c.data_publicare,
                                  c.id_utilizator, u.username
                           FROM comentarii c
                           JOIN utilizatori u ON u.id = c.id_utilizator
                           WHERE c.id = ?", [$id]);
    }

    // Ownership/admin check se face in ApiController (requireAdmin); modelul doar executa
    public function deleteComentariu(int $id): void {
        DB::execute("DELETE FROM comentarii WHERE id = ?", [$id]);
    }
}
