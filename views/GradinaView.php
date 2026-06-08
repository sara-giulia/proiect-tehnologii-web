<?php

// View minimal pentru /gradina — randeaza doar scheletul HTML
// Continutul dinamic (lista de plante, statistici, progress bar) e fetch-uit din JS prin /api/gradina
// Singura responsabilitate aici: pasare user_id + username catre partials/nav.tpl (pentru meniul de top)
class GradinaView extends View {

    public function render($username, $user_id) {
        $data = [
            'user_id'  => $user_id,             // citit de nav.tpl prin {{#if user_id}} ca sa decida intre "Contul meu" si "Intra in cont"
            'username' => $username ?? ''       // afisat in nav ca "Contul meu: <username>"; ?? '' defensiv desi controller-ul deja garanteaza non-null
        ];
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'gradina.tpl', $data);
    }
}
