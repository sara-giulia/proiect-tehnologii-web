<?php

require_once __DIR__ . '/Controller.php';

class ListaLectiiController extends Controller {

    public function __construct($action = 'renderPage', $slug = null) {
        parent::__construct();

        if ($action === 'getJson') {
            $slug = $slug ?? ($_GET['slug'] ?? null);
            $this->getJson($slug);
            return;
        }

        if(!isset($_GET['categorie'])) {
            header("Location: /Proiect-Tehnologii-Web/");
            exit();
        }

        $id_categorie = (int) $_GET['categorie'];
        $categorie = $this->model->getCategorie($id_categorie);

        if(!$categorie) {
            header("Location: /Proiect-Tehnologii-Web/");
            exit();
        }

        $slug = $_GET['slug'] ?? '';
        $auth = getAuthUser();
        $this->view->render($categorie, $slug, $auth ? $auth->username : null, $auth ? $auth->user_id : null);
    }

    private function getJson($slug): void {
        if (!$slug) {
            http_response_code(400);
            echo json_encode(['success' => false, 'eroare' => 'Slug lipsă'], JSON_UNESCAPED_UNICODE);
            exit();
        }
        $row = DB::getRow("SELECT id FROM categorii WHERE slug = ?", [$slug]);
        if (!$row) {
            http_response_code(404);
            echo json_encode(['success' => false, 'eroare' => 'Categoria nu a fost găsită'], JSON_UNESCAPED_UNICODE);
            exit();
        }
        $id       = (int)$row['id'];
        $categorie = $this->model->getCategorie($id);
        $lectii    = $this->model->getLectii($id);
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
