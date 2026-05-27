<?php

class LectieView extends View {

    public function render($lectie, $username, $user_id, $campuri = [], $test = null, $attempt = null) {
        $data = [
            'titlu'    => $lectie['titlu'],
            'slug'     => $lectie['slug'],
            'user_id'  => $user_id,
            'username' => $username ?? '',
            'sidebar'  => $this->buildSidebar($campuri, $test, $attempt, $user_id, $lectie['id']),
        ];
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'lectie.tpl', $data);
    }

    private function buildSidebar($campuri, $test, $attempt, $user_id, $lectie_id) {
        // --- Cuprins ---
        $cuprinsItems = '';
        foreach ($campuri as $camp) {
            $tip    = (int)$camp['tip'];
            $anchor = 'camp-' . (int)$camp['id'];

            switch ($tip) {
                case 1:
                    $continut = $camp['continut'] ?? '';
                    $short    = mb_substr($continut, 0, 50, 'UTF-8');
                    $label    = htmlspecialchars($short, ENT_QUOTES, 'UTF-8')
                                . (mb_strlen($continut, 'UTF-8') > 50 ? '...' : '');
                    break;
                case 2:
                    $label = 'Imagine';
                    break;
                case 3:
                    $label = 'Sfat practic';
                    break;
                case 4:
                    $col  = json_decode($camp['continut'] ?? '{}', true) ?? [];
                    $text = '';
                    if (($col['tip_stanga'] ?? '') === 'text' && !empty($col['text_stanga'])) {
                        $text = $col['text_stanga'];
                    } elseif (($col['tip_dreapta'] ?? '') === 'text' && !empty($col['text_dreapta'])) {
                        $text = $col['text_dreapta'];
                    }
                    if ($text !== '') {
                        $short = mb_substr($text, 0, 50, 'UTF-8');
                        $label = htmlspecialchars($short, ENT_QUOTES, 'UTF-8')
                                 . (mb_strlen($text, 'UTF-8') > 50 ? '...' : '');
                    } else {
                        $label = 'Imagine';
                    }
                    break;
                default:
                    continue 2;
            }

            $cuprinsItems .= '<li><a href="#' . $anchor . '">' . $label . '</a></li>';
        }

        $html  = '<div class="sidebar-card">';
        $html .= '<h3>Cuprins</h3>';
        $html .= '<ul class="cuprins-lista">' . $cuprinsItems . '</ul>';
        $html .= '</div>';

        // --- Test ---
        $html .= '<div class="sidebar-card">';
        $html .= '<h3>Test</h3>';

        if (!is_array($test)) {
            $html .= '<p class="sidebar-text" style="color:#aaa">Aceast&#259; lec&#539;ie nu are test</p>';

        } elseif ($user_id === null) {
            $minute = round($test['timp_limita'] / 60);
            $html .= '<p class="sidebar-info">Timp limit&#259;: ' . $minute . ' minute</p>';
            $html .= '<p class="sidebar-info">Punctaj maxim: ' . (int)$test['punctaj_maxim'] . ' puncte</p>';
            $html .= '<a href="/Proiect-Tehnologii-Web/login" class="btn-sidebar btn-sidebar-verde">Autentific&#259;-te pentru test</a>';

        } elseif (!is_array($attempt)) {
            $minute = round($test['timp_limita'] / 60);
            $html .= '<p class="sidebar-text">Nu ai dat &#238;nc&#259; testul</p>';
            $html .= '<p class="sidebar-info">Timp limit&#259;: ' . $minute . ' minute</p>';
            $html .= '<p class="sidebar-info">Punctaj maxim: ' . (int)$test['punctaj_maxim'] . ' puncte</p>';
            $html .= '<p class="sidebar-info">Minim de trecere: ' . (int)$test['punctaj_minim'] . ' puncte</p>';
            $html .= '<a href="/Proiect-Tehnologii-Web/test/' . (int)$test['id'] . '" class="btn-sidebar btn-sidebar-verde">&#206;ncepe testul</a>';

        } elseif ($attempt['attempt_status'] === 'IN_PROGRES') {
            $html .= '<span class="sidebar-badge badge-galben">Test &#238;n desf&#259;&#351;urare</span>';
            $html .= '<a href="/Proiect-Tehnologii-Web/test/' . (int)$test['id'] . '" class="btn-sidebar btn-sidebar-verde">Continu&#259; testul</a>';

        } elseif ($attempt['attempt_status'] === 'FINALIZAT' && (int)$attempt['passed'] === 1) {
            $html .= '<span class="sidebar-badge badge-verde">Test trecut</span>';
            $html .= '<div class="sidebar-scor">' . (int)$attempt['score'] . ' / ' . (int)$test['punctaj_maxim'] . ' puncte</div>';
            $html .= '<p class="sidebar-text">Felicit&#259;ri! Ai c&#226;&#351;tigat planta acestei lec&#539;ii.</p>';

        } elseif ($attempt['attempt_status'] === 'FINALIZAT' && (int)$attempt['passed'] === 0) {
            $html .= '<span class="sidebar-badge badge-rosu">Test nepromovat</span>';
            $html .= '<div class="sidebar-scor">' . (int)$attempt['score'] . ' / ' . (int)$test['punctaj_maxim'] . ' puncte</div>';
            $html .= '<p class="sidebar-info">Minim necesar: ' . (int)$test['punctaj_minim'] . ' puncte</p>';
            $html .= '<a href="/Proiect-Tehnologii-Web/test/' . (int)$test['id'] . '" class="btn-sidebar btn-sidebar-contur">&#206;ncerc&#259; din nou</a>';
        }

        $html .= '</div>';

        return $html;
    }
}
