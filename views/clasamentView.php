<?php

class ClasamentView {

    public function render($rezultat, $username, $user_id) {
        $clase_medalii = [1 => 'aur', 2 => 'argint', 3 => 'bronz'];
        $randuri = [];
        $pozitie = 1;
        foreach($rezultat as $row) {
            $randuri[] = [
                'clasa'             => $row['username'] === $username ? 'rand-curent' : '',
                'medal_class'       => $clase_medalii[$pozitie] ?? '',
                'pozitie'           => $pozitie,
                'poza_src'          => htmlspecialchars($row['poza_profil'] ?? ''),
                'poza_initiala'     => strtoupper(substr($row['username'], 0, 1)),
                'username'          => htmlspecialchars($row['username']),
                'lectii_completate' => $row['lectii_completate'],
                'puncte'            => $row['puncte']
            ];
            $pozitie++;
        }

        $data = [
            'randuri'  => $randuri,
            'user_id'  => $user_id,
            'username' => htmlspecialchars($username ?? '')
        ];

        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'clasament.tpl', $data);
    }

    private function renderTemplate($file, $data = []) {
        $content = file_get_contents($file);
        return $this->processTemplate($content, $data);
    }

    private function processTemplate($content, $data) {
        $content = preg_replace_callback(
            '/\{\{#foreach (\w+)\}\}(.*?)\{\{\/foreach\}\}/s',
            function($matches) use ($data) {
                $items = $data[$matches[1]] ?? [];
                if(empty($items)) return '';
                $result = '';
                foreach($items as $item) {
                    $result .= $this->processTemplate($matches[2], $item);
                }
                return $result;
            },
            $content
        );

        $max = 20;
        while($max-- > 0 && preg_match('/\{\{#if \w+\}\}/', $content)) {
            $content = preg_replace_callback(
                '/\{\{#if (\w+)\}\}((?:(?!\{\{#if ).)*?)(?:\{\{else\}\}((?:(?!\{\{#if ).)*?))?\{\{\/if\}\}/s',
                function($matches) use ($data) {
                    $value = $data[$matches[1]] ?? '';
                    return $value ? $matches[2] : ($matches[3] ?? '');
                },
                $content
            );
        }

        foreach($data as $key => $value) {
            if(!is_array($value)) {
                $content = str_replace('{{' . $key . '}}', (string)($value ?? ''), $content);
            }
        }

        return $content;
    }
}
