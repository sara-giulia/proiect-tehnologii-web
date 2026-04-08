<?php
$titlu = $_POST['title'] ?? '';
$descriere = $_POST['descriere'] ?? '';
$dificultate = $_POST['difficulty'] ?? '';
$tipuri = $_POST['numar_campuri'] ?? []; //retine tipurile fiecarui camp. 1 = paragraf 2 = imagini 3 = sfaturi
$paragrafe = $_POST['paragrafe'] ?? [];
$sfaturi = $_POST['sfaturi'] ?? [];

$p_idx = 0; //index paragrafe
$s_idx = 0; //index sfaturi
$img_idx = 0; //index imagini
$moment_propice = $_POST['moment_propice'] ?? '';
?>

<div class="badges">
    <span class="badge-dificultate"><?= htmlspecialchars($dificultate) ?></span>
</div>

<h1><?= htmlspecialchars($titlu) ?></h1>
<p class="descriere"><?= htmlspecialchars($descriere) ?></p>

<?php foreach ($tipuri as $type): ?>   

    <?php if ($type == 1): ?>
        <?php if($paragrafe[$p_idx]!==null && $paragrafe[$p_idx]!==''): ?>
        <p><?= htmlspecialchars($paragrafe[$p_idx] ?? '') ?></p>
        <?php else:?>
        <p>Paragraful <?=$p_idx+1?> </p>
        <?php endif; ?>
        <?php $p_idx++; ?>

    <?php elseif ($type == 2): ?>
        <?php $url = $_POST['img_preview_' . $img_idx] ?? ''; ?>
        <?php if ($url): ?>
            <img src="<?= htmlspecialchars($url) ?>" style="width:100%;border-radius:8px;margin:12px 0;">
        <?php else: ?>
            <div style="background:#eee;padding:20px;text-align:center;border-radius:8px;">Imagine <?=$img_idx+1?></div>
        <?php endif; ?>
        <?php $img_idx++; ?>

    <?php elseif ($type == 3): ?>
        <div class="sfat-practic">
            <p class="sfat-titlu">Sfat practic <?=$s_idx+1?></p>
            <p><?=(htmlspecialchars($sfaturi[$s_idx] ?? '')) ?></p>
        </div>
        <?php $s_idx++; ?>

    <?php endif; ?>

<?php endforeach; ?>

<?php if($moment_propice): ?>
    <div class="moment-propice">
        <p class="moment-titlu">Momentul propice</p>
        <p><?= htmlspecialchars($moment_propice) ?></p>
    </div>
<?php endif; ?>