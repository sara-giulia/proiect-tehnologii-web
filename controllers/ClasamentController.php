<?php

require_once __DIR__ . '/Controller.php';

class ClasamentController extends Controller {

    // 5 actiuni: renderTemplate (HTML), getJson (top N), getJsonMe (pozitia user-ului logat), exportCSV / exportJSON
    public function __construct($action = 'renderTemplate') {
        parent::__construct();

        if($action === 'exportCSV')   { $this->exportCSV();  return; }
        if($action === 'exportJSON')  { $this->exportJSON(); return; }
        if($action === 'getJson')     { $this->getJson();    return; }
        if($action === 'getJsonMe')   { $this->getJsonMe();  return; }

        $auth = getAuthUser();
        $this->view->render(
            $auth ? $auth->username : null,
            $auth ? $auth->user_id : null
        );
    }

    private function getJson(): void {
        $limit = max(1, min((int)($_GET['limit'] ?? 10), 50)); // clamp intre 1 si 50, default 10
        echo json_encode(['success' => true, 'data' => $this->model->getRezultat($limit)], JSON_UNESCAPED_UNICODE);
        exit();
    }

    private function getJsonMe(): void {
        $auth = getAuthUser();
        if (!$auth) {
            http_response_code(401);
            echo json_encode(['success' => false, 'eroare' => 'Neautentificat'], JSON_UNESCAPED_UNICODE);
            exit();
        }
        $data = $this->model->getPozitieUtilizator($auth->user_id);
        echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);
        exit();
    }

    // pregateste datele pentru export: ia top 10 si adauga pozitia 1..N pe fiecare rand
    private function getDateClasament(): array {
        $rezultat = [];
        $pozitie  = 1;
        foreach($this->model->getRezultat(10) as $row) {
            $rezultat[] = [
                'username'          => $row['username'],
                'pozitie'           => $pozitie++,
                'puncte'            => $row['puncte'],
                'lectii_completate' => $row['lectii_completate'],
            ];
        }
        return $rezultat;
    }

    private function exportCSV(): void {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="clasament.csv"');

        $output = fopen('php://output', 'w'); // scriere directa in raspunsul HTTP, fara fisier temporar
        fputcsv($output, ['Username', 'Pozitie', 'Puncte', 'Lectii completate']);
        foreach($this->getDateClasament() as $row) {
            fputcsv($output, [$row['username'], $row['pozitie'], $row['puncte'], $row['lectii_completate']]);
        }
        fclose($output);
        exit();
    }

    private function exportJSON(): void {
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="clasament.json"');
        echo json_encode($this->getDateClasament(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit();
    }
}
