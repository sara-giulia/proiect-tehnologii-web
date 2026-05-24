<?php

class CreateTestView extends View {

    private function buildJson($data) {
        $intrebari = $data['intrebari'] ?? [];
        $optiuni   = $data['optiuni'] ?? [];

        $questions = [];
        for ($i = 0; $i < count($intrebari); $i++) {
            $options = [];
            for ($j = 0; $j < count($optiuni[$i] ?? []); $j++) {
                $options[] = [
                    'id'              => $j,
                    'textul_optiunii' => $optiuni[$i][$j] ?? '',
                    'este_corecta'    => isset($data['valoare_adevar'][$i][$j]) ? 1 : 0
                ];
            }

            $questions[] = [
                'id'                => $i,
                'textul_intrebarii' => $intrebari[$i] ?? '',
                'imagine_asociata'  => $data['imagine_asociata'][$i] ?? '',
                'alegeri_multiple'  => isset($data['alegeri'][$i]) ? 1 : 0,
                'punctaj'           => $data['punctaj_intrebare'][$i] ?? 0,
                'option-field'      => $options
            ];
        }

        return [
            'question-field' => $questions,
            'timp_limita'    => $data['timp_limita'] ?? 0,
            'punctaj_minim'  => $data['punctaj_minim'] ?? '',
            'punctaj_maxim'  => $data['punctaj_maxim'] ?? '',
            'lectie'         => $data['lectie'],
            'premiu'         => $data['premiu'] ?? ''
        ];
    }

    public function sendJson($data) {
        header('Content-Type: application/json');
        echo json_encode($this->buildJson($data));
        exit();
    }

    public function sendApiJson($message) {
        header('Content-Type: application/json');
        echo json_encode($message);
        exit();
    }
}
