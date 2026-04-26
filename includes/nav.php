<?php
    if(session_status() === PHP_SESSION_NONE) {
        session_start();
    }
?>
<nav>
    <a href="/Proiect-Tehnologii-Web/index.php">Gardening Tutor</a>
    <a href="/Proiect-Tehnologii-Web/index.php#categorii">Lecții</a>
    <a href="/Proiect-Tehnologii-Web/gradina.php">Grădina mea</a>
    <a href="/Proiect-Tehnologii-Web/clasament.php">Clasament</a>
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="/Proiect-Tehnologii-Web/profil.php">Contul meu: <?= htmlspecialchars($_SESSION['username']) ?></a>
    <?php else: ?>
        <a href="/Proiect-Tehnologii-Web/login.php">Intră în cont</a>
    <?php endif; ?>
</nav>