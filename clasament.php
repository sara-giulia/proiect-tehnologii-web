<?php
    session_start();
    $conn = mysqli_connect("localhost", "root", "", "gat");

    $rezultat = mysqli_query($conn, "SELECT username, puncte FROM utilizatori u
    JOIN utilizatori_normali un ON u.id = un.id_utilizator ORDER BY puncte DESC");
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
            <?php $pozitie = 1; while ($row = mysqli_fetch_assoc($rezultat)): ?>
            <tr>
                <td><?= $pozitie++ ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= $row['puncte'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </main>
</body>
</html>