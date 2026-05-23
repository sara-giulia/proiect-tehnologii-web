<?php

class LectieView {

    public function render($lectie, $campuri, $test, $username, $user_id) {
        $campuri_data = [];
        foreach($campuri as $camp) {
            $item = [];
            switch((int)$camp['tip']) {
                case 1:
                    $item['is_paragraf'] = '1';
                    $item['text']        = nl2br(htmlspecialchars($camp['continut']));
                    break;
                case 2:
                    $item['is_imagine'] = $camp['imagine'] ? '1' : '';
                    $item['src']        = htmlspecialchars($camp['imagine'] ?? '');
                    break;
                case 3:
                    $item['is_sfat'] = '1';
                    $item['sfat']    = nl2br(htmlspecialchars($camp['sfat_practic']));
                    break;
                case 4:
                    $col = json_decode($camp['continut'], true);
                    $item['is_2col']          = '1';
                    $item['stanga_paragraf']  = $col['tip_stanga']  === 'text' ? nl2br(htmlspecialchars($col['text_stanga']  ?? '')) : '';
                    $item['stanga_imagine']   = $col['tip_stanga']  !== 'text' ? htmlspecialchars($col['img_stanga']   ?? '') : '';
                    $item['dreapta_paragraf'] = $col['tip_dreapta'] === 'text' ? nl2br(htmlspecialchars($col['text_dreapta'] ?? '')) : '';
                    $item['dreapta_imagine']  = $col['tip_dreapta'] !== 'text' ? htmlspecialchars($col['img_dreapta']  ?? '') : '';
                    break;
            }
            $campuri_data[] = $item;
        }

        $data = [
            'titlu'          => htmlspecialchars($lectie['titlu']),
            'categorie'      => htmlspecialchars($lectie['categorie']),
            'id_categorie'   => $lectie['id_categorie'],
            'slug_categorie' => $lectie['slug_categorie'],
            'dificultate'    => htmlspecialchars($lectie['dificultate']),
            'descriere'      => htmlspecialchars($lectie['descriere']),
            'campuri'        => $campuri_data,
            'moment_propice' => htmlspecialchars($lectie['moment_propice'] ?? ''),
            'test_id'        => ($user_id && $test) ? $test['id'] : '',
            'user_id'        => $user_id,
            'username'       => htmlspecialchars($username ?? '')
        ];

        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'lectie.tpl', $data);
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
