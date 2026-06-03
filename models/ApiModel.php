<?php

class ApiModel {

    // ── Categorii ────────────────────────────────────────────────────────────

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

        $lectie['continut'] = array_map(function ($c) {
            if ($c['tip'] == 4 && $c['continut']) {
                $c['continut'] = json_decode($c['continut'], true);
            }
            return $c;
        }, $campuri);

        return $lectie;
    }

}
