<?php

class TestResultView{
    public function render($result, $username) {
        $passed = (int)$result['passed'] === 1;
        $data = [
            'username' => htmlspecialchars($username),
            'lectie' => htmlspecialchars($result['lectie']),
            'score' => (int)$result['score'],
            'punctaj_maxim' => (int)$result['punctaj_maxim'],
            'punctaj_minim' => (int)$result['punctaj_minim'],
            'mesaj' => $passed ? 'Ai trecut testul.' : 'Nu ai trecut testul.',
            'result_class' => $passed ? 'passed' : 'failed',
            'slug_lectie' => htmlspecialchars($result['slug_lectie'])
        ];

        echo $this->renderTemplate(__DIR__ . '/../templates/test_result.tpl', $data);
    }

    public function renderTemplate($file, $data = []) {

        $content = file_get_contents($file);

        foreach ($data as $key => $value) {
            $content = str_replace("{{" . $key . "}}", $value, $content);
        }

        return $content;
    }
}
