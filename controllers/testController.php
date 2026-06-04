<?php

require_once  __DIR__ . "/Controller.php";

class TestController extends Controller{

    private $userModel;
    private $user;

    private $isAdmin=0;

    private $test_attempt;

    /*
        Controller pentru Test Engine-ul site-ului
        Primeste ca parametru actiunea primite din API sau ruta, si apeleaza functia corespunzatoare.
        Daca actiunea nu este valida, returneaza un mesaj de eroare.
    */

    function __construct($action, $id){
        parent::__construct();
    $this->userModel = new UserModel();
    $this->requireNormalUser();

    switch ($action){
        case "startTest":       $this->startTest($id);          break;
        case "renderTemplate":  $this->renderTemplate($id);     break;
        case "submitTest":      $this->submitTest($id);         break;

        default:
            $this->view->sendJson([
                'success' => false,
                'message' => 'Actiune invalida.'
            ], 405);
            break;
    }

}    

    /*
        Functia verifica daca clientul este autentificat. Se va tine cont daca utilizatorul este administrator.
        Daca utilizatorul nu este autentificat, este redirectionat inapoi la pagina principala.
    */

    private function requireNormalUser(){
        if($this->userModel->verifyIfNormalUser()==false){;
                if($this->userModel->verifyIfAdmin()==true){
                    $this->isAdmin = 1;
                }
                else{
                    header("Location: " . app_url('/'));
                    exit();
                }
        }
        $auth = getAuthUser();
        $this->user = (int)($auth->user_id ?? 0);
    }

    /*
        Functia verifica daca testul exista, lectia asociata testului este un draft sau daca utilizatorul a mai dat testul si l-a 
        trecut.

        Pentru testele asociate ciornelor, utilizatorii vor fi intorsi inapoi la pagina principa. In cazul testelor 
        la care acestia au trecut, vor fi intorsi catre catre pagina cu rezultatul obtinut.

    */

    private function verifyTest($test_id){
        if($this->model->isLessonDraft($test_id) && !$this->isAdmin){
            header("Location: " . app_url('/'));
            exit();
        }
        if(!$this->model->testExistsById($test_id)){
            header("Location: " . app_url('/'));
            exit();
        }
        if($this->model->userFirstTest($test_id, $this->user)==false){
            $attempt_id = $this->model->getCompletedAttemptId($test_id, $this->user);
            if($attempt_id) {
                header("Location: " . app_url('/test-result/' . $attempt_id));
            } else {
                header("Location: " . app_url('/'));
            }
            exit();
        }
        
    }

    /*
        Metoda folosita pentru a incepe un test attempt. Se preiau datele testului dar si ale utilizatorului si al
        attemptului inceput, sau, in anumite cazuri, continuat.

        Pentru administratori, timpul limita va fi nelimitat. Datele despre timpul limita al acestora va fi negativ
        pentru a fi interpretat de catre client ca fiind specific administratorilor. Acest lucru nu afecteaza logica
        de timer pentru utilizatorii normali, acestia fiind fortati sa incheie testul inainte de timpul prestabilit,
        indiferent de modificarile pe care le fac din frontend.

    */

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

    // Functie helper pentru a incepe un attempt.
    private function startAttempt($test_id){
        return $this->model->startAttempt($test_id, $this->user);
    }

    /* 
        Functie de randare a paginii. Va incepe attemptul si va trimite catre tpl date specifice pentru a fi randate
        in pagina si care sunt preluate din backend.

    */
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

    /*
        Se face submit la test, preluand informatiile despre attempt-ul actual la test si se preiau si datele trimise
        de frontend catre backend din json. 

        Se calculeaza scorul obtinut si eventual se actualizeaza progresul utilizatorului, daca acesta nu este 
        administrator. 

        Daca toate proceedele au loc cu success, utilizatorul este trimis catre o pagina cu informatiile despre
        rezultatul final obtinut

    */

    private function submitTest($test_attempt){
        date_default_timezone_set('Europe/Bucharest');
        $curent_time = date('Y-m-d H:i:s');

        $rawBody = file_get_contents("php://input");
        $body = json_decode($rawBody, true);

        $alegeri = $body['optiune_aleasa'] ?? null;

        if (!$this->model->verifyAttempt($test_attempt, $this->user)) {
            $this->view->sendJson([ 
                'success' => false
            ], 400);
        }

        $attemptData = $this->model->getTestAttemptData($test_attempt, $alegeri);
        $passingScore = $this->model->getPassingScore($test_attempt);
        $score = $this->model->computeScore($attemptData['groupedQuestions'], $attemptData['alegeri']);
        $success = true;
        if($this->isAdmin==0){
           $success = $this->model->computeResult($test_attempt, $passingScore, $score, $curent_time);
        }
        if($success){
            $this->view->sendJson([
                'success' => true,
                'redirect' => app_url('/test-result/' . $test_attempt),
                'totalScore' => $score
            ]);
        }
        else{
            $this->view->sendJson([ 
                'success' => false
            ], 400);;
        }
    }

}
