<?php

class ClasamentView {

    public function render($rezultat, $username, $user_id) {
        $randuriHtml = $this->buildRanduri($rezultat, $username);

        $navUser = $user_id
            ? '<a href="/Proiect-Tehnologii-Web/profil">Contul meu: ' . htmlspecialchars($username) . '</a>'
            : '<a href="/Proiect-Tehnologii-Web/login">Intră în cont</a>';

        $data = [
            'randuri' => $randuriHtml,
            'nav_user' => $navUser
        ];

        $templateFile = DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'clasament.tpl';
        echo $this->renderTemplate($templateFile, $data);
    }

    // construieste randurile tabelului de clasament
    private function buildRanduri($rezultat, $username_curent) {
        $html = '';
        $pozitie = 1;
        foreach($rezultat as $row) {
            // evidentiaza randul utilizatorului curent
            $clasa = $row['username'] === $username_curent ? 'rand-curent' : '';

            // medalie pentru primele 3 pozitii
            if($pozitie === 1) {
                $poz = '<span class="medalie aur">1</span>';
            } elseif($pozitie === 2) {
                $poz = '<span class="medalie argint">2</span>';
            } elseif($pozitie === 3) {
                $poz = '<span class="medalie bronz">3</span>';
            } else {
                $poz = $pozitie;
            }

            // poza profil sau placeholder cu initiala
            $poza = $row['poza_profil']
                ? '<img src="/Proiect-Tehnologii-Web/' . htmlspecialchars($row['poza_profil']) . '" alt="poza" class="poza-mica">'
                : '<div class="poza-mica-placeholder">' . strtoupper(substr($row['username'], 0, 1)) . '</div>';

            $html .= '
            <tr class="' . $clasa . '">
                <td class="pozitie">' . $poz . '</td>
                <td class="utilizator">' . $poza . htmlspecialchars($row['username']) . '</td>
                <td>' . $row['lectii_completate'] . '</td>
                <td class="puncte">' . $row['puncte'] . '</td>
            </tr>';

            $pozitie++;
        }
        return $html;
    }

    // inlocuieste variabilele din template cu valorile reale
    private function renderTemplate($file, $data = []) {
        $content = file_get_contents($file);
        foreach($data as $key => $value) {
            $content = str_replace('{{' . $key . '}}', $value, $content);
        }
        return $content;
    }
}

