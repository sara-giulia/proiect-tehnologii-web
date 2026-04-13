<?php
$titlu = $_POST['title'] ?? '';
$descriere = $_POST['descriere'] ?? '';
$dificultate = $_POST['difficulty'] ?? '';
$tipuri = $_POST['numar_campuri'] ?? []; //retine tipurile fiecarui camp. 1 = paragraf 2 = imagini 3 = sfaturi
$optiuni = $_POST['optiuni'] ?? [];
$intrebari = $_POST['intrebari'] ?? [];

$p_idx = 0; //index optiuni
$s_idx = 0; //index sfaturi
$img_idx = 0; //index imagini
$col_idx = 0; // index 2 col
$moment_propice = $_POST['moment_propice'] ?? '';
?>

<div class="badges">
    <span class="badge-dificultate"><?= htmlspecialchars($dificultate) ?></span>
</div>

<h1><?= htmlspecialchars($titlu) ?></h1>
<p class="descriere"><?= htmlspecialchars($descriere) ?></p>

<?php $index = 0;
foreach ($tipuri as $type): ?>   

    <?php if ($type == 4): ?>
        <?php if($optiuni[$p_idx][$index]!==null && $optiuni[$p_idx][$index]!==''): ?>
        <p><?= nl2br(htmlspecialchars($optiuni[$p_idx][$index] ?? '')) ?></p>
        <?php else:?>
        <p>Paragraful <?=$p_idx+1?> </p>
        <?php endif; ?>
        <?php $p_idx++; ?>

    <?php elseif ($type == 2): ?>
        <?php $url = $_POST['img_preview_' . $img_idx] ?? ''; ?>
        <?php if ($url): ?>
            <img src="<?= htmlspecialchars($url) ?>" class="imagine-mijloc">
        <?php else: ?>
            <div class="imagine-placeholder">Imagine <?=$img_idx+1?></div>
        <?php endif; ?>
        <?php $img_idx++; ?>

    <?php elseif ($type == 3): ?>
        <div class="intrebare">
            <p class="titlu-intrebare">Intrebarea <?=$s_idx+1?></p>
            <p><?=(htmlspecialchars($intrebari[$s_idx] ?? '')) ?></p>
        </div>
        <?php $s_idx++; ?>

    <?php endif; ?>


<?php $index++;
endforeach; ?>

<?php if($moment_propice): ?>
    <div class="moment-propice">
        <p class="moment-titlu">Momentul propice</p>
        <p><?= htmlspecialchars($moment_propice) ?></p>
    </div>
<?php endif; ?>