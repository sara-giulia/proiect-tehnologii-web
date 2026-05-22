<?php

class AuthView {

    public function renderLogin($eroare) {
        $data = ['eroare' => htmlspecialchars($eroare ?? '')];
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'login.tpl', $data);
    }

    public function renderRegister($eroare) {
        $data = ['eroare' => htmlspecialchars($eroare ?? '')];
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'register.tpl', $data);
    }

    // inlocuieste variabilele din template cu valorile reale
    private function renderTemplate($file, $data = []) {
        $content = file_get_contents($file);
        foreach($data as $key => $value) {
            $content = str_replace('{{' . $key . '}}', $value, $content);
        }
        return $content;
    }
}

