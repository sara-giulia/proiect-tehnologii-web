<?php

class TestResultView extends View {
    /*
        Metoda generica pentru un raspuns JSON, folosita pentru a trimite raspunsuri simple catre client,
        cum ar fi mesaje de succes sau eroare, fara a necesita o structura complexa a datelor. Aceasta metoda poate
        fi folosita pentru a transmite informatii
        
    */

    public function sendJson($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
}
