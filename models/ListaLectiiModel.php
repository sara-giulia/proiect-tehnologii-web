<?php

class ListaLectiiModel {

    // mapeaza slug -> id; folosit de router (URL /categorie/<slug>) si de endpoint-ul JSON
    public static function getIdBySlug($slug) {
        $row = DB::getRow("SELECT id FROM categorii WHERE slug = ?", [$slug]);
        return $row ? (int)$row['id'] : null;
    }

    // ia datele categoriei dupa id
    public function getCategorie($id_categorie) {
        return DB::getRow("SELECT c.nume AS categorie, c.descriere, c.imagine_banner 
            FROM categorii c WHERE c.id = ?", [$id_categorie]);
    }

    // ia lectiile publicate din categorie + calculeaza poza_card (imaginea de pe cardul lectiei)
    public function getLectii($id_categorie) {
        return DB::getData("SELECT l.*,                                                                 -- toate coloanele lectiei
            COALESCE(                                                                                    -- prima valoare non-null = poza_card
                NULLIF(l.imagine_banner, ''),                                                            -- preferinta 1: banner setat pe lectie (string gol tratat ca null)
                (SELECT COALESCE(                                                                        -- preferinta 2: prima imagine gasita intr-un camp
                            NULLIF(cl.imagine, ''),                                                      -- imagine stocata direct pe camp
                            NULLIF(JSON_UNQUOTE(JSON_EXTRACT(cl.continut, '$.img_stanga')), ''),         -- sau imaginea stanga din JSON (tip 4)
                            NULLIF(JSON_UNQUOTE(JSON_EXTRACT(cl.continut, '$.img_dreapta')), '')         -- sau imaginea dreapta din JSON (tip 4)
                        ) AS poza                                                                        -- alias reutilizat in HAVING
                 FROM campuri_lectie cl
                 WHERE cl.id_lectie = l.id AND cl.tip IN (2, 4)                                          -- doar campuri care POT contine imagini
                 HAVING poza IS NOT NULL                                                                 -- sare peste campurile unde toate cele 3 surse sunt null/goale
                 ORDER BY cl.ordine ASC LIMIT 1)                                                         -- primul camp valid in ordinea de afisare
            ) AS poza_card
            FROM lectii l
            WHERE l.id_categorie = ? AND l.status = 'publicata'                                          -- doar lectiile publicate din categoria curenta
            ORDER BY l.data_publicare DESC", [$id_categorie]); // cele mai noi primele
    }
}

