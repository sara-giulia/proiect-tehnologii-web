<?php

require_once __DIR__ . '/Controller.php';

class CreateLessonController extends Controller {

    private $userModel;
    private $user_id;
    private $lectie_editata = null;
    private $campuri_editare = [];

    public function __construct($action) {
        parent::__construct();

        $this->userModel = new UserModel();

        // doar adminii pot crea lectii
        $this->requiresAdmin();

        if($action === 'renderTemplate') {
            $this->renderTemplate();
        }

        if($action === 'storeData') {
            $this->storeData();
        }

        if($action === 'preview') {
            $this->previewLectie();
        }
    }

    // verifica daca utilizatorul e admin
    private function requiresAdmin() {
        if(!$this->userModel->verifyIfAdmin()) {
            header("Location: /Proiect-Tehnologii-Web/index.php");
            exit();
        }
        $this->user_id = $_SESSION['user_id'];
    }

    // randeaza formularul de creare/editare
    private function renderTemplate() {
        // daca exista id in URL incarca lectia pentru editare
        if(isset($_GET['id'])) {
            $id_editare = (int) $_GET['id'];
            $this->lectie_editata = $this->model->getLectieEditata($id_editare, $this->user_id);
            if($this->lectie_editata) {
                $this->campuri_editare = $this->model->getCampuriEditare($id_editare);
            }
        }

        $categorii = $this->model->getCategorii();
        $eroare = $_SESSION['error_message'] ?? '';
        $display_eroare = $_SESSION['display_eroare'] ?? 'none';
        $_SESSION['error_message'] = '';
        $_SESSION['display_eroare'] = 'none';

        // pregateste campurile salvate pentru JavaScript
        $campuri_salvate = $_SESSION['campuri_salvate'] ?? null;
        unset($_SESSION['campuri_salvate']);

        $campuriJson = json_encode(
            $campuri_salvate ?: array_map(function($c) {
                if($c['tip'] == 1) return ['tip' => 1, 'valoare' => $c['continut']];
                if($c['tip'] == 2) return ['tip' => 2, 'imagine_existenta' => $c['imagine'] ?? ''];
                if($c['tip'] == 3) return ['tip' => 3, 'valoare' => $c['sfat_practic']];
                if($c['tip'] == 4) {
                    $col = json_decode($c['continut'], true);
                    return ['tip' => 4,
                        'tip_stanga' => $col['tip_stanga'], 'tip_dreapta' => $col['tip_dreapta'],
                        'text_stanga' => $col['text_stanga'], 'text_dreapta' => $col['text_dreapta']];
                }
            }, $this->campuri_editare)
        );

        $data = [
            'titlu_pagina' => $this->lectie_editata ? 'Editează lecția' : 'Creează o lecție nouă',
            'username' => htmlspecialchars($this->userModel->getUsername($this->user_id)),
            'categorii' => $this->view->buildCategoriiOptions($categorii, $this->lectie_editata['id_categorie'] ?? 0),
            'dificultate' => $this->view->buildDificultateOptions($this->lectie_editata['dificultate'] ?? 'Începător'),
            'titlu_val' => htmlspecialchars($this->lectie_editata['titlu'] ?? ''),
            'descriere_val' => htmlspecialchars($this->lectie_editata['descriere'] ?? ''),
            'moment_propice_val' => htmlspecialchars($this->lectie_editata['moment_propice'] ?? ''),
            'campuri_json' => $campuriJson,
            'eroare' => $eroare,
            'display_eroare' => $display_eroare
        ];

        echo $this->view->renderTemplate(__DIR__ . '/../templates/create_lesson.tpl', $data);
    }

    // salveaza lectia
    private function storeData() {
        if(isset($_GET['id'])) {
            $this->lectie_editata = $this->model->getLectieEditata((int)$_GET['id'], $this->user_id);
        }

        $data = $this->model->getLessonData();
        $result = $this->model->verifyLessonData($data);

        if(!$result['success']) {
            // salveaza campurile in sesiune ca sa le restauram
            $_SESSION['error_message'] = $result['message'];
            $_SESSION['display_eroare'] = 'inline';
            $_SESSION['campuri_salvate'] = $this->model->getCampuriSalvate($data['tipuri']);
            $redirect = isset($_GET['id']) ? 'create_lesson.php?id=' . $_GET['id'] : 'create_lesson.php';
            header("Location: /Proiect-Tehnologii-Web/" . $redirect);
            exit();
        }

        $lesson_id = $this->model->saveLectie($data, $this->user_id, $this->lectie_editata);

        // redirect dupa salvare
        if($this->lectie_editata || $data['status'] === 'draft') {
            header("Location: /Proiect-Tehnologii-Web/drafts.php");
        } else {
            header("Location: /Proiect-Tehnologii-Web/lectie.php?id=" . $lesson_id);
        }
        exit();
    }

    // preview Ajax pentru lectie
    private function previewLectie() {
        $this->view->sendJson($_POST);
    }
}


