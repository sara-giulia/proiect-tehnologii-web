<?php

require_once __DIR__ . '/Controller.php';

class ListaLectiiController extends Controller {

    /*
        Doua moduri de utilizare:
        - 'renderPage' (default): randeaza HTML pentru /categorie/<slug>. Routerul seteaza $_GET['categorie'] si $_GET['slug'].
        - 'getJson': raspuns JSON cu datele categoriei + lectiile. Folosit de lista_lectii.js prin ApiController.
    */
    public function __construct($action = 'renderPage', $slug = null) {
        parent::__construct();

        if ($action === 'getJson') {
            $slug = $slug ?? ($_GET['slug'] ?? null); // fallback la $_GET daca apelantul nu a pasat slug-ul
            $this->getJson($slug);
            return;
        }

        // Pagina HTML necesita un id de categorie - in router e setat dupa lookup-ul slug -> id
        if(!isset($_GET['categorie'])) {
            header("Location: " . app_url('/'));
            exit();
        }

        $id_categorie = (int) $_GET['categorie'];
        $categorie = $this->model->getCategorie($id_categorie);

        // Categoria nu exista in BD (eventual url-uri manipulate manual) - redirect home
        if(!$categorie) {
            header("Location: " . app_url('/'));
            exit();
        }

        $slug = $_GET['slug'] ?? '';
        $auth = getAuthUser();
        // Pagina e publica (vizibila si vizitatorilor) - de aceea pasam null daca $auth lipseste
        $this->view->render($categorie, $slug, $auth ? $auth->username : null, $auth ? $auth->user_id : null);
    }

    // Endpoint JSON: cauta categoria dupa SLUG (nu id, ca in modul HTML) si intoarce datele + lectiile
    private function getJson($slug): void {
        if (!$slug) {
            http_response_code(400);
            echo json_encode(['success' => false, 'eroare' => 'Slug lipsă'], JSON_UNESCAPED_UNICODE);
            exit();
        }
        // Mapeaza slug -> id (modelul accepta doar id-uri); ar putea fi mutata in model pentru consistenta
        $row = DB::getRow("SELECT id FROM categorii WHERE slug = ?", [$slug]);
        if (!$row) {
            http_response_code(404);
            echo json_encode(['success' => false, 'eroare' => 'Categoria nu a fost găsită'], JSON_UNESCAPED_UNICODE);
            exit();
        }
        $id       = (int)$row['id'];
        $categorie = $this->model->getCategorie($id);
        $lectii    = $this->model->getLectii($id);
        // JSON_UNESCAPED_UNICODE = pastreaza diacriticele asa cum sunt (ș, ț, ă) in loc de ş etc.
        echo json_encode(['success' => true, 'data' => [
            'slug'           => $slug,
            'categorie'      => $categorie['categorie'] ?? '',
            'descriere'      => $categorie['descriere'] ?? '',
            'imagine_banner' => $categorie['imagine_banner'] ?? '',
            'lectii'         => $lectii,
        ]], JSON_UNESCAPED_UNICODE);
        exit();
    }
}
