<?php
    require_once __DIR__ . '/../init.php';

    if(!isset($_GET['id'])) {
        header("Location: index.php");
        exit();
    }

    $id = (int) $_GET['id'];

    // ia lectia cu categoria ei
    $lectie = DB::getRow("SELECT l.*, c.nume AS categorie, c.id AS id_categorie
        FROM lectii l JOIN categorii c ON l.id_categorie = c.id WHERE l.id = ?", [$id]);

    if(!$lectie || $lectie['status'] !== 'publicata') {
        header("Location: index.php");
        exit();
    }

    // ia campurile lectiei in ordine
    $campuri = DB::getData("SELECT * FROM campuri_lectie 
        WHERE id_lectie = ? ORDER BY ordine ASC", [$id]);
?>