<?php

class AuthView extends View {

    public function renderLogin($eroare) {
        $data = ['eroare' => $eroare ?? ''];
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'login.tpl', $data);
    }

    public function renderRegister($eroare) {
        $data = ['eroare' => $eroare ?? ''];
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'register.tpl', $data);
    }
}
