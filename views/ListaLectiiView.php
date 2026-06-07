<?php

class ListaLectiiView extends View {

    public function render($categorie, $slug, $username, $user_id) {
        $data = [
            'titlu'    => $categorie['categorie'],
            'slug'     => $slug,
            'user_id'  => $user_id,
            'username' => $username ?? ''
        ];
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'lista_lectii.tpl', $data);
    }
}
