<?php

class TestView{
    public function sendJson($data){
        header('Content-Type: application/json');  //ii spune browserului sa interpreteze continutul ca un json
                                                //transforma efectiv date in format json
        echo json_encode($data); // trimite datele in formal json.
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