<?php

// View minimal pentru /clasament — randeaza doar scheletul HTML (tabelul gol)
// Datele propriu-zise (top 10 + pozitia user-ului) sunt fetch-uite din JS prin /api/clasament + /api/clasament/me
//
// IMPORTANT: spre deosebire de ProfilView/GradinaView, aceasta pagina e PUBLICA
// Guest-ii pot vizualiza clasamentul, deci $username/$user_id pot fi null in mod legitim
class ClasamentView extends View {

    public function render($username, $user_id) {
        $data = [
            'user_id'  => $user_id,             // citit de nav.tpl prin {{#if user_id}} (null = guest, arata "Intra in cont")
            // username are doua roluri:
            //   1. afisare in nav ca "Contul meu: <username>"
            //   2. data-attribute pe <table id="tabel-clasament"> citit de JS (clasament.js) ca sa marcheze randul user-ului curent
            'username' => $username ?? ''       // ?? '' pentru ca data-username="" e mai curat decat data-username="" la guest (string vid in HTML)
        ];

        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'clasament.tpl', $data);
    }
}
