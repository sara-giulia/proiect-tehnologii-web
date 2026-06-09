<?php

class LectieView extends View {

    public function render($lectie, $username, $user_id, $campuri = [], $test = null, $attempt = null, $punctaj_final = null, $total_attempts = 0) {
        $data = [
            'titlu'    => $lectie['titlu'],
            'slug'     => $lectie['slug'],
            'user_id'  => $user_id,
            'username' => $username ?? '',
            // Sidebar-ul are logica proprie (cuprins + status test) -> il construim separat si il injectam ca HTML
            'sidebar'  => $this->buildSidebar($campuri, $test, $attempt, $user_id, $punctaj_final, $total_attempts),
        ];
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'lectie.tpl', $data);
    }

    // Taie textul la $max caractere si adauga '...' daca a fost taiat (UTF-8 safe)
    private function truncate(string $text, int $max = 50): string {
        return mb_substr($text, 0, $max, 'UTF-8')
             . (mb_strlen($text, 'UTF-8') > $max ? '...' : '');
    }

    private function buildSidebar($campuri, $test, $attempt, $user_id, $punctaj_final, $total_attempts) {
        // 1. Construim cuprinsul: cate o intrare per camp (paragraf, imagine, sfat, quiz)
        $cuprinsItems = [];
        foreach ($campuri as $camp) {
            $tip    = (int)$camp['tip'];
            $anchor = 'camp-' . (int)$camp['id']; // ancora #camp-X pentru scroll din sidebar

            switch ($tip) {
                case 1: // paragraf -> primele 50 caractere ca preview
                    $label = $this->truncate($camp['continut'] ?? '');
                    break;
                case 2: // imagine standalone
                    $label = 'Imagine';
                    break;
                case 3: // sfat practic (caseta evidentiata)
                    $label = 'Sfat practic';
                    break;
                case 4: // quiz cu 2 coloane (stanga/dreapta pot fi text sau imagine)
                    $col  = json_decode($camp['continut'] ?? '{}', true) ?? [];
                    $text = '';
                    // Preferam textul stang ca label; daca nu e text acolo, incercam dreapta
                    if (($col['tip_stanga'] ?? '') === 'text' && !empty($col['text_stanga'])) {
                        $text = $col['text_stanga'];
                    } elseif (($col['tip_dreapta'] ?? '') === 'text' && !empty($col['text_dreapta'])) {
                        $text = $col['text_dreapta'];
                    }
                    // ambele coloane sunt imagini -> fallback generic
                    $label = $text !== '' ? $this->truncate($text) : 'Imagine';
                    break;
                default:
                    continue 2; // tip necunoscut -> sarim peste camp, nu apare in cuprins
            }

            $cuprinsItems[] = ['anchor' => $anchor, 'label' => $label];
        }

        // 2. Calculam starea testului pentru a sti ce buton afisam (Start / Reia rezultat / Promovat / Nepromovat)
        $testExista = is_array($test);
        $hasAttempt = is_array($attempt);
        $finalizat  = $testExista && $hasAttempt && $attempt['attempt_status'] === 'FINALIZAT';

        return $this->renderTemplate(
            DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'partials' . SLASH . 'sidebar_lectie.tpl',
            [
                'cuprins_items'      => $cuprinsItems,
                // Flags exclusive (max 1 e true): controleaza ce sectiune apare in sidebar
                'test_inexistent'    => !$testExista,
                'test_neautentificat'=> $testExista && $user_id === null,
                'test_neinceput'     => $testExista && $user_id !== null && !$finalizat,
                'test_trecut'        => $finalizat && (int)$attempt['passed'] === 1,
                'test_nepromovat'    => $finalizat && (int)$attempt['passed'] === 0,
                'test_id'            => $testExista ? (int)$test['id'] : '',
                // timp_limita e in secunde in BD. intdiv evita rotunjirea inselatoare (90s -> "2 min")
                'test_minute'        => $testExista ? intdiv((int)$test['timp_limita'], 60) : '',
                'test_punctaj_maxim' => $testExista ? (int)$test['punctaj_maxim'] : '',
                'test_punctaj_minim' => $testExista ? (int)$test['punctaj_minim'] : '',
                'attempt_score'      => $hasAttempt ? (int)$attempt['score'] : '',
                'punctaj_final'      => $punctaj_final ?? 0,
                // Calculat in LectieController (controller-ul orchestreaza datele, nu view-ul)
                'total_attempts'     => $total_attempts,
            ]
        );
    }
}
