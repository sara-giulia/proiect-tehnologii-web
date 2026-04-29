<?php

class TestView{
    public function sendJson($data){
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
}