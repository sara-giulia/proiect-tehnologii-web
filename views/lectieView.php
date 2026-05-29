<?php

class LectieView extends View {

    public function render($lectie, $username, $user_id, $campuri = [], $test = null, $attempt = null, $punctaj_final = null) {
        $data = [
            'titlu'    => $lectie['titlu'],
            'slug'     => $lectie['slug'],
            'user_id'  => $user_id,
            'username' => $username ?? '',
            'sidebar'  => $this->buildSidebar($campuri, $test, $attempt, $user_id, $lectie['id'], $punctaj_final),
        ];
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'lectie.tpl', $data);
    }

    private function buildSidebar($campuri, $test, $attempt, $user_id, $lectie_id, $punctaj_final) {
        $cuprinsItems = [];
        foreach ($campuri as $camp) {
            $tip    = (int)$camp['tip'];
            $anchor = 'camp-' . (int)$camp['id'];

            switch ($tip) {
                case 1:
                    $continut = $camp['continut'] ?? '';
                    $label    = mb_substr($continut, 0, 50, 'UTF-8')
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
                    $label = $text !== ''
                        ? mb_substr($text, 0, 50, 'UTF-8') . (mb_strlen($text, 'UTF-8') > 50 ? '...' : '')
                        : 'Imagine';
                    break;
                default:
                    continue 2;
            }

            $cuprinsItems[] = ['anchor' => $anchor, 'label' => $label];
        }

        $testExista  = is_array($test);
        $finalizat   = $testExista && is_array($attempt) && $attempt['attempt_status'] === 'FINALIZAT';

        return $this->renderTemplate(
            DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'partials' . SLASH . 'sidebar_lectie.tpl',
            [
                'cuprins_items'      => $cuprinsItems,
                'test_inexistent'    => !$testExista,
                'test_neautentificat'=> $testExista && $user_id === null,
                'test_neinceput'     => $testExista && $user_id !== null && !$finalizat,
                'test_trecut'        => $finalizat && (int)$attempt['passed'] === 1,
                'test_nepromovat'    => $finalizat && (int)$attempt['passed'] === 0,
                'test_id'            => $testExista ? (int)$test['id'] : '',
                'test_minute'        => $testExista ? round($test['timp_limita'] / 60) : '',
                'test_punctaj_maxim' => $testExista ? (int)$test['punctaj_maxim'] : '',
                'test_punctaj_minim' => $testExista ? (int)$test['punctaj_minim'] : '',
                'attempt_score'      => is_array($attempt) ? (int)$attempt['score'] : '',
                'punctaj_final'      => $punctaj_final ?? 0,
                'total_attempts'     => is_array($attempt) 
                                        ? (new TestModel())
                                        -> totalAttemptCount((int)$attempt['id'], $user_id)
                                        : 0
            ]
        );
    }
}
