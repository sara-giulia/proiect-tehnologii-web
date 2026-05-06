<?php
require_once  __DIR__ . "/Controller.php";

class CreateTestController extends Controller{
    private $userModel;
    private $user;

    private $error;
    private $success;
    private $display_succes;
    private $display_eroare;

    function __construct($action, $parameters){
        parent::__construct();

    $this->userModel = new UserModel();

    $this->requiresAdmin();

    $this->error   = $_SESSION['error_message'] ?? '';
    $this->success = $_SESSION['success_message'] ?? '';
    $this->display_succes = $_SESSION['display_success'] ?? 'none';
    $this->display_eroare = $_SESSION['display_eroare'] ?? 'none';
    $_SESSION['error_message']   = '';
    $_SESSION['success_message'] = '';
    $_SESSION['display_eroare'] = 'none';
    $_SESSION['display_success'] = 'none';
    
    if($action=="renderTemplate"){
        $this->renderTemplate();
    }

    if($action== "storeData"){
        
        $this->storeData();
        }

    }



    private function requiresAdmin(){
        if($this->userModel->verifyIfAdmin()==false){
            header("Location: index.php");
            exit();
        }
        $this->user = $_SESSION['user_id'];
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
            'eroare' =>  $this->error,
            'display_eroare' => $this->display_eroare,
            'succes' =>  $this->success,
            'display_succes' => $this->display_succes,
            'username' => htmlspecialchars($this->userModel->getUsername($this->user))
        ];

        echo $this->view->renderTemplate(__DIR__. "/../templates/create_test.tpl" ,$data);
    }


    private function storeData(){
        if($_SERVER['REQUEST_METHOD'] == "POST"){
            $lectie = $_POST['lectie'];
            $timp_limita = $_POST['timp_limita'];
            $punctaj_maxim = $_POST['punctaj_maxim'];
            $punctaj_minim = $_POST['punctaj_minim'];
        


            $intrebari = $_POST['intrebari'] ?? [];      
            $valoare_adevar = $_POST['valoare_adevar'] ?? [];
            $alegeri = $_POST['alegeri'] ?? [];
            $punctaj_intrebare = $_POST['punctaj_intrebare'] ?? [];

            $optiuni = $_POST['optiuni'] ?? [];

            

            $premiu = null;
            if(isset($_FILES['premiu']) && $_FILES['premiu']['error'] === 0 && $_FILES['premiu']['size'] > 0){
                // if ul verifica daca exista premiu, daca nu a fost eroare la upload si daca fisierul nu e gol
                $ext = strtolower(pathinfo($_FILES['premiu']['name'], PATHINFO_EXTENSION));  // ia extensia gen png si asa
                if(in_array($ext, ['jpg','jpeg','png','webp'])){ // daca e din astea pe care le acceptamn noi
                    $nume = uniqid() . '.' . $ext; // genereaza un numeunic.extensie
                    $premiu = 'images/premii/' . $nume;  // pune calea 
                    move_uploaded_file($_FILES['premiu']['tmp_name'], $premiu); // si muta fisierul in folder
             }
            }
            $imagini_salvate = [];
            for($i=0;$i<count($intrebari);$i++){

                if(!isset($_FILES['imagine_asociata']['error'][$i])){
                    $imagini_salvate[$i] = null;
                    continue;
                }

                $error = $_FILES['imagine_asociata']['error'][$i];
                $size = $_FILES['imagine_asociata']['size'][$i];
                if($error == 0 && $size >0){
                    $ext = strtolower(pathinfo($_FILES['imagine_asociata']['name'][$i], PATHINFO_EXTENSION));
                    if(in_array($ext, ['jpg','jpeg','png','webp'])){ // daca e din astea pe care le acceptamn noi
                        $nume = uniqid() . '.' . $ext; // genereaza un numeunic.extensie
                        $cale = 'images/teste/' . $nume;  // pune calea 
                        move_uploaded_file($_FILES['imagine_asociata']['tmp_name'][$i], $cale); // si muta fisierul in folder
                        $imagini_salvate[$i] = $cale;
                    }
                    else{ $imagini_salvate[$i] = null; }
                }
                else{
                    $imagini_salvate[$i] = null;
                }
            }



        $submitTest = $this->model->verifyTestData($timp_limita, $punctaj_maxim, $punctaj_minim, count($intrebari), $punctaj_intrebare, $optiuni, $lectie, $this->user, $alegeri, $valoare_adevar);
        if($submitTest['success'] == true){
            $this->model->createFullTest($lectie,
                                        $premiu,
                                        $timp_limita,
                                         $punctaj_minim,
                                          $punctaj_maxim,
                                           $intrebari,
                                            $valoare_adevar,
                                             $imagini_salvate,
                                              $alegeri,
                                              $punctaj_intrebare,
                                              $optiuni
                                              );
            $_SESSION['success_message'] = "Test creat cu succes";
            $_SESSION['display_success'] = "inline";
            header("Location: create_test2.php");
            exit();
        }
        else{
            $_SESSION['error_message'] = $submitTest['message'];
            $_SESSION['display_eroare'] = "inline";
            header("Location: create_test2.php");
            exit();
        }

    }
}



    
}