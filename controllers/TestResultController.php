<?php
class TestResultController extends Controller {
    private $userModel;
    private $user;

    /*
        Controller pentru randarea paginii cu rezultatul final obtinut din test
        Primeste id-ul attemptului ca parametru si se ocupa de randarea paginii cu rezultatul final obtinut de utilizator,
        atata timp cat ii apartine, sau sa trimita in format JSON datele asociate unui attempt.
    */

    public function __construct($attempt_id, $action=null) {
        parent::__construct();

        $this->userModel = new UserModel();

        if(!$this->userModel->verifyIfConnected()) {
            header("Location: " . app_url('/login'));
            exit();
        }

        $auth = getAuthUser();
        $this->user = (int)($auth->user_id ?? 0);

        if($action == "renderTemplate" || $action == null) {
            $this->renderTemplate($attempt_id);
        }
        if($action == "getResults"){
            $this->getTestResult($attempt_id);
        }
    }

    /*
        Construieste datele care vor fi utilizate pentru randare paginii cu rezultatul final.
        Daca rezultul nu exista sau apartine unui attempt in curs, se va returna null, care va fi interpretat in diferite moduri de
        metodele care se folosec de aceasta functie.

    */

    private function buildData($attempt_id){
        $result = $this->model->getResult($attempt_id, $this->user);

        if(!$result || $result['attempt_status'] !== 'FINALIZAT') {
            return null;
        }

        $passed = ($result['passed'] == 1);
        $prizePath  = $this->model->getPrizePath($attempt_id);
        $prizeDisplay = ($prizePath !== null && $passed) ? 'block' : 'none';

        $display_penalty = ($result['punctaj_final'] < $result['score'] && $passed) ? 'block' : 'none';

        
        return [
                'username'          => $this->userModel->getUsername($this->user),
                'lectie'            => $result['lectie'],
                'score'             => $result['score'],
                'punctaj_maxim'     => $result['punctaj_maxim'],
                'punctaj_minim'     => $result['punctaj_minim'],
                'mesaj'             => $passed ? 'Ai trecut testul.' : 'Nu ai trecut testul.',
                'result_class'      => $passed ? 'passed' : 'failed',
                'slug_lectie'       => $result['slug_lectie'],
                'display_prize'     => $prizeDisplay,
                'prize_path'        => app_url('/' . ($prizePath ?? '')),
                'display_penalty'   => $display_penalty,
                'punctaj_final'     => $result['punctaj_final'],
                'total_attempts'    => (new TestModel())->totalAttemptCount($result['id'], $this->user)
            ];
    }


    /*
         Randeaza pagina cu rezultatul final, atata timp cat attemptul apartine utilizatorului sau attemptul este final/existent.
         Altfel, este intors la pagina de start

    */
    private function renderTemplate($attempt_id){
        if(!$this->model->isAttemptOwner($attempt_id, $this->user)){
            header("Location: " . app_url('/'));
            exit();
        }
        $data = $this->buildData($attempt_id);
        if($data===null){
            header("Location: " . app_url('/'));
            exit();
        }
        echo $this->view->renderTemplate(__DIR__ . '/../templates/test_result.tpl', $data);
    }

    /*
         Returneaza datele legate de rezultatul final. Se va returna un mesaj de eroare corespunzator daca attemptul este inca in
         progres, inexistent sau nu apartine utilizatorului.
         
    */
    private function getTestResult($attempt_id){
        if(!$this->model->isAttemptOwner($attempt_id, $this->user)){
            $this->view->sendJson(['message' => 'Attempt-ul nu va apartine!'], 403);
        }
        $data = $this->buildData($attempt_id);
        if($data===null){
            $this->view->sendJson(['message' => 'Attempt nefinalizat sau inexitent!'], 400);
        }
        $this->view->sendJson($data);
    }
}
