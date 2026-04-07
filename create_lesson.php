<?php
    session_start();
    if(!isset($_SESSION['user_id'])) {
       header("Location: login.php");
       exit();
    }

    $conn = mysqli_connect("localhost", "root", "", "gat");

    $stmt = mysqli_prepare($conn, "SELECT u.* FROM utilizatori u
    JOIN admin a ON u.id = a.id_utilizator WHERE u.id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $rezultat = $stmt->get_result();
    $user = $rezultat->fetch_assoc();

    if(!$user) {
        header("Location: index.php");
        exit();
    }

    if($_SERVER['REQUEST_METHOD'] == "POST"){

        $titlu = $_POST['title'];
        $descriere = $_POST['descriere'];
        $dificultate = $_POST['difficulty'];
        $categorie = (int) $_POST['tag'];
        $continut = $_POST['content'];
        $submitLesson = true;

        if(empty($titlu)){
            echo '<span style="color: red;">Titlul nu poate fi gol!</span>';
            $submitLesson = false;
        }

        if(empty($continut)){
            echo '<span style="color: red;">Continutul lectiei nu poate fi gol!</span>';
            $submitLesson = false;
        }

        if(empty($categorie)){
            echo '<span style="color: red;">Va rugam sa selectati o categorie!</span>';
            $submitLesson = false;
        }

        if(empty($dificultate)){
            echo '<span style="color: red;">Va rugam sa selectati o dificultate!</span>';
            $submitLesson = false;
        }

        if($submitLesson) {
                $stmt = mysqli_prepare($conn, "INSERT INTO lectii (titlu, descriere, continut, dificultate ,id_categorie, id_autor)
                VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssii", $titlu, $descriere, $continut, $dificultate, $categorie, $_SESSION['user_id']);
                $stmt->execute();
                echo '<span style="color: lime;">Lectie creeata cu succes!</span>'; 
            }

        }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creează lecție</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/create_lesson.css">    

</head>
<body>
    <h1>Creează o lecție nouă</h1>
        <div class="createNewLesson">
        <form method="POST" autocomplete="off">
            <input type="text" name="title" placeholder="Titlu lectie" maxlength="128" required>
            <input type="text" name="descriere" placeholder="Descriere lectie">
            <label for="tag">Categorie</label>
            <select id="tag" name="tag">
                <?php
                $sql = mysqli_query($conn, "SELECT id, nume FROM categorii");
                while ($categorie = mysqli_fetch_assoc($sql)) {
                ?>
                <option value="<?= $categorie['id'] ?>"><?= $categorie['nume'] ?></option>
                <?php } ?>
            </select>

            <label for="difficulty">Dificultate</label>
            <select id="difficulty" name="difficulty">
                <option value="1">Începător</option>
                <option value="2">Intermediar</option>
                <option value="3">Avansat</option>
            </select>

            <textarea name="content" class="continutLectie" placeholder="Conținut lecție" required>
            </textarea>

        <button type="submit">Creează lecție</button>
        </form>
    </div>
</body>
</html>