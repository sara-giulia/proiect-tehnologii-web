<?php

class ProfilView {

    public function render($data) {
        $user    = $data['user'];
        $isAdmin = $data['isAdmin'];
        $rank    = $data['rank'];

        $templateData = [
            'username'         => htmlspecialchars($user['username']),
            'poza_src'         => htmlspecialchars($user['poza_profil'] ?? ''),
            'poza_initiala'    => strtoupper(substr($user['username'], 0, 1)),
            'badge'            => $isAdmin ? ($rank == 2 ? 'Super Admin' : 'Admin') : 'Utilizator',
            'eroare'           => htmlspecialchars($data['eroare'] ?? ''),
            'succes'           => htmlspecialchars($data['succes'] ?? ''),
            'email'            => htmlspecialchars($user['email']),
            'luna'             => $data['luna'],
            'username_val'     => htmlspecialchars($user['username']),
            'email_val'        => htmlspecialchars($user['email']),
            'is_admin'         => $isAdmin ? '1' : '',
            'is_super_admin'   => ($isAdmin && $rank == 2) ? '1' : '',
            'show_statistici'  => !$isAdmin ? '1' : '',
            'statistici_items' => !$isAdmin ? [
                ['numar' => $user['puncte'],            'label' => 'puncte totale'],
                ['numar' => $data['lectii_completate'], 'label' => 'lecții completate'],
                ['numar' => $data['plante_castigate'],  'label' => 'plante câștigate'],
                ['numar' => '#' . $data['pozitie'],     'label' => 'poziție clasament']
            ] : [],
            'show_activitate'  => (!$isAdmin && !empty($data['activitate'])) ? '1' : '',
            'activitate_items' => array_map(fn($act) => [
                'slug'  => $act['slug'],
                'titlu' => htmlspecialchars($act['titlu']),
                'data'  => (new DateTime($act['data_ultima_actualizare']))->format('d/m/Y')
            ], !$isAdmin ? ($data['activitate'] ?? []) : []),
            'show_progres'  => (!$isAdmin && !empty($data['progres_categorii'])) ? '1' : '',
            'progres_items' => array_map(fn($cat) => [
                'nume'              => htmlspecialchars($cat['nume']),
                'lectii_completate' => $cat['lectii_completate'],
                'total_lectii'      => $cat['total_lectii'],
                'procent'           => $cat['total_lectii'] > 0
                    ? round(($cat['lectii_completate'] / $cat['total_lectii']) * 100)
                    : 0
            ], !$isAdmin ? ($data['progres_categorii'] ?? []) : [])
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
