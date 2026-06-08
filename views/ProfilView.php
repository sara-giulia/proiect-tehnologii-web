<?php

// View pentru pagina /profil — randeaza scheletul HTML (date statice de identitate)
// Restul (statistici, activitate, progres categorii) sunt fetch-uite din JS prin /api/profil
class ProfilView extends View {

    public function render($data) {
        // Destructurare din payload-ul primit de la controller pentru claritate
        $user    = $data['user'];
        $isAdmin = $data['isAdmin'];
        $rank    = $data['rank'];

        $templateData = [
            'username'       => $user['username'],                                  // afisat sub avatar in coloana stanga
            'user_id'        => $data['user_id'],                                   // expus in DOM data-attribute pentru JS (cine e logat)
            'poza_src'       => $user['poza_profil'] ?? '',                         // path catre poza; gol -> template afiseaza placeholder cu initiala
            'poza_initiala'  => strtoupper(substr($user['username'], 0, 1)),        // prima litera din username, uppercase — fallback cand n-are poza
            // Badge sub avatar: admin-ii primesc eticheta in functie de rank, restul "Utilizator"
            // Array lookup inline: rank=1 -> Creator, 2 -> Admin, 3 -> Super Admin; ?? 'Admin' = fallback la valori neasteptate
            'badge'          => $isAdmin ? ([1 => 'Creator', 2 => 'Admin', 3 => 'Super Admin'][$rank] ?? 'Admin') : 'Utilizator',
            'username_val'   => $user['username'],                                  // pre-fill pentru input din formul de editare (separat de {{username}} pentru claritate semantica)
            'email_val'      => $user['email'],                                     // pre-fill pentru input email
            'is_admin'       => $isAdmin ? '1' : '',                                // flag string pentru {{#if is_admin}} din template — arata link "Panou admin"
        ];

        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'profil.tpl', $templateData);
    }
}
