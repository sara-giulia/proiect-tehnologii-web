<?php

class AuthView {

    // randeaza pagina de login
    public function renderLogin($eroare) {
        $mesaj = $eroare 
            ? '<div class="eroare">' . htmlspecialchars($eroare) . '</div>' 
            : '';

        $data = ['mesaj' => $mesaj];
        $templateFile = DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'login.tpl';
        echo $this->renderTemplate($templateFile, $data);
    }

    // randeaza pagina de register
    public function renderRegister($eroare) {
        $mesaj = $eroare 
            ? '<div class="eroare">' . htmlspecialchars($eroare) . '</div>' 
            : '';

        $data = ['mesaj' => $mesaj];
        $templateFile = DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'register.tpl';
        echo $this->renderTemplate($templateFile, $data);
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

