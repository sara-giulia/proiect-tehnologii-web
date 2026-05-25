<?php

class DraftsView extends View {

    public function render($username, $user_id) {
        $data = ['username' => $username, 'user_id' => $user_id];
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'drafts.tpl', $data);
    }
}
