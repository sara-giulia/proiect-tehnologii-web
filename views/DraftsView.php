<?php

class DraftsView {

    public function render($drafts, $username) {
        $carduriHtml = $this->buildCarduri($drafts);

        $data = [
            'carduri' => $carduriHtml,
            'nav_user' => '<a href="/Proiect-Tehnologii-Web/profil.php">Contul meu: ' . htmlspecialchars($username) . '</a>'
        ];

        $templateFile = DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'drafts.tpl';
        echo $this->renderTemplate($templateFile, $data);
    }

    // construieste cardurile pentru fiecare draft
    private function buildCarduri($drafts) {
        if(empty($drafts)) {
            return '<p>Nu ai niciun draft salvat.</p>';
        }

        $html = '';
        foreach($drafts as $lectie) {
            $html .= '
            <a href="/Proiect-Tehnologii-Web/create_lesson.php?id=' . $lectie['id'] . '" class="card-lectie">
                <div class="card-lectie-info">
                    <h2>' . htmlspecialchars($lectie['titlu']) . '</h2>
                    <p>' . htmlspecialchars($lectie['descriere']) . '</p>
                    <span class="badge-dificultate">' . htmlspecialchars($lectie['dificultate']) . '</span>
                    <span class="badge-categorie">' . htmlspecialchars($lectie['categorie']) . '</span>
                </div>
                <span class="card-lectie-arrow">›</span>
            </a>';
        }
        return $html;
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

