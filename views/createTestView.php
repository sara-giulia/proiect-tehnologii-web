<?php
    class CreateTestView{
    public function __construct(){
        }

    public function renderTemplate($file, $data = []) {

        $content = file_get_contents($file);

        foreach ($data as $key => $value) {
            $content = str_replace("{{" . $key . "}}", $value, $content);
        }

        return $content;
    }
}