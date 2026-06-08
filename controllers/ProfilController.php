<?php

require_once __DIR__ . '/Controller.php';

// Controller pentru pagina /profil (HTML) si endpoint-ul GET /api/profil (JSON cu datele user-ului logat)
// Are doua moduri de operare, distinse prin parametrul $action din constructor:
//   - $action='renderPage' (default): randeaza pagina HTML cu profilul user-ului
//   - $action='getJson': intoarce JSON cu toate datele user-ului (apelat de ApiController in handleProfil)
class ProfilController extends Controller {

    // State intern populat de loadUser() — folosit de getJson() si renderProfil()
    private $user_id;   // ID-ul user-ului curent extras din JWT (cast int)
    private $user;      // array asociativ cu datele complete din BD (utilizatori + utilizatori_normali SAU admin)
    private $isAdmin;   // true daca user-ul are intrare in tabela 'admin', false altfel
    private $rank = 0;  // rangul admin-ului (1=Creator, 2=Admin, 3=Super Admin); 0 pentru useri normali

    // Instantiat doar pentru ramura renderPage (verifyIfConnected) — nu e nevoie de el la getJson (ApiController valideaza auth-ul singur)
    private $userModel;

    public function __construct($action = 'renderPage') {
        // Creeaza $this->model = ProfilModel + $this->view = ProfilView (vezi Controller::__construct)
        parent::__construct();

        // Ramura API: GET /api/profil — apelata din ApiController unde auth-ul a fost deja verificat prin requireAuth()
        // Deci aici NU mai verificam autentificarea, doar luam datele si raspundem JSON
        if ($action === 'getJson') {
            $auth = getAuthUser();
            $this->user_id = (int)($auth->user_id ?? 0); // ?? 0 = fallback teoretic, in practica requireAuth a garantat ca user e logat
            $this->loadUser();
            // Edge case: user sters din BD dar JWT inca valid -> loadUser pune $this->user = null
            // Raspundem 401 in loc sa crash-uim cu "access array offset on null"
            if (!$this->user) {
                http_response_code(401);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'eroare' => 'Utilizator inexistent']);
                exit();
            }
            $this->getJson();
            return; // OBLIGATORIU return — altfel ar continua cu randarea HTML
        }

        // Ramura HTML: GET /profil — afisare pagina, deci verificam autentificarea aici
        // ATENTIE: verifyIfConnected face singura header(Location:/login) + exit() daca nu e logat,
        // nu returneaza niciodata false. Deci if-ul si exit-ul de mai jos sunt defensive/unreachable —
        // pastrate pentru consistenta cu pattern-ul folosit in alte controllere.
        $this->userModel = new UserModel();
        if(!$this->userModel->verifyIfConnected()) {
            exit();
        }

        $auth = getAuthUser();
        $this->user_id = (int)($auth->user_id ?? 0);
        $this->loadUser();
        // Edge case: user sters din BD dar JWT inca valid -> stergem cookie-ul stale si trimitem la login
        // (altfel ProfilView crash-uieste accesand $user['username'] pe null)
        if (!$this->user) {
            clearAuthCookie();
            header("Location: " . app_url('/login'));
            exit();
        }
        $this->renderProfil();
    }

    // Raspuns JSON pentru GET /api/profil
    // Structura difera intre admin si user normal — admin-ul nu are puncte/lectii/clasament (nu participa)
    private function getJson(): void {
        if ($this->isAdmin) {
            // Admin: doar date de identitate + rang. Lipsesc deliberat puncte/clasament/activitate (admin-ul nu e "jucator")
            $data = [
                'id'          => $this->user_id,
                'username'    => $this->user['username'],
                'email'       => $this->user['email'],
                'poza_profil' => $this->user['poza_profil'] ?? null,
                'rol'         => 'admin',
                'rang'        => $this->rank,
                // 'luna' = perioada de inregistrare in format MM/YYYY (folosit in UI pentru "Membru din MM/YYYY")
                'luna'        => (new DateTime($this->user['data_inregistrare']))->format('m/Y')
            ];
        } else {
            // User normal: identitate + statistici de progres pentru afisat in dashboard
            $data = [
                'id'                 => $this->user_id,
                'username'           => $this->user['username'],
                'email'              => $this->user['email'],
                'poza_profil'        => $this->user['poza_profil'] ?? null,
                'rol'                => 'utilizator',
                // cast (int) defensiv — COUNT/SUM din MySQL pot veni ca string in functie de driver PDO
                'puncte'             => (int)$this->user['puncte'],
                'lectii_completate'  => (int)$this->model->getLectiiCompletate($this->user_id),
                'plante_castigate'   => (int)$this->model->getPlanteCastigate($this->user_id), // lectii finalizate la care testul are premiu
                'pozitie_clasament'  => (int)$this->model->getPozitie($this->user_id), // 1-based (1 = primul)
                'activitate_recenta' => $this->model->getActivitate($this->user_id), // ultimele 3 lectii finalizate
                'progres_categorii'  => $this->model->getProgresCategori($this->user_id), // X/Y completate per categorie
                'luna'               => (new DateTime($this->user['data_inregistrare']))->format('m/Y')
            ];
        }
        // JSON_UNESCAPED_UNICODE = nu escapa caractere romanesti (ă, î etc.) ca ş — raman literale
        echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);
        exit(); // OBLIGATORIU — altfel router/PHP poate emite output suplimentar dupa JSON
    }

    // Incarca datele user-ului si decide rolul (admin vs normal) printr-o singura strategie:
    //   incearca getAdmin → daca exista, e admin; daca nu, fallback la getNormalUser
    // Astfel evitam o cerere "isAdmin?" separata + cerere de date — totul intr-o tranzactie logica
    private function loadUser() {
        $admin = $this->model->getAdmin($this->user_id);
        if($admin) {
            // User-ul are intrare in tabela 'admin' → e admin (poate avea si rang)
            $this->user = $admin;
            $this->isAdmin = true;
            $this->rank = (int) $admin['rank'];
        } else {
            // Nu e in tabela 'admin' → user normal (joincu utilizatori_normali aduce 'puncte')
            $this->user = $this->model->getNormalUser($this->user_id);
            $this->isAdmin = false;
            $this->rank = 0;
        }
    }

    // Trimite datele spre view (HTML profil)
    // Doar 4 chei — restul (lectii completate, puncte etc.) sunt fetch-uite din JS prin /api/profil dupa incarcare
    private function renderProfil() {
        $this->view->render([
            'user'    => $this->user,
            'isAdmin' => $this->isAdmin,
            'rank'    => $this->rank,
            'user_id' => $this->user_id,
        ]);
    }
}
