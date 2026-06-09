<?php

class CreateLessonView extends View {

    // Raspuns JSON pt endpoint-urile AJAX (storeData, preview). Randarea HTML se face direct prin renderTemplate mostenit din View.
    public function sendJson($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
}
