<?php

class ProfilView {

    public function render($data) {
        $user    = $data['user'];
        $isAdmin = $data['isAdmin'];
        $rank    = $data['rank'];

        $templateData = [
            'username'       => htmlspecialchars($user['username']),
            'poza_src'       => htmlspecialchars($user['poza_profil'] ?? ''),
            'poza_initiala'  => strtoupper(substr($user['username'], 0, 1)),
            'badge'          => $isAdmin ? ($rank == 2 ? 'Super Admin' : 'Admin') : 'Utilizator',
            'username_val'   => htmlspecialchars($user['username']),
            'email_val'      => htmlspecialchars($user['email']),
            'is_admin'       => $isAdmin ? '1' : '',
            'is_super_admin' => ($isAdmin && $rank == 2) ? '1' : '',
        ];

        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'profil.tpl', $templateData);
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
