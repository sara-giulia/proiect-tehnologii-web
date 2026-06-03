<?php

class AdminPanelView extends View {

    public function sendJson($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }

    public function sendError($message, $status = 400) {
        $this->sendJson(['success' => false, 
                         'message' => $message],
                          $status);
    }

    public function sendSuccess($message, $data = []) {
        $this->sendJson(array_merge(
            ['success' => true, 'message' => $message],
            $data
        ));
    }
}
