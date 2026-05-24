<?php

class DraftsView extends View {

    public function render($username) {
        $data = ['username' => $username];
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'drafts.tpl', $data);
    }
}
