<?php
$titlu = $_POST['title'] ?? '';
$descriere = $_POST['descriere'] ?? '';
$dificultate = $_POST['difficulty'] ?? '';
$continut = $_POST['content'] ?? '';
$imagine_1 = $_POST['imagine_1_preview'] ?? '';
$text_1 = $_POST['text_1'] ?? '';
$sfat_practic = $_POST['sfat_practic'] ?? '';
$imagine_2 = $_POST['imagine_2_preview'] ?? '';
$text_2 = $_POST['text_2'] ?? '';
$imagine_3 = $_POST['imagine_3_preview'] ?? '';
$text_3 = $_POST['text_3'] ?? '';
$imagine_4 = $_POST['imagine_4_preview'] ?? '';
$text_4 = $_POST['text_4'] ?? '';
$moment_propice = $_POST['moment_propice'] ?? '';
?>

<div class="badges">
    <span class="badge-dificultate"><?= htmlspecialchars($dificultate) ?></span>
</div>

<h1><?= htmlspecialchars($titlu) ?></h1>
<p class="descriere"><?= htmlspecialchars($descriere) ?></p>
<p><?= htmlspecialchars($continut) ?></p>

<?php if($imagine_1): ?>
    <img src="<?= htmlspecialchars($imagine_1) ?>" alt="Imagine 1" style="width:100%;border-radius:8px;margin:12px 0;">
<?php endif; ?>

<?php if($text_1): ?>
    <p><?= htmlspecialchars($text_1) ?></p>
<?php endif; ?>

<?php if($sfat_practic): ?>
    <div class="sfat-practic">
        <p class="sfat-titlu">Sfat practic</p>
        <p><?= htmlspecialchars($sfat_practic) ?></p>
    </div>
<?php endif; ?>

<?php if($imagine_2 || $text_2): ?>
    <div class="sectiune-img-text">
        <?php if($imagine_2): ?>
            <img src="<?= htmlspecialchars($imagine_2) ?>" alt="Imagine 2">
        <?php endif; ?>
        <p><?= htmlspecialchars($text_2) ?></p>
    </div>
<?php endif; ?>

<?php if($imagine_3 || $text_3): ?>
    <div class="sectiune-text-img">
        <p><?= htmlspecialchars($text_3) ?></p>
        <?php if($imagine_3): ?>
            <img src="<?= htmlspecialchars($imagine_3) ?>" alt="Imagine 3">
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if($imagine_4 || $text_4): ?>
    <div class="sectiune-img-text">
        <?php if($imagine_4): ?>
            <img src="<?= htmlspecialchars($imagine_4) ?>" alt="Imagine 4">
        <?php endif; ?>
        <p><?= htmlspecialchars($text_4) ?></p>
    </div>
<?php endif; ?>

<?php if($moment_propice): ?>
    <div class="moment-propice">
        <p class="moment-titlu">Momentul propice</p>
        <p><?= htmlspecialchars($moment_propice) ?></p>
    </div>
<?php endif; ?>