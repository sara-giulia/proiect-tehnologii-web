<?php

class TestView extends View {

    public function sendJson($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
}
