<?php

require_once __DIR__ . '/Controller.php';

class CreateLessonController extends Controller {

    private $userModel;
    private $user_id;
    private $lectie_editata = null;  // null cand cream una noua; setata cand editam una existenta
    private $campuri_editare = [];   // campurile lectiei la editare (gol cand cream noua)

    // $action vine din ?action=... sau din ApiController (storeData/preview)
    public function __construct($action) {
        parent::__construct();

        $this->userModel = new UserModel();

        // Admin gate (face si exit() daca nu trece) + populeaza $this->user_id
        $this->requiresAdmin();

        // switch (exclusiv) - inainte era cascada de if-uri care s-ar fi evaluat toate
        switch ($action) {
            case 'renderTemplate': $this->renderTemplate();  break;
            case 'storeData':      $this->storeData();       break;
            case 'preview':        $this->previewLectie();   break;
            default:
                http_response_code(400);
                echo json_encode(['error' => 'Actiune invalida']);
                exit();
        }
    }

    // Side effect: setam si $this->user_id aici (nu doar verificare)
    private function requiresAdmin() {
        if(!$this->userModel->verifyIfAdmin()) {
            header("Location: " . app_url('/'));
            exit();
        }
        $auth = getAuthUser();
        $this->user_id = (int)($auth->user_id ?? 0);
    }

    // Randeaza formularul; pre-populeaza campurile daca venim cu ?id=... pentru editare
    private function renderTemplate() {
        // getLectieEditata filtreaza pe id_autor -> admin vede doar lectiile proprii
        if(isset($_GET['id'])) {
            $id_editare = (int) $_GET['id'];
            $this->lectie_editata = $this->model->getLectieEditata($id_editare, $this->user_id);
            if($this->lectie_editata) {
                $this->campuri_editare = $this->model->getCampuriEditare($id_editare);
            }
        }

        $categorii = $this->model->getCategorii();

        // Serializam campurile pentru JS - editorul le re-construieste dinamic (tip 1/2/3/4)
        $campuriJson = json_encode(array_map(function($c) {
            if($c['tip'] == 1) return ['tip' => 1, 'valoare' => $c['continut']];
            if($c['tip'] == 2) return ['tip' => 2, 'imagine_existenta' => $c['imagine'] ?? ''];
            if($c['tip'] == 3) return ['tip' => 3, 'valoare' => $c['sfat_practic']];
            if($c['tip'] == 4) {
                // tip 4 = quiz cu 2 coloane (stanga/dreapta, fiecare text sau imagine). ?? [] = robust la JSON corupt.
                $col = json_decode($c['continut'] ?? '{}', true) ?? [];
                return ['tip' => 4,
                    'tip_stanga'  => $col['tip_stanga']  ?? 'text',
                    'tip_dreapta' => $col['tip_dreapta'] ?? 'text',
                    'text_stanga' => $col['text_stanga'] ?? '',
                    'text_dreapta'=> $col['text_dreapta']?? '',
                    'img_stanga'  => $col['img_stanga']  ?? '',
                    'img_dreapta' => $col['img_dreapta'] ?? ''];
            }
        }, $this->campuri_editare));

        $id_selectat   = $this->lectie_editata['id_categorie'] ?? 0;
        $dif_selectata = $this->lectie_editata['dificultate']  ?? 'Începător';

        $data = [
            'titlu_pagina' => $this->lectie_editata ? 'Editează lecția' : 'Creează o lecție nouă',
            'username' => $this->userModel->getUsername($this->user_id) ?? '',
            'user_id'  => $this->user_id,
            // Pre-marcam optiunea curenta in <select> ca sa apara selected la editare
            'categorii' => array_map(fn($c) => [
                'id'       => $c['id'],
                'nume'     => $c['nume'],
                'selected' => $c['id'] == $id_selectat ? 'selected' : ''
            ], $categorii),
            'dificultate' => array_map(fn($opt) => [
                'valoare'  => $opt,
                'selected' => $opt === $dif_selectata ? 'selected' : ''
            ], ['Începător', 'Intermediar', 'Avansat']),
            'titlu_val'          => $this->lectie_editata['titlu'] ?? '',
            'descriere_val'      => $this->lectie_editata['descriere'] ?? '',
            'moment_propice_val' => $this->lectie_editata['moment_propice'] ?? '',
            'campuri_json'       => $campuriJson,
            // Variabile fosile pt template (afiseaza un span gol). Le pastram ca cheile sa existe pt {{placeholders}}.
            'eroare'             => '',
            'display_eroare'     => 'none',
            // URL-ul de submit difera: cu /{id} pentru update, fara pentru insert
            'action_url'         => $this->lectie_editata
                ? app_url('/create-lesson/' . $this->lectie_editata['id'] . '?action=storeData')
                : app_url('/create-lesson?action=storeData'),
            'banner_existent' => $this->lectie_editata['imagine_banner'] ?? ''
        ];

        echo $this->view->renderTemplate(__DIR__ . '/../templates/create_lesson.tpl', $data);
    }

    // Endpoint AJAX: salveaza/actualizeaza lectia si raspunde JSON
    private function storeData() {
        // Ownership: ?id setat dar lectia NU e a admin-ului -> 403 (inainte facea silent INSERT, generand duplicate)
        if(isset($_GET['id'])) {
            $this->lectie_editata = $this->model->getLectieEditata((int)$_GET['id'], $this->user_id);
            if(!$this->lectie_editata) {
                http_response_code(403);
                $this->view->sendJson(['success' => false, 'message' => 'Nu poți edita o lecție care nu îți aparține']);
                return;
            }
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
            // Detaliile interne (table names, constraint names) raman in log, nu pleaca la client
            error_log('[CreateLessonController::storeData] ' . $e->getMessage());
            $this->view->sendJson(['success' => false, 'message' => 'Eroare la salvare. Încearcă din nou.']);
            return;
        }

        $this->view->sendJson([
            'success' => true,
            'slug'    => $saved['slug'] ?? null,
            'status'  => $data['status'],
            'editare' => !empty($this->lectie_editata)
        ]);
    }

    // Echo-back al body-ului POST pentru preview live in editor (clientul deseneaza preview-ul singur)
    private function previewLectie() {
        header('Content-Type: application/json');
        echo json_encode($_POST);
        exit();
    }
}
