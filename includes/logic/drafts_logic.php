<?php
    require_once __DIR__ . '/../init.php';

    // doar adminii pot vedea drafturi
    if(!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $admin = DB::getRow("SELECT u.* FROM utilizatori u 
        JOIN admin a ON u.id = a.id_utilizator WHERE u.id = ?", 
        [$_SESSION['user_id']]);

    if(!$admin) {
        header("Location: index.php");
        exit();
    }

    // ia toate drafturile autorului curent
    $drafts = DB::getData("SELECT l.*, c.nume AS categorie FROM lectii l 
        JOIN categorii c ON l.id_categorie = c.id
        WHERE l.id_autor = ? AND l.status = 'draft'
        ORDER BY l.data_publicare DESC",  [$_SESSION['user_id']]);
?>