<?php

require_once __DIR__ . '/Controller.php';

// Controller pentru pagina /lectii (catalogul complet de lectii cu filtre client-side)
// Apelat din router.php la ruta 'lectii'
class ToateLectiiController extends Controller {

    // Toata logica e in constructor — pagina e statica, nu are actiuni multiple ($action din router)
    // Asa lucreaza si alte controllere "single-render" din proiect (IndexController, ClasamentController)
    public function __construct() {
        // parent::__construct() instantiaza automat $this->model = new ToateLectiiModel + $this->view = new ToateLectiiView
        // (vezi controllers/Controller.php — convention <Nume>Controller -> <Nume>Model + <Nume>View)
        parent::__construct();

        // Datele de autentificare vin din JWT (cookie 'gat_token' sau header Authorization)
        // ?? null garanteaza ca pentru guest avem null in loc de undefined property warning
        $auth     = getAuthUser();
        $user_id  = $auth->user_id  ?? null;
        $username = $auth->username ?? null;

        // Date pentru toata lumea (logat sau nu) — sidebar filtre + total disponibil
        $categorii  = $this->model->getCategoriiCuNumar();
        $total      = $this->model->getTotalLectii();

        // Progresul e personal — il calculam DOAR pentru user logat
        // Lasam $completate=null pentru guest ca view-ul sa stie ca nu trebuie afisat textul "Y/X completate"
        $completate = null;
        if ($user_id) {
            $completate = $this->model->getLectiiCompletate($user_id);
        }

        // View-ul randeaza template-ul toate_lectiile.tpl cu aceste 5 date
        // (username si user_id ajung in data-attributes pe DOM, sa stie JS-ul cine e logat)
        $this->view->render($categorii, $total, $completate, $username, $user_id);
    }
}
