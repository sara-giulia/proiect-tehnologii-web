<?php

class AuthView extends View {

    // $data gol pentru ca formularele sunt statice; eroarea de submit vine din /api/auth/* si o afiseaza JS-ul
    public function renderLogin() {
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'login.tpl', []);
    }

    public function renderRegister() {
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'register.tpl', []);
    }
}
