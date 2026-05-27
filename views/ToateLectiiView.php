<?php

class ToateLectiiView extends View {

    public function render($categorii, $total, $completate, $username, $user_id) {
        $categoriiFiltre  = '<button class="tl-filtru activ" data-categorie="">Toate (' . $total . ')</button>';
        foreach ($categorii as $cat) {
            $slug = htmlspecialchars($cat['slug'], ENT_QUOTES, 'UTF-8');
            $nume = htmlspecialchars($cat['nume'], ENT_QUOTES, 'UTF-8');
            $nr   = (int)$cat['nr_lectii'];
            $categoriiFiltre .= '<button class="tl-filtru" data-categorie="' . $slug . '">'
                                . $nume . ' (' . $nr . ')</button>';
        }

        $progresText = '';
        if ($user_id !== null && $completate !== null) {
            $progresText = ' • ' . $completate . '/' . $total . ' completate';
        }

        $data = [
            'total'            => $total,
            'progres_text'     => $progresText,
            'categorii_filtre' => $categoriiFiltre,
            'username'         => $username ?? '',
            'user_id'          => $user_id ?? '',
        ];

        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'toate_lectiile.tpl', $data);
    }
}
