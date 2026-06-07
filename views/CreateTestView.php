<?php

class CreateTestView extends View {

    /*
        Metoda ajutatoare pentru a construi raspunsul JSON care va fi trimis catre client, in urma unei cereri de
        previzualizare sau de incarcare a datelor.

    */

    private function buildJson($data) {
        $intrebari = $data['intrebari'] ?? [];
        $optiuni   = $data['optiuni'] ?? [];

        $questions = [];
        for ($index_intrebare = 0; $index_intrebare < count($intrebari); $index_intrebare++) {
            $options = [];
            for ($index_optiune = 0; $index_optiune < count($optiuni[$index_intrebare] ?? []); $index_optiune++) {
                $options[] = [
                    'id'              => $index_optiune,
                    'textul_optiunii' => $optiuni[$index_intrebare][$index_optiune] ?? '',
                    'este_corecta'    => isset($data['valoare_adevar'][$index_intrebare][$index_optiune]) ? 1 : 0
                ];
            }

            $questions[] = [
                'id'                => $index_intrebare,
                'textul_intrebarii' => $intrebari[$index_intrebare] ?? '',
                'imagine_asociata'  => $data['imagine_asociata'][$index_intrebare] ?? '',
                'alegeri_multiple'  => isset($data['alegeri'][$index_intrebare]) ? 1 : 0,
                'punctaj'           => $data['punctaj_intrebare'][$index_intrebare] ?? 0,
                'option-field'      => $options
            ];
        }

        return [
            'question-field' => $questions,
            'timp_limita'    => $data['timp_limita'] ?? 0,
            'punctaj_minim'  => $data['punctaj_minim'] ?? '',
            'punctaj_maxim'  => $data['punctaj_maxim'] ?? '',
            'lectie'         => $data['lectie'],
            'lectie_slug'    => $data['lectie_slug'] ?? '',
            'premiu'         => $data['premiu'] ?? ''
        ];
    }

    /*
        Metoda pentru a trimite un raspuns JSON catre client, in urma unei cereri de previzualizare sau de incarcare
        a datelor din formularul de creare a testului. Aceasta metoda va construi raspunsul JSON folosind metoda
        buildJson, care organizeaza datele intr-un format structurat, si apoi va trimite acest raspuns catre client,
        setand header-ul corespunzator

    */

    public function sendJson($data, $status=200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($this->buildJson($data));
        exit();
    }

    /*
        Metoda generica pentru un raspuns JSON, folosita pentru a trimite raspunsuri simple catre client,
        cum ar fi mesaje de succes sau eroare, fara a necesita o structura complexa a datelor. Aceasta metoda poate
        fi folosita pentru a transmite informatii
        
    */

    public function sendApiJson($message, $status=200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($message);
        exit();
    }
}
