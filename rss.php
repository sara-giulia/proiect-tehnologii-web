<?php
header("Content-Type: application/rss+xml; charset=UTF-8");

$conn = mysqli_connect("localhost", "root", "", "gat");
$rezultat = mysqli_query($conn, "SELECT username, puncte FROM utilizatori u
JOIN utilizatori_normali un ON u.id = un.id_utilizator ORDER BY puncte DESC LIMIT 10");

echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<rss version="2.0">';
echo '<channel>';
echo '<title>Clasament GaT - Gardening Tutor</title>';
echo '<link>http://localhost/Proiect-Tehnologii-Web/clasament.php</link>';
echo '<description>Top utilizatori GaT</description>';

$pozitie = 1;
while ($row = mysqli_fetch_assoc($rezultat)) {
    echo '<item>';
    echo '<title>' . $pozitie . '. ' . htmlspecialchars($row['username']) . ' - ' . $row['puncte'] . ' puncte</title>';
    echo '<description>Pozitia ' . $pozitie . ' in clasament</description>';
    echo '</item>';
    $pozitie++;
}

echo '</channel>';
echo '</rss>';
?>