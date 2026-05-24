<?php

class ClasamentView extends View {

    public function render($username, $user_id) {
        $data = [
            'user_id'  => $user_id,
            'username' => $username ?? ''
        ];

        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'clasament.tpl', $data);
    }
}
