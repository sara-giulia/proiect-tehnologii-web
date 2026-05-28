<?php
class HelpView extends View {
    public function render($is_admin, $username, $user_id) {
        $data = [
            'is_admin' => $is_admin ? 'true' : 'false',
            'username' => $username ?? '',
            'user_id'  => $user_id  ?? '',
        ];
        echo $this->renderTemplate(DIRECTORY_SITE . SLASH . 'templates' . SLASH . 'help.tpl', $data);
    }
}
