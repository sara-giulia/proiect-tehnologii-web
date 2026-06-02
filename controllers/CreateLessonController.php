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

        if($action === 'loadData') {
            $this->loadData();
        }
    }

    // verifica daca utilizatorul e admin
    private function requiresAdmin() {
        if(!$this->userModel->verifyIfAdmin()) {
            header("Location: /Proiect-Tehnologii-Web/");
            exit();
        }
        $auth = getAuthUser();
        $this->user_id = (int)($auth->user_id ?? 0);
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
        $eroare = '';
        $display_eroare = 'none';

        $campuri_salvate = null;

        // pregateste campurile salvate pentru JavaScript
        $campuriJson = json_encode(
            $campuri_salvate ?: array_map(function($c) {
                if($c['tip'] == 1) return ['tip' => 1, 'valoare' => $c['continut']];
                if($c['tip'] == 2) return ['tip' => 2, 'imagine_existenta' => $c['imagine'] ?? ''];
                if($c['tip'] == 3) return ['tip' => 3, 'valoare' => $c['sfat_practic']];
                if($c['tip'] == 4) {
                    $col = json_decode($c['continut'], true);
                    return ['tip' => 4,
                        'tip_stanga' => $col['tip_stanga'], 'tip_dreapta' => $col['tip_dreapta'],
                        'text_stanga' => $col['text_stanga'], 'text_dreapta' => $col['text_dreapta'],
                        'img_stanga' => $col['img_stanga'] ?? '', 'img_dreapta' => $col['img_dreapta'] ?? ''];
                }
            }, $this->campuri_editare)
        );

        $form_data = null;

        $id_selectat      = $form_data['tag']       ?? ($this->lectie_editata['id_categorie'] ?? 0);
        $dif_selectata    = $form_data['difficulty'] ?? ($this->lectie_editata['dificultate']  ?? 'Începător');

        $data = [
            'titlu_pagina' => $this->lectie_editata ? 'Editează lecția' : 'Creează o lecție nouă',
            'username' => $this->userModel->getUsername($this->user_id),
            'user_id'  => $this->user_id,
            'categorii' => array_map(fn($c) => [
                'id'       => $c['id'],
                'nume'     => $c['nume'],
                'selected' => $c['id'] == $id_selectat ? 'selected' : ''
            ], $categorii),
            'dificultate' => array_map(fn($opt) => [
                'valoare'  => $opt,
                'selected' => $opt === $dif_selectata ? 'selected' : ''
            ], ['Începător', 'Intermediar', 'Avansat']),
            'titlu_val'          => $form_data['title'] ?? ($this->lectie_editata['titlu'] ?? ''),
            'descriere_val'      => $form_data['descriere'] ?? ($this->lectie_editata['descriere'] ?? ''),
            'moment_propice_val' => $form_data['moment_propice'] ?? ($this->lectie_editata['moment_propice'] ?? ''),
            'campuri_json'       => $campuriJson,
            'eroare'             => $eroare,
            'display_eroare'     => $display_eroare,
            'action_url'         => $this->lectie_editata
                ? '/Proiect-Tehnologii-Web/create-lesson/' . $this->lectie_editata['id'] . '?action=storeData'
                : '/Proiect-Tehnologii-Web/create-lesson?action=storeData',
            'banner_existent' => $this->lectie_editata['imagine_banner'] ?? ''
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
            $this->view->sendJson(['success' => false, 'message' => $result['message']]);
            return;
        }

        try {
            $saved = $this->model->saveLectie($data, $this->user_id, $this->lectie_editata);
        } catch (Exception $e) {
            $this->view->sendJson(['success' => false, 'message' => 'Eroare DB: ' . $e->getMessage()]);
            return;
        }

        $this->view->sendJson([
            'success' => true,
            'slug'    => $saved['slug'] ?? null,
            'status'  => $data['status'],
            'editare' => !empty($this->lectie_editata)
        ]);
    }

    private function loadData() {
        http_response_code(404);
        echo json_encode(['error' => 'No data']);
        exit();
    }

    // preview Ajax pentru lectie
    private function previewLectie() {
        header('Content-Type: application/json');
        echo json_encode($_POST);
        exit();
    }
}
