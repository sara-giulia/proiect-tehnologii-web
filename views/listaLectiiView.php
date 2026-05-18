<?php

class ListaLectiiView {

    // randeaza template ul cu datele categoriei si lectiilor
    public function render($categorie, $lectii, $username, $user_id) {
        $carduriHtml = $this->buildCards($lectii);

        $bannerHtml = '';
        if($categorie['imagine_banner']) {
            $bannerHtml = '
            <div class="banner-categorie">
                <img src="/Proiect-Tehnologii-Web/' . htmlspecialchars($categorie['imagine_banner']) . '" alt="' . htmlspecialchars($categorie['categorie']) . '">
                <div class="banner-text">
                    <h1>' . htmlspecialchars($categorie['categorie']) . '</h1>
                    <p>' . htmlspecialchars($categorie['descriere']) . '</p>
                </div>
            </div>';
        }

        $navUser = $user_id 
            ? '<a href="/Proiect-Tehnologii-Web/profil">Contul meu: ' . htmlspecialchars($username) . '</a>'
            : '<a href="/Proiect-Tehnologii-Web/login">Intră în cont</a>';

        $data = [
            'titlu' => htmlspecialchars($categorie['categorie']),
            'banner' => $bannerHtml,
            'carduri' => $carduriHtml,
            'nav_user' => $navUser
        ];

        $templateFile = DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'lista_lectii.tpl';
        echo $this->renderTemplate($templateFile, $data);
    }

    // construieste cardurile HTML pentru fiecare lectie
    private function buildCards($lectii) {
        if(empty($lectii)) {
            return '<p>Nu există lecții în această categorie încă.</p>';
        }

        $html = '';
        foreach($lectii as $lectie) {
            $poza = $lectie['poza_card'] 
                ? '<img src="/Proiect-Tehnologii-Web/' . htmlspecialchars($lectie['poza_card']) . '" alt="' . htmlspecialchars($lectie['titlu']) . '">'
                : '<div class="imagine-placeholder-card"></div>';

            $html .= '
            <a href="/Proiect-Tehnologii-Web/lectie/' . $lectie['slug'] . '" class="card-lectie">
                <div class="card-lectie-imagine">' . $poza . '</div>
                <div class="card-lectie-info">
                    <h2>' . htmlspecialchars($lectie['titlu']) . '</h2>
                    <p>' . htmlspecialchars($lectie['descriere']) . '</p>
                    <span class="badge-dificultate">' . htmlspecialchars($lectie['dificultate']) . '</span>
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