<?php

class ApiModel {

    // Model READ-ONLY pentru endpoint-urile publice /api/categorii si /api/lectii.
    // Scrierile (creare lectie/test) sunt in CreateLessonModel / CreateTestModel.

    // ── Categorii ────────────────────────────────────────────────────────────

    // LEFT JOIN cu conditia pe ON (nu pe WHERE) -> apar si categoriile fara nicio lectie publicata (numar_lectii=0)
    public function getCategorii() {
        return DB::getData("
            SELECT c.id, c.nume, c.descriere, c.slug,
                   COUNT(l.id) AS numar_lectii
            FROM categorii c
            LEFT JOIN lectii l ON l.id_categorie = c.id AND l.status = 'publicata'
            GROUP BY c.id
            ORDER BY c.nume
        ");
    }

    // Acelasi query ca getCategorii, dar filtrat pe slug. GROUP BY ramane pt COUNT.
    public function getCategorie($slug) {
        return DB::getRow("
            SELECT c.id, c.nume, c.descriere, c.slug,
                   COUNT(l.id) AS numar_lectii
            FROM categorii c
            LEFT JOIN lectii l ON l.id_categorie = c.id AND l.status = 'publicata'
            WHERE c.slug = ?
            GROUP BY c.id
        ", [$slug]);
    }

    // Pentru fiecare lectie incercam sa gasim O imagine de card: intai banner-ul; daca nu, primul camp cu imagine (tip 2 standalone sau tip 4 quiz cu coloane).
    // NULLIF(x,'') trateaza string-ul gol ca null -> COALESCE poate sari peste el. JSON_EXTRACT scoate img din continutul JSON al quiz-ului.
    public function getLectiiCategorie($slug) {
        return DB::getData("
            SELECT l.id, l.titlu, l.descriere, l.dificultate, l.slug,
                   l.data_publicare, l.moment_propice,
                   COALESCE(
                       NULLIF(l.imagine_banner, ''),
                       (SELECT COALESCE(
                                   NULLIF(cl.imagine, ''),
                                   NULLIF(JSON_UNQUOTE(JSON_EXTRACT(cl.continut, '$.img_stanga')), ''),
                                   NULLIF(JSON_UNQUOTE(JSON_EXTRACT(cl.continut, '$.img_dreapta')), '')
                               )
                        FROM campuri_lectie cl
                        WHERE cl.id_lectie = l.id
                          AND cl.tip IN (2, 4)
                          AND COALESCE(
                                  NULLIF(cl.imagine, ''),
                                  NULLIF(JSON_UNQUOTE(JSON_EXTRACT(cl.continut, '$.img_stanga')), ''),
                                  NULLIF(JSON_UNQUOTE(JSON_EXTRACT(cl.continut, '$.img_dreapta')), '')
                              ) IS NOT NULL
                        ORDER BY cl.ordine ASC LIMIT 1)
                   ) AS poza_card
            FROM lectii l
            JOIN categorii c ON c.id = l.id_categorie
            WHERE l.status = 'publicata' AND c.slug = ?
            ORDER BY l.data_publicare DESC
        ", [$slug]);
    }

    // ── Lectii ───────────────────────────────────────────────────────────────

    // $filtru['categorie'] e slug-ul categoriei (NU id sau nume). $filtru['dificultate'] = 'Începător'/'Intermediar'/'Avansat'.
    // Construim WHERE dinamic ca sa pasam doar filtrele setate.
    public function getLectii($filtru = []) {
        $where = ["l.status = 'publicata'"];
        $params = [];

        if (!empty($filtru['categorie'])) {
            $where[] = 'c.slug = ?';
            $params[] = $filtru['categorie'];
        }
        if (!empty($filtru['dificultate'])) {
            $where[] = 'l.dificultate = ?';
            $params[] = $filtru['dificultate'];
        }

        // Acelasi subquery pentru imagine card ca in getLectiiCategorie - aici aliasat 'imagine_banner' (inconsistenta de contract!)
        $sql = "
            SELECT l.id, l.titlu, l.descriere, l.dificultate, l.slug,
                   l.data_publicare, l.moment_propice,
                   COALESCE(
                       NULLIF(l.imagine_banner, ''),
                       (SELECT COALESCE(
                                   NULLIF(cl.imagine, ''),
                                   NULLIF(JSON_UNQUOTE(JSON_EXTRACT(cl.continut, '$.img_stanga')), ''),
                                   NULLIF(JSON_UNQUOTE(JSON_EXTRACT(cl.continut, '$.img_dreapta')), '')
                               )
                        FROM campuri_lectie cl
                        WHERE cl.id_lectie = l.id
                          AND cl.tip IN (2, 4)
                          AND COALESCE(
                                  NULLIF(cl.imagine, ''),
                                  NULLIF(JSON_UNQUOTE(JSON_EXTRACT(cl.continut, '$.img_stanga')), ''),
                                  NULLIF(JSON_UNQUOTE(JSON_EXTRACT(cl.continut, '$.img_dreapta')), '')
                              ) IS NOT NULL
                        ORDER BY cl.ordine ASC LIMIT 1)
                   ) AS imagine_banner,
                   c.nume AS categorie, c.slug AS slug_categorie
            FROM lectii l
            JOIN categorii c ON c.id = l.id_categorie
            WHERE " . implode(' AND ', $where) . "
            ORDER BY l.data_publicare DESC
        ";

        return DB::getData($sql, $params);
    }

    // Lectia completa cu campurile ei. Atentie: cheia 'continut' la nivel de lectie = lista de campuri (nu textul lectiei).
    public function getLectie($slug) {
        $lectie = DB::getRow("
            SELECT l.id, l.titlu, l.descriere, l.dificultate, l.slug,
                   l.data_publicare, l.moment_propice,
                   c.nume AS categorie, c.slug AS slug_categorie
            FROM lectii l
            JOIN categorii c ON c.id = l.id_categorie
            WHERE l.slug = ? AND l.status = 'publicata'
        ", [$slug]);

        if (!$lectie) return null;

        $campuri = DB::getData("
            SELECT tip, continut, imagine, sfat_practic, ordine
            FROM campuri_lectie
            WHERE id_lectie = ?
            ORDER BY ordine ASC
        ", [$lectie['id']]);

        // tip 4 = quiz cu 2 coloane (continut = JSON serializat). Pentru rest, continut e string raw.
        $lectie['continut'] = array_map(function ($c) {
            if ($c['tip'] == 4 && $c['continut']) {
                $c['continut'] = json_decode($c['continut'], true);
            }
            return $c;
        }, $campuri);

        return $lectie;
    }

}
