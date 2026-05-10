<?php

class CreateLessonView {

    // randeaza template ul cu datele formularului
    public function renderTemplate($file, $data = []) {
        $content = file_get_contents($file);
        foreach($data as $key => $value) {
            $content = str_replace('{{' . $key . '}}', $value, $content);
        }
        return $content;
    }

    // trimite date ca JSON pentru preview Ajax
    public function sendJson($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }

    // construieste optiunile pentru select ul de categorii
    public function buildCategoriiOptions($categorii, $id_selectat = 0) {
        $options = '';
        foreach($categorii as $cat) {
            $selected = $cat['id'] == $id_selectat ? 'selected' : '';
            $options .= '<option value="' . $cat['id'] . '" ' . $selected . '>' . htmlspecialchars($cat['nume']) . '</option>';
        }
        return $options;
    }

    // construieste optiunile pentru select ul de dificultate
    public function buildDificultateOptions($selectata = 'Începător') {
        $optiuni = ['Începător', 'Intermediar', 'Avansat'];
        $html = '';
        foreach($optiuni as $opt) {
            $selected = $opt === $selectata ? 'selected' : '';
            $html .= '<option value="' . $opt . '" ' . $selected . '>' . $opt . '</option>';
        }
        return $html;
    }
}

