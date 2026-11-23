<?php
    require_once 'auth.php';

    // Hanya untuk role tanpa sidebar (Kasir, Barista)
    if(!isset($_SESSION['user']) || punyasidebar()) return;

    $halamansaatini = basename($_SERVER['SCRIPT_NAME']);
?>
<div class="ms-auto d-flex align-items-center gap-2">
    <span class="small me-2">
        <b><?= htmlspecialchars($_SESSION['user']['username']) ?></b>
        (<?= htmlspecialchars($_SESSION['user']['role']) ?>)
    </span>
    <?php foreach(menunavigasi() as $halaman => [$ikon, $label]): ?>
        <?php if($halaman !== $halamansaatini && bolehakses($halaman)): ?>
            <a href="<?= $halaman ?>" class="btn btn-sm btn-light">
                <i class="fa-solid <?= $ikon ?> me-1"></i><?= $label ?>
            </a>
        <?php endif; ?>
    <?php endforeach; ?>
    <a href="logout.php" class="btn btn-sm btn-light">
        <i class="fa-solid fa-right-from-bracket me-1"></i>Logout
    </a>
</div>