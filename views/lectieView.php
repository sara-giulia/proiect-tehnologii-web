<?php

class LectieView extends View {

    public function render($lectie, $username, $user_id) {
        $data = [
            'titlu'    => $lectie['titlu'],
            'slug'     => $lectie['slug'],
            'user_id'  => $user_id,
            'username' => $username ?? ''
        ];
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'lectie.tpl', $data);
    }
}
