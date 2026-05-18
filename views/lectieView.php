<?php

class LectieView {

    public function render($lectie, $campuri, $test, $username, $user_id) {
        $continutHtml = $this->buildContinut($campuri);

        $momentPropice = '';
        if($lectie['moment_propice']) {
            $momentPropice = '
            <div class="moment-propice">
                <p class="moment-titlu">Momentul propice</p>
                <p>' . htmlspecialchars($lectie['moment_propice']) . '</p>
            </div>';
        }

        $butonTest = '';
        if($user_id && $test) {
            $butonTest = '<a href="/Proiect-Tehnologii-Web/test/' . $test['id'] . '" class="buton-test">Mergi la test</a>';
        }

        $navUser = $user_id
            ? '<a href="/Proiect-Tehnologii-Web/profil">Contul meu: ' . htmlspecialchars($username) . '</a>'
            : '<a href="/Proiect-Tehnologii-Web/login">Intră în cont</a>';

        $data = [
            'titlu' => htmlspecialchars($lectie['titlu']),
            'categorie' => htmlspecialchars($lectie['categorie']),
            'id_categorie' => $lectie['id_categorie'],
            'slug_categorie' => $lectie['slug_categorie'],
            'dificultate' => htmlspecialchars($lectie['dificultate']),
            'descriere' => htmlspecialchars($lectie['descriere']),
            'continut' => $continutHtml,
            'moment_propice' => $momentPropice,
            'buton_test' => $butonTest,
            'nav_user' => $navUser
        ];

        $templateFile = DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'lectie.tpl';
        echo $this->renderTemplate($templateFile, $data);
    }

    // construieste HTML ul pentru campurile lectiei
    private function buildContinut($campuri) {
        $html = '';
        foreach($campuri as $camp) {
            if($camp['tip'] == 1) {
                // paragraf de text
                $html .= '<p>' . nl2br(htmlspecialchars($camp['continut'])) . '</p>';

            } elseif($camp['tip'] == 2) {
                // imagine
                if($camp['imagine']) {
                    $html .= '<img src="/Proiect-Tehnologii-Web/' . htmlspecialchars($camp['imagine']) . '" class="imagine-mijloc" alt="Imagine lectie">';
                }

            } elseif($camp['tip'] == 3) {
                // sfat practic
                $html .= '
                <div class="sfat-practic">
                    <p class="sfat-titlu">Sfat practic</p>
                    <p>' . nl2br(htmlspecialchars($camp['sfat_practic'])) . '</p>
                </div>';

            } elseif($camp['tip'] == 4) {
                // sectiune 2 coloane - datele sunt stocate ca JSON
                $col = json_decode($camp['continut'], true);
                $stanga = $col['tip_stanga'] === 'text'
                    ? '<p>' . nl2br(htmlspecialchars($col['text_stanga'])) . '</p>'
                    : ($col['img_stanga'] ? '<img src="/Proiect-Tehnologii-Web/' . htmlspecialchars($col['img_stanga']) . '" class="imagine-lateral" alt="Imagine">' : '');
                $dreapta = $col['tip_dreapta'] === 'text'
                    ? '<p>' . nl2br(htmlspecialchars($col['text_dreapta'])) . '</p>'
                    : ($col['img_dreapta'] ? '<img src="/Proiect-Tehnologii-Web/' . htmlspecialchars($col['img_dreapta']) . '" class="imagine-lateral" alt="Imagine">' : '');

                $html .= '
                <div class="sectiune-2col-preview">
                    <div class="coloana-preview">' . $stanga . '</div>
                    <div class="coloana-preview">' . $dreapta . '</div>
                </div>';
            }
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

