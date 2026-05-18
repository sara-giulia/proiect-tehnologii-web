<?php

class AdminPanelView {

    public function renderTemplate($file, $data = []){
        $content = file_get_contents($file);
        foreach($data as $key => $value) {
            $content = str_replace('{{' . $key . '}}', $value, $content);
        }
        return $content;
    }

    public function sendJson($data, $status = 200){
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }

    public function sendError($message, $status = 400){
        $this->sendJson(['success' => false, 'message' => $message], $status);
    }

    public function sendSuccess($message, $data = []){
        $this->sendJson(array_merge(
            ['success' => true, 'message' => $message],
            $data
        ));
    }
}