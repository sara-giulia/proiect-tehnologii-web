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
    $col_idx = 0; // index 2 col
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
        <p><?= nl2br(htmlspecialchars($paragrafe[$p_idx] ?? '')) ?></p>
        <?php else:?>
        <p>Paragraful <?=$p_idx+1?> </p>
        <?php endif; ?>
        <?php $p_idx++; ?>

    <?php elseif ($type == 2): ?>
        <?php 
        $url = $_POST['img_preview_' . $img_idx] ?? '';
        if(empty($url)) {
            $existenta = $_POST['imagine_existenta_' . $img_idx] ?? '';
            if($existenta) $url = '/Proiect-Tehnologii-Web/' . $existenta;
        }
        ?>
        <?php if ($url): ?>
            <img src="<?= htmlspecialchars($url) ?>" class="imagine-mijloc">
        <?php else: ?>
            <div class="imagine-placeholder">Imagine <?=$img_idx+1?></div>
        <?php endif; ?>
        <?php $img_idx++; ?>

    <?php elseif ($type == 3): ?>
        <div class="sfat-practic">
            <p class="sfat-titlu">Sfat practic <?=$s_idx+1?></p>
            <p><?=(htmlspecialchars($sfaturi[$s_idx] ?? '')) ?></p>
        </div>
        <?php $s_idx++; ?>

    <?php elseif ($type == 4): ?>
        <?php
        $tip_stanga = $_POST['col_stanga_tip'][$col_idx] ?? 'text';
        $tip_dreapta = $_POST['col_dreapta_tip'][$col_idx] ?? 'text';
        $text_stanga = $_POST['col_stanga_text'][$col_idx] ?? '';
        $text_dreapta = $_POST['col_dreapta_text'][$col_idx] ?? '';
        $img_stanga = $_POST['col_stanga_imagine_preview_' . $col_idx] ?? '';
        $img_dreapta = $_POST['col_dreapta_imagine_preview_' . $col_idx] ?? '';
        ?>
        <div class="sectiune-2col-preview">
            <div class="coloana-preview">
                <?php if ($tip_stanga === 'text'): ?>
                    <p><?= $text_stanga ? nl2br(htmlspecialchars($text_stanga)) : '<span class="text-placeholder">Text stânga...</span>' ?></p>
                <?php else: ?>
                    <?php if ($img_stanga): ?>
                        <img src="<?= htmlspecialchars($img_stanga) ?>" class="imagine-lateral">
                    <?php else: ?>
                        <div class="imagine-placeholder">Imagine stânga</div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <div class="coloana-preview">
                <?php if ($tip_dreapta === 'text'): ?>
                    <p><?= $text_dreapta ? nl2br(htmlspecialchars($text_dreapta)) : '<span class="text-placeholder">Text dreapta...</span>' ?></p>
                <?php else: ?>
                    <?php if ($img_dreapta): ?>
                        <img src="<?= htmlspecialchars($img_dreapta) ?>" class="imagine-lateral">
                    <?php else: ?>
                        <div class="imagine-placeholder">Imagine dreapta</div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php $col_idx++; ?>

    <?php endif; ?>


<?php endforeach; ?>

<?php if($moment_propice): ?>
    <div class="moment-propice">
        <p class="moment-titlu">Momentul propice</p>
        <p><?= htmlspecialchars($moment_propice) ?></p>
    </div>
<?php endif; ?>