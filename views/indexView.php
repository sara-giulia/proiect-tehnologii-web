<?php

class IndexView extends View {

    public function render($categorii, $username, $user_id) {
        $categorii_data = array_map(fn($c) => [
            'slug'    => $c['slug'],
            'imagine' => $c['imagine'],
            'nume'    => $c['nume']
        ], $categorii);

        $data = [
            'categorii' => $categorii_data,
            'user_id'   => $user_id,
            'username'  => $username ?? ''
        ];

        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'index.tpl', $data);
    }
}
