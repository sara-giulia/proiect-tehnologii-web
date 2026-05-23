<?php

class ListaLectiiView {

    public function render($categorie, $lectii, $username, $user_id) {
        $lectii_data = array_map(fn($l) => [
            'slug'        => $l['slug'],
            'poza_card'   => htmlspecialchars($l['poza_card'] ?? ''),
            'titlu'       => htmlspecialchars($l['titlu']),
            'descriere'   => htmlspecialchars($l['descriere']),
            'dificultate' => htmlspecialchars($l['dificultate'])
        ], $lectii);

        $data = [
            'titlu'            => htmlspecialchars($categorie['categorie']),
            'lectii'           => $lectii_data,
            'banner_imagine'   => htmlspecialchars($categorie['imagine_banner'] ?? ''),
            'banner_titlu'     => htmlspecialchars($categorie['categorie']),
            'banner_descriere' => htmlspecialchars($categorie['descriere'] ?? ''),
            'user_id'          => $user_id,
            'username'         => htmlspecialchars($username ?? '')
        ];

        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'lista_lectii.tpl', $data);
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
