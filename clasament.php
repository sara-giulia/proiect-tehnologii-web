<?php
    session_start();
    try {
        $conn = new PDO("mysql:host=localhost;dbname=gat;charset=utf8", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Eroare conexiune: " . $e->getMessage());
    }

    $stmt = $conn->query("SELECT u.username, un.puncte FROM utilizatori u
        JOIN utilizatori_normali un ON u.id = un.id_utilizator 
        ORDER BY un.puncte DESC");
    $rezultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clasament</title>
</head>
<body>
    <main>
        <h1>Clasament</h1>
        <table>
            <tr>
                <th>Poziție</th>
                <th>Username</th>
                <th>Puncte</th>
            </tr>
            <?php $pozitie = 1; foreach ($rezultat as $row): ?>
            <tr>
                <td><?= $pozitie++ ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= $row['puncte'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </main>
</body>
</html>