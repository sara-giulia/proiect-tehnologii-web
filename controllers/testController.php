<?php
require_once  __DIR__ . "/Controller.php";

class TestController extends Controller{
    function __construct($action, $parameters){
        parent::__construct();
    
    if($action=="renderTemplate"){
        $this->renderTemplate();
    }

    }

    private function buildOptions($lectii) {
        $options = '';
        foreach ($lectii as $lectie) {
            $options = $options . "<option value='{$lectie['id']}'>" . htmlspecialchars($lectie['titlu']) . "</option>";
        }
        return $options;
    }

    private function renderTemplate(){
        $lectii = $this->model->getLectii();
        $data = [
            'lectie' => $this->buildOptions($lectii),
            'navigation' => file_get_contents(__DIR__ . '/../includes/nav.php'),
            'logic' => file_get_contents(__DIR__ . '/../includes/logic/CreateTestLogic.php'),
            'eroare' => '<div class="eroare"><?= htmlspecialchars($eroare) ?></div>',
            'succes' => ''
        ];

        echo $this->view->renderTemplate(__DIR__. "/../templates/create_test.tpl" ,$data);
    }



    
}