<?php

class AdminPanelView extends View {

    // Functie Helper pentru a trimite JSON-uri catre pagina pentru a fi preluate de javascript prin fetch.
    public function sendJson($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }

    // Functie helper specific erorilor
    public function sendError($message, $status = 400) {
        $this->sendJson(['success' => false, 
                         'message' => $message],
                          $status);
    }

    // Functie helper specifica operatiilor realizate cu succes
    public function sendSuccess($message, $data = []) {
        $this->sendJson(array_merge(
            ['success' => true, 'message' => $message],
            $data
        ));
    }
}
