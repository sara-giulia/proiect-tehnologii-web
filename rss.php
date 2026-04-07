<?php
    header("Content-Type: application/rss+xml; charset=UTF-8");

    try {
        $conn = new PDO("mysql:host=localhost;dbname=gat;charset=utf8", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Eroare conexiune: " . $e->getMessage());
    }

    $stmt = $conn->query("SELECT u.username, un.puncte FROM utilizatori u
        JOIN utilizatori_normali un ON u.id = un.id_utilizator 
        ORDER BY un.puncte DESC LIMIT 10");

    echo '<?xml version="1.0" encoding="UTF-8"?>';
    echo '<rss version="2.0">';
    echo '<channel>';
    echo '<title>Clasament GaT - Gardening Tutor</title>';
    echo '<link>http://localhost/Proiect-Tehnologii-Web/clasament.php</link>';
    echo '<description>Top utilizatori GaT</description>';

    $pozitie = 1;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<item>';
        echo '<title>' . $pozitie . '. ' . htmlspecialchars($row['username']) . ' - ' . $row['puncte'] . ' puncte</title>';
        echo '<description>Pozitia ' . $pozitie . ' in clasament</description>';
        echo '</item>';
        $pozitie++;
    }

    echo '</channel>';
    echo '</rss>';
?>