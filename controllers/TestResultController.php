<?php
class TestResultController extends Controller {
    private $userModel;
    private $user;

    public function __construct($attempt_id, $action=null) {
        parent::__construct();

        $this->userModel = new UserModel();

        if(!$this->userModel->verifyIfConnected()) {
            header("Location: /Proiect-Tehnologii-Web/login");
            exit();
        }

        $auth = getAuthUser();
        $this->user = (int)($auth->user_id ?? 0);

        if($action == "renderTemplate" || $action == null) {
            $this->renderTemplate($attempt_id);
        }
    }

    private function renderTemplate($attempt_id){
        $result = $this->model->getResult($attempt_id, $this->user);
        $passed = ($result['passed'] == 1);
        $prizePath  = $this->model->getPrizePath($attempt_id);
        $prizeDisplay = ($prizePath !== null && $passed) ? 'block' : 'none';

        if(!$result || $result['attempt_status'] !== 'FINALIZAT') {
            header("Location: /Proiect-Tehnologii-Web/");
            exit();
        }

        $display_penalty = ($result['punctaj_final'] < $result['score'] && $passed) ? 'block' : 'none';

        
        $data = [
            'username'          => $this->userModel->getUsername($this->user),
            'lectie'            => $result['lectie'],
            'score'             => $result['score'],
            'punctaj_maxim'     => $result['punctaj_maxim'],
            'punctaj_minim'     => $result['punctaj_minim'],
            'mesaj'             => $passed ? 'Ai trecut testul.' : 'Nu ai trecut testul.',
            'result_class'      => $passed ? 'passed' : 'failed',
            'slug_lectie'       => $result['slug_lectie'],
            'display_prize'     => $prizeDisplay,
            'prize_path'        => '/Proiect-Tehnologii-Web/' . '/' . ($prizePath ?? ''),
            'display_penalty'   => $display_penalty,
            'punctaj_final'     => $result['punctaj_final'],
            'total_attempts'    => (new TestModel())->totalAttemptCount($result['id'], $this->user)
        ];

        echo $this->view->renderTemplate(__DIR__ . '/../templates/test_result.tpl', $data);
    }
}
