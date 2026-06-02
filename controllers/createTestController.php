<?php
require_once  __DIR__ . "/Controller.php";

class CreateTestController extends Controller{
    private $userModel;
    private $user;

    private $error;
    private $success;
    private $lessonId;
    private $display_succes;
    private $display_eroare;

    /*
        Controler pentru crearea unui test. Doar utilizatorii cu rol de admin pot accesa aceasta pagina.
        Primeste ca parametru actiunea primite din API sau ruta, si apeleaza functia corespunzatoare.
        Daca actiunea nu este valida, returneaza un mesaj de eroare.
        Daca utilizatorul nu este admin, redirectioneaza catre pagina principala.
        Daca pagina include si un id de lectie, atunci se va incarca doar acea lectie in optiuni, altfel se vor 
        incarca toate lectiile disponibile pentru utilizator.
    */

    function __construct($action, $parameters){
        parent::__construct();

    $this->userModel = new UserModel();

    $this->requiresAdmin();


    $this->error   = '';
    $this->success = '';
    $this->display_succes = 'none';
    $this->display_eroare = 'none';
    $this->lessonId = $_GET['id'] ?? null;

    switch ($action){
        case 'renderTemplate':      $this->renderTemplate();    break;
        case 'storeData':           $this->storeData();         break;
        case 'preview':             $this->previewTest();       break;
        case 'loadData':            $this->loadData();          break;

        default:
            $this->view->sendJson([
                'success' => false,
                'message' => 'Actiune invalida.'
            ]);
        break;
    }


}


    /*

        Verifica daca utilizatorul este admin. Daca nu este, redirectioneaza catre pagina principala.

    */

    private function requiresAdmin(){
        if($this->userModel->verifyIfAdmin()==false){
            header("Location: /Proiect-Tehnologii-Web/");
            exit();
        }
        $auth = getAuthUser();
        $this->user = (int)($auth->user_id ?? 0);
    }

    /*

        Functie pentru a construi optiunile de lectii. Daca se primeste un id de lectie valid, se va incarca doar 
        acea lectie, altfel se vor incarca toate lectiile disponibile pentru utilizator. Doar lectiile autorului
        pentru care nu exista deja un test asociat vor fi incarcate in optiuni.

    */

    private function buildOptions() {
        $lessonOptions = [];
        if($this->lessonId !== null){
            $lesson = $this->model->getLessonIfAuthor($this->lessonId, $this->user) ?? 0;
            if($lesson){
                $lessonOptions[] = [
                    'lectie_id' => $lesson['id'],
                    'titlu' => $lesson['titlu']
                ];
                return $lessonOptions;
            }
        }
        $lessonOptions = $this->model->buildLessonOptions();
        return $lessonOptions;
        
    }

    /*
        Functie pentru a incarca template-ul de creare test, cu datele necesare pentru afisare. Datele includ 
        optiunile de lectii, mesajele de eroare sau succes, si informatii despre utilizator.
        O pagina intial incarcata va avea toate campurile goale, iar mesajele de eroare sau succes vor fi ascunse.
        Acestea vor fi afisate doar dupa o actiune de submit a testului, in functie de rezultat.

    */

    private function renderTemplate(){
        $data = [
            'lectii' => $this->buildOptions(),
            'eroare' =>  $this->error,
            'display_eroare' => $this->display_eroare,
            'succes' =>  $this->success,
            'display_succes' => $this->display_succes,
            'username' => $this->userModel->getUsername($this->user),
            'user_id'  => $this->user,
            'punctaj_maxim' => '',
            'punctaj_minim' => '',
            'timp_limita' => ''
        ];

        echo $this->view->renderTemplate(__DIR__. "/../templates/create_test.tpl" ,$data);
    }

    /*

        Functie pentru a prelua datele de la formularul de creare test, a le verifica si a le salva in baza de date.
        Daca datele sunt valide, se va crea testul si se va returna un mesaj de succes. Daca datele sunt invalide,
        se va returna un mesaj de eroare cu detalii despre problema intampinata, care vor fi afisate utilizatorului.

    */


    private function storeData(){
        $data = $this->model->getTestData();
        $submitTest = $this->model->verifyTestData($data, $this->user);
        if($submitTest['success'] == true){
            $lectieSlug = (new LectieModel())->getLessonSlug($data['lectie']);
            $lectieStatus = (new LectieModel())->getLessonStatus($data['lectie']);
            $this->model->createFullTest($data);
            $this->view->sendApiJson([
                "success" => true,
                "redirect" => $lectieStatus == 'draft'
                                 ? "/Proiect-Tehnologii-Web/admin-panel#drafts"
                                 : "/Proiect-Tehnologii-Web/lectie/" . $lectieSlug
            ]);
        }
        else{
            $this->view->sendApiJson([
                "success" => false,
                "message" => $submitTest['message']
            ]);
        }
    }

    /*
        Functie pentru a prelua datele necesare pentru previzualizarea testului, pe baza datelor introduse in 
        formular. Aceste date vor fi returnate ca raspuns JSON, care va fi folosit pentru a afisa o previzualizare a
        testului in interfata utilizatorului, inainte de a-l salva definitiv.

    */

    private function previewTest(){
        $data = $this->model->getPreviewData();
        $this->view->sendJson($data);
    }

    /*
        Depecrated method. Inainte, metoda era folosita pentru a reincarca continutul paginii la fiecare submit,
        in caz ca aveau loc erori. Eventual s-a renuntat la acest mod de lucru, in favoarea unei abordari mai 
        flexibile, prin intermediul javascript-ului, care permite actualizarea dinamica a continutului paginii 
        fara a fi nevoie de reincarcari complete.

    */

    private function loadData(){
        $this->view->sendJson(['message' => 'No data']);
    }


}
