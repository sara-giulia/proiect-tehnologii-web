<?php

class DraftsView {

    public function render($drafts, $username) {
        $drafts_data = array_map(fn($l) => [
            'id'          => $l['id'],
            'titlu'       => htmlspecialchars($l['titlu']),
            'descriere'   => htmlspecialchars($l['descriere']),
            'dificultate' => htmlspecialchars($l['dificultate']),
            'categorie'   => htmlspecialchars($l['categorie'])
        ], $drafts);

        $data = [
            'drafts'   => $drafts_data,
            'username' => htmlspecialchars($username)
        ];

        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'drafts.tpl', $data);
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
