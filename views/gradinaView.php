<?php

class GradinaView {

    public function render($plante, $pe_categorii, $castigate, $total, $username, $user_id) {
        $sectiuniHtml = $this->buildSectiuni($pe_categorii);

        // calculeaza procentul pentru bara de progres
        $procent = $total > 0 ? round(($castigate / $total) * 100) : 0;

        $navUser = $user_id
            ? '<a href="/Proiect-Tehnologii-Web/profil">Contul meu: ' . htmlspecialchars($username) . '</a>'
            : '<a href="/Proiect-Tehnologii-Web/login">Intră în cont</a>';

        $data = [
            'sectiuni' => $sectiuniHtml,
            'castigate' => $castigate,
            'total' => $total,
            'procent' => $procent,
            'nav_user' => $navUser
        ];

        $templateFile = DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'gradina.tpl';
        echo $this->renderTemplate($templateFile, $data);
    }

    // construieste sectiunile pe categorii
    private function buildSectiuni($pe_categorii) {
        if(empty($pe_categorii)) {
            return '<p class="gol">Nu există lecții cu premii momentan.</p>';
        }

        $html = '';
        foreach($pe_categorii as $categorie => $plante) {
            $html .= '<div class="categorie-sectiune">';
            $html .= '<h2>' . htmlspecialchars($categorie) . '</h2>';
            $html .= '<div class="gradina-grid">';

            foreach($plante as $planta) {
                $clasa = $planta['castigat'] ? 'castigata' : 'blocata';
                $lacat = !$planta['castigat'] ? '<div class="lacat">🔒</div>' : '';
                $grayscale = !$planta['castigat'] ? 'filter: grayscale(100%)' : '';

                $html .= '
                <a href="/Proiect-Tehnologii-Web/lectie/' . $planta['slug'] . '" class="planta ' . $clasa . '">
                    <div class="planta-imagine">
                        <img src="/Proiect-Tehnologii-Web/' . htmlspecialchars($planta['premiu']) . '" alt="' . htmlspecialchars($planta['titlu']) . '">
                        ' . $lacat . '
                    </div>
                    <p class="planta-nume">' . htmlspecialchars($planta['titlu']) . '</p>
                </a>';
            }

            $html .= '</div></div>';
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

