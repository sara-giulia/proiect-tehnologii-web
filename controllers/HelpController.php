<?php
require_once __DIR__ . '/Controller.php';

class HelpController extends Controller {
    public function __construct() {
        parent::__construct(); 

        $auth     = getAuthUser();
        $username = $auth ? $auth->username : null;
        $user_id  = $auth ? $auth->user_id  : null;

        // Admin-ii vad o sectiune in plus in help.tpl (instructiuni de administrare)
        $is_admin = false;
        if ($user_id) {
            $userModel = new UserModel();
            $is_admin  = $userModel->verifyIfAdmin();
        }

        $this->view->render($is_admin, $username, $user_id);
    }
}
