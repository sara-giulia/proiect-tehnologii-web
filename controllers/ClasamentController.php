<?php

require_once __DIR__ . '/Controller.php';

// Controller pentru clasamentul utilizatorilor — pagina /clasament + endpoint-uri JSON + export CSV/JSON
//
// Cele 5 actiuni se decid prin $action din constructor:
//   - renderTemplate (default): randeaza pagina HTML; JS-ul aduce datele asincron
//   - getJson:    GET /api/clasament       -> top N utilizatori (limit clamp 1-50, default 10)
//   - getJsonMe:  GET /api/clasament/me    -> pozitia user-ului logat (cand nu apare in top N)
//   - exportCSV:  /clasament?action=exportCSV   -> download .csv cu top 10
//   - exportJSON: /clasament?action=exportJSON  -> download .json cu top 10
//
// Toate actiunile sunt PUBLICE (clasamentul nu necesita autentificare), cu o exceptie:
// getJsonMe cere auth pentru ca raporteaza date personale ale user-ului logat
class ClasamentController extends Controller {

    public function __construct($action = 'renderTemplate') {
        parent::__construct();

        // Routing intern dupa $action — fiecare ramura iese cu return (sau exit prin metode)
        // Daca niciuna nu prinde, cade in randarea HTML de la finalul constructorului
        if($action === 'exportCSV')   { $this->exportCSV();  return; }
        if($action === 'exportJSON')  { $this->exportJSON(); return; }
        if($action === 'getJson')     { $this->getJson();    return; }
        if($action === 'getJsonMe')   { $this->getJsonMe();  return; }

        // Ramura renderTemplate (default) — pagina HTML
        // /clasament e PUBLICA: guest poate vizualiza topul, dar nav.tpl arata "Intra in cont" in loc de "Contul meu"
        // De aceea pasam username/user_id ca null daca nu e logat (nu redirectionam la /login)
        $auth = getAuthUser();
        $this->view->render(
            $auth ? $auth->username : null,
            $auth ? $auth->user_id : null
        );
    }

    // GET /api/clasament — top N utilizatori
    // Acceptam parametru ?limit=N cu clamping defensive intre 1 si 50 (default 10)
    private function getJson(): void {
        $limit = max(1, min((int)($_GET['limit'] ?? 10), 50)); // clamp intre 1 si 50, default 10
        echo json_encode(['success' => true, 'data' => $this->model->getRezultat($limit)], JSON_UNESCAPED_UNICODE);
        exit(); // OBLIGATORIU — fara exit, router/PHP poate emite output dupa JSON
    }

    // GET /api/clasament/me — pozitia user-ului logat in clasamentul global
    // Folosit de clasament.js: daca user-ul curent nu apare in top 10, JS afiseaza un rand "pinned" jos cu pozitia lui reala
    // Edge case: admin nu apare in utilizatori_normali -> data: null; JS verifica defensiv inainte sa afiseze
    private function getJsonMe(): void {
        $auth = getAuthUser();
        if (!$auth) {
            // Singura actiune care cere auth — getJson/exporturile sunt publice
            http_response_code(401);
            echo json_encode(['success' => false, 'eroare' => 'Neautentificat'], JSON_UNESCAPED_UNICODE);
            exit();
        }
        $data = $this->model->getPozitieUtilizator($auth->user_id);
        echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);
        exit();
    }

    // Helper privat: pregateste top 10 cu pozitia adaugata pe fiecare rand
    // Folosit de AMBELE exporturi (CSV + JSON) — DRY ca formatul de export sa fie consistent
    private function getDateClasament(): array {
        $rezultat = [];
        $pozitie  = 1;
        // Hardcoded 10 — exporturile contin top 10 fix, neconfigurabil prin URL
        foreach($this->model->getRezultat(10) as $row) {
            $rezultat[] = [
                'username'          => $row['username'],
                'pozitie'           => $pozitie++, // post-increment: prima linie primeste 1, apoi $pozitie devine 2 etc.
                'puncte'            => $row['puncte'],
                'lectii_completate' => $row['lectii_completate'],
            ];
        }
        return $rezultat;
    }

    // Export CSV — download direct, fara fisier temporar pe disk
    private function exportCSV(): void {
        // Header-ele forteaza browser-ul sa descarce in loc sa afiseze inline
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="clasament.csv"');

        $output = fopen('php://output', 'w'); // scriere directa in raspunsul HTTP, fara fisier temporar
        // fputcsv adauga automat ghilimele si escape-uri pentru valori cu virgula/ghilimele/newline (vezi RFC 4180)
        // Atentie: delimitator default = "," — pe Excel cu locale RO, ar putea fi nevoie de ";" (alta poveste)
        fputcsv($output, ['Username', 'Pozitie', 'Puncte', 'Lectii completate']);
        foreach($this->getDateClasament() as $row) {
            fputcsv($output, [$row['username'], $row['pozitie'], $row['puncte'], $row['lectii_completate']]);
        }
        fclose($output);
        exit();
    }

    // Export JSON — download cu pretty print pentru lizibilitate manuala
    private function exportJSON(): void {
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="clasament.json"');
        // JSON_PRETTY_PRINT = indentare cu spatii (vizibil pentru om); JSON_UNESCAPED_UNICODE = pastreaza diacriticele
        echo json_encode($this->getDateClasament(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit();
    }
}
