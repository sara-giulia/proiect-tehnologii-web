<?php

require_once __DIR__ . '/Controller.php';

class ClasamentController extends Controller {

    public function __construct($action = 'renderTemplate') {
        parent::__construct();

        if($action === 'exportCSV')   { $this->exportCSV();  return; }
        if($action === 'exportJSON')  { $this->exportJSON(); return; }
        if($action === 'getJson')     { $this->getJson();    return; }

        $auth = getAuthUser();
        $this->view->render(
            $auth ? $auth->username : null,
            $auth ? $auth->user_id : null
        );
    }

    private function getJson(): void {
        $limit = min((int)($_GET['limit'] ?? 10), 50);
        echo json_encode(['success' => true, 'data' => $this->model->getRezultat($limit)], JSON_UNESCAPED_UNICODE);
        exit();
    }

    // export clasament ca CSV
    private function exportCSV() {
        $date = $this->model->getDateExport();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="clasament.csv"');

        $output = fopen('php://output', 'w');
        // header CSV
        fputcsv($output, ['Pozitie', 'Username', 'Puncte', 'Lectii completate']);

        $pozitie = 1;
        foreach($date as $row) {
            fputcsv($output, [$pozitie, $row['username'], $row['puncte'], $row['lectii_completate']]);
            $pozitie++;
        }

        fclose($output);
        exit();
    }

    // export clasament ca JSON
    private function exportJSON() {
        $date = $this->model->getDateExport();

        $pozitie = 1;
        $rezultat = [];
        foreach($date as $row) {
            $rezultat[] = [
                'pozitie' => $pozitie,
                'username' => $row['username'],
                'puncte' => $row['puncte'],
                'lectii_completate' => $row['lectii_completate']
            ];
            $pozitie++;
        }

        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="clasament.json"');
        echo json_encode($rezultat, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit();
    }
}

