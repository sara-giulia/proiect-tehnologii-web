<?php
    require_once __DIR__ . '/../init.php';

    if(!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    // toate lectiile publicate cu testul lor organizate pe categorii
    $plante = DB::getData("
        SELECT l.id, l.titlu, t.premiu, c.nume AS categorie,
        (SELECT g.id FROM gradina g 
        WHERE g.id_utilizator = ? AND g.id_lectie = l.id 
        LIMIT 1) AS castigat
        FROM lectii l
        JOIN teste t ON t.id_lectie = l.id
        JOIN categorii c ON l.id_categorie = c.id
        WHERE l.status = 'publicata' AND t.premiu IS NOT NULL AND t.premiu != ''
        ORDER BY c.nume, l.id
    ", [$_SESSION['user_id']]);

    // numara plantele castigate
    $total = count($plante);
    $castigate = count(array_filter($plante, fn($p) => $p['castigat']));

    // grupeaza pe categorii
    $pe_categorii = [];
    foreach($plante as $planta) {
        $pe_categorii[$planta['categorie']][] = $planta;
    }
?>