<?php

class ProfilView extends View {

    public function render($data) {
        $user    = $data['user'];
        $isAdmin = $data['isAdmin'];
        $rank    = $data['rank'];

        $templateData = [
            'username'       => $user['username'],
            'user_id'        => $data['user_id'],
            'poza_src'       => $user['poza_profil'] ?? '',
            'poza_initiala'  => strtoupper(substr($user['username'], 0, 1)),
            'badge'          => $isAdmin ? ([1 => 'Creator', 2 => 'Admin', 3 => 'Super Admin'][$rank] ?? 'Admin') : 'Utilizator',
            'username_val'   => $user['username'],
            'email_val'      => $user['email'],
            'is_admin'       => $isAdmin ? '1' : '',
            'is_super_admin' => ($isAdmin && $rank == 3) ? '1' : '',
        ];

        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'profil.tpl', $templateData);
    }
}
