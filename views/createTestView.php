<?php
    class CreateTestView{
    public function __construct(){
        }

    
    private function buildJson($data){

        $intrebari = $data['intrebari'] ?? [];
        $optiuni = $data['optiuni'] ?? [];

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

    $testDataJson = [
        'question-field' => $questions,
        'timp_limita'    => $data['timp_limita'] ?? 0,
        'punctaj_minim'  => $data['punctaj_minim'] ?? '',
        'punctaj_maxim'  => $data['punctaj_maxim'] ?? '',
        'lectie'         => $data['lectie'],
        'premiu'         => $data['premiu'] ?? ''
        ];

        return $testDataJson;
    }


    public function sendJson($data){

        header('Content-Type: application/json');  //ii spune browserului sa interpreteze continutul ca un json
                                                //transforma efectiv date in format json
        echo json_encode($this->buildJson($data)); // trimite datele in formal json.
        exit();
    }

    public function sendApiJson($message){
        header('Content-Type: application/json');  //ii spune browserului sa interpreteze continutul ca un json
                                                //transforma efectiv date in format json
        echo json_encode($message); // trimite datele in formal json.
        exit();
    }

    public function renderTemplate($file, $data = []) {

        $content = file_get_contents($file);

        foreach ($data as $key => $value) {
            $content = str_replace("{{" . $key . "}}", $value, $content);
        }

        return $content;
    }
}