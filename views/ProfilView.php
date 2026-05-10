<?php

class ProfilView {

    public function render($data) {
        $user = $data['user'];
        $isAdmin = $data['isAdmin'];
        $rank = $data['rank'];

        // poza profil sau placeholder cu initiala
        $poza = $user['poza_profil']
            ? '<img src="' . htmlspecialchars($user['poza_profil']) . '" alt="Poza profil" class="poza-profil">'
            : '<div class="poza-placeholder">' . strtoupper(substr($user['username'], 0, 1)) . '</div>';

        // statistici doar pentru utilizatori normali
        $statistici = '';
        if(!$isAdmin) {
            $statistici = '
            <div class="statistici-grid">
                <div class="stat-card">
                    <div class="stat-numar">' . $user['puncte'] . '</div>
                    <div class="stat-label">puncte totale</div>
                </div>
                <div class="stat-card">
                    <div class="stat-numar">' . $data['lectii_completate'] . '</div>
                    <div class="stat-label">lecții completate</div>
                </div>
                <div class="stat-card">
                    <div class="stat-numar">' . $data['plante_castigate'] . '</div>
                    <div class="stat-label">plante câștigate</div>
                </div>
                <div class="stat-card">
                    <div class="stat-numar">#' . $data['pozitie'] . '</div>
                    <div class="stat-label">poziție clasament</div>
                </div>
            </div>';
        }

        // activitate recenta doar pentru utilizatori normali
        $activitate = '';
        if(!$isAdmin && !empty($data['activitate'])) {
            $activitate = '<div class="profil-sectiune"><h3 class="sectiune-titlu">Activitate recentă</h3>';
            foreach($data['activitate'] as $act) {
                $activitate .= '
                <div class="activitate-rand">
                    <a href="/Proiect-Tehnologii-Web/lectie.php?id=' . $act['id'] . '" class="activitate-lectie">
                        ' . htmlspecialchars($act['titlu']) . '
                    </a>
                    <span class="activitate-data">
                        ' . (new DateTime($act['data_ultima_actualizare']))->format('d/m/Y') . '
                    </span>
                </div>';
            }
            $activitate .= '</div>';
        }

        // progres pe categorii doar pentru utilizatori normali
        $progres = '';
        if(!$isAdmin && !empty($data['progres_categorii'])) {
            $progres = '<div class="profil-sectiune"><h3 class="sectiune-titlu">Progres pe categorii</h3>';
            foreach($data['progres_categorii'] as $cat) {
                $procent = $cat['total_lectii'] > 0 
                    ? round(($cat['lectii_completate'] / $cat['total_lectii']) * 100) 
                    : 0;
                $progres .= '
                <div class="categorie-progres">
                    <div class="categorie-info">
                        <span class="categorie-nume">' . htmlspecialchars($cat['nume']) . '</span>
                        <span class="categorie-cifre">' . $cat['lectii_completate'] . '/' . $cat['total_lectii'] . '</span>
                    </div>
                    <div class="progress-bar-container">
                        <div class="progress-bar" style="width: ' . $procent . '%"></div>
                    </div>
                </div>';
            }
            $progres .= '</div>';
        }

        // gradina disponibila pentru toti
        $butonGradina = '<a href="/Proiect-Tehnologii-Web/gradina.php" class="btn-actiune">Grădina mea</a>';

        // butoane specifice adminilor
        $butoaneAdmin = '';
        if($isAdmin) {
            $butoaneAdmin .= '<a href="/Proiect-Tehnologii-Web/create_lesson.php" class="btn-actiune">Panou de administrare</a>';
            $butoaneAdmin .= '<a href="/Proiect-Tehnologii-Web/drafts.php" class="btn-actiune">Drafturi</a>';
            // doar super adminul poate gestiona admini
            if($rank == 2) {
                $butoaneAdmin .= '<a href="/Proiect-Tehnologii-Web/admin.php" class="btn-actiune">Gestionare admini</a>';
            }
        }

        // mesaje eroare sau succes
        $mesaje = '';
        if($data['eroare']) {
            $mesaje .= '<div class="eroare">' . htmlspecialchars($data['eroare']) . '</div>';
        }
        if($data['succes']) {
            $mesaje .= '<div class="succes">' . htmlspecialchars($data['succes']) . '</div>';
        }

        $navUser = '<a href="/Proiect-Tehnologii-Web/profil.php">Contul meu: ' . htmlspecialchars($user['username']) . '</a>';

        $templateData = [
            'nav_user' => $navUser,
            'mesaje' => $mesaje,
            'poza' => $poza,
            'username' => htmlspecialchars($user['username']),
            'badge' => $isAdmin ? ($rank == 2 ? 'Super Admin' : 'Admin') : 'Utilizator',
            'buton_gradina' => $butonGradina,
            'butoane_admin' => $butoaneAdmin,
            'email' => htmlspecialchars($user['email']),
            'luna' => $data['luna'],
            'statistici' => $statistici,
            'activitate' => $activitate,
            'progres' => $progres,
            'username_val' => htmlspecialchars($user['username']),
            'email_val' => htmlspecialchars($user['email'])
        ];

        $templateFile = DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'profil.tpl';
        echo $this->renderTemplate($templateFile, $templateData);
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


