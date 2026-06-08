<?php

class ToateLectiiView extends View {

    public function render($categorii, $total, $completate, $username, $user_id) {
        // butonul "Toate" e construit separat — slug gol + .activ default (e filtrul implicit)
        $categoriiFiltre  = '<button class="tl-filtru activ" data-categorie="">Toate (' . $total . ')</button>';
        foreach ($categorii as $cat) {
            // escape manual pentru ca HTML-ul intra in template via {{{...}}} (raw, fara escape automat)
            $slug = htmlspecialchars($cat['slug'], ENT_QUOTES, 'UTF-8');
            $nume = htmlspecialchars($cat['nume'], ENT_QUOTES, 'UTF-8');
            $nr   = (int)$cat['nr_lectii']; // cast defensiv pe COUNT din BD
            $categoriiFiltre .= '<button class="tl-filtru" data-categorie="' . $slug . '">'
                                . $nume . ' (' . $nr . ')</button>';
        }

        $progresText = '';
        // controller-ul trimite $completate=null pentru guest — afisam progresul doar daca avem ambele
        if ($user_id !== null && $completate !== null) {
            $progresText = ' • ' . $completate . '/' . $total . ' completate';
        }

        $data = [
            'total'            => $total,
            'progres_text'     => $progresText,
            'categorii_filtre' => $categoriiFiltre,
            'username'         => $username ?? '', // ?? '' previne sa cada string "null" in data-attribute pe template
            'user_id'          => $user_id ?? '',
        ];

        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'toate_lectiile.tpl', $data);
    }
}
