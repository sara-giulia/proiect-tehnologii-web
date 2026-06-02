<?php

require_once  __DIR__ . "/Controller.php";

class TestController extends Controller{

    private $userModel;
    private $user;

    private $isAdmin=0;

    private $test_attempt;

    function __construct($action, $id){
        parent::__construct();
    $this->userModel = new UserModel();
    $this->requireNormalUser();

    switch ($action){
        case "startTest":       $this->startTest($id);      break;
        case "renderTemplate":  $this->renderTemplate($id); break;
        case "submitTest":   
            $attemptId = $_REQUEST['id'] ?? $id;   
            $this->submitTest($attemptId);     
            break;

        default:
            $this->view->sendJson([
                'success' => false,
                'message' => 'Actiune invalida.'
            ]);
            break;
    }

}

    private function requireNormalUser(){
        if($this->userModel->verifyIfNormalUser()==false){
                //echo 'NU SUNT UTILIZATOR NORMAL!' . '<br>';
                if($this->userModel->verifyIfAdmin()==true){
                    $this->isAdmin = 1;
                    //echo 'SUNT ADMIN!' . '<br>';
                }
                else{
                    header("Location: /Proiect-Tehnologii-Web/");
                    exit();
                }
        }
        $auth = getAuthUser();
        $this->user = (int)($auth->user_id ?? 0);
    }

    private function verifyTest($test_id){
        if($this->model->isLessonDraft($test_id) && !$this->isAdmin){
            header("Location: /Proiect-Tehnologii-Web/");
            exit();
        }
        if($this->model->userFirstTest($test_id, $this->user)==false){
            $attempt_id = $this->model->getCompletedAttemptId($test_id, $this->user);
            if($attempt_id) {
                header("Location: /Proiect-Tehnologii-Web/test-result/" . $attempt_id);
            } else {
                header("Location: /Proiect-Tehnologii-Web/");
            }
            exit();
        }
    }

    private function startTest($test_id){
        $this->verifyTest($test_id);
        $data = $this->model->getTestData($test_id);
        $this->test_attempt = $this->startAttempt($test_id);
        $data['test_attempt'] = $this->test_attempt;
        $data['time_of_start'] = $this->model->getTestStart($this->test_attempt);
        if($this->isAdmin){
            $data['timp_limita'] = -1;
        }
        $this->view->sendJson($data);

    }

    private function startAttempt($test_id){
        return $this->model->startAttempt($test_id, $this->user);
    }

    private function renderTemplate($test_id){
        $this->verifyTest($test_id);
        $this->test_attempt = $this->startAttempt($test_id);

        $data = [
            'titlu_lectie' => $this->model->getTestLesson($test_id)['titlu'],
            'timp_total' => $this->model->getTestData($test_id)['timp_limita'],
            'id_test' => $test_id,
            'test_attempt' => $this->test_attempt,
            'username' => $this->userModel->getUsername($this->user),
            'user_id'  => $this->user,
        ];

        echo $this->view->renderTemplate(__DIR__. "/../templates/test.tpl" ,$data);
    }

    private function submitTest($test_attempt){
        date_default_timezone_set('Europe/Bucharest');
        $curent_time = date('Y-m-d H:i:s');

        $rawBody = file_get_contents("php://input");
        $body = json_decode($rawBody, true);

        $alegeri = $body['optiune_aleasa'] ?? null;

        if (!$this->model->verifyAttempt($test_attempt, $this->user)) {
            $this->view->sendJson([ 
                'success' => false
            ]);
        }

        $attemptData = $this->model->getTestAttemptData($test_attempt, $alegeri);
        $passingScore = $this->model->getPassingScore($test_attempt);
        //echo '<br> Scorul de trecere este : '. $passingScore . '<br>';
        $score = $this->model->computeScore($attemptData['groupedQuestions'], $attemptData['alegeri']);
        //echo 'submitted! ' . $test_attempt;
        $success = true;
        if($this->isAdmin==0){
           $success = $this->model->computeResult($test_attempt, $passingScore, $score, $curent_time);
        }
        if($success){
            $this->view->sendJson([
                'success' => true,
                'redirect' => '/Proiect-Tehnologii-Web/test-result/' . $test_attempt,
                'totalScore' => $score
            ]);
        }
        else{
            $this->view->sendJson([ 
                'success' => false
            ]);;
        }
    }

}
