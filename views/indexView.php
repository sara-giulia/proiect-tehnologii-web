<?php

class IndexView {

    public function render($categorii, $username, $user_id) {
        // construieste cardurile de categorii
        $carduriHtml = '';
        foreach($categorii as $categorie) {
            $carduriHtml .= '
            <a href="/Proiect-Tehnologii-Web/lista_lectii.php?categorie=' . $categorie['id'] . '" class="card">
                <img src="' . htmlspecialchars($categorie['imagine']) . '" alt="' . htmlspecialchars($categorie['nume']) . '">
                <span>' . htmlspecialchars($categorie['nume']) . '</span>
            </a>';
        }

        $navUser = $user_id
            ? '<a href="/Proiect-Tehnologii-Web/profil.php">Contul meu: ' . htmlspecialchars($username) . '</a>'
            : '<a href="/Proiect-Tehnologii-Web/login.php">Intră în cont</a>';

        $data = [
            'carduri' => $carduriHtml,
            'nav_user' => $navUser
        ];

        $templateFile = DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'index.tpl';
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

