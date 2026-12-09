<?php
    require_once 'auth.php';

    if(!punyasidebar()) return;

    $menusidebar = menunavigasi();
?>
<div class="offcanvas offcanvas-start app-sidebar" id="sidebar" tabindex="-1" aria-label="Menu navigasi">
    <div class="offcanvas-header justify-content-center position-relative py-3 flex-shrink-0" style="background-color: var(--form-color);">
        <img src="assets/logo.png" alt="Logo" class="img-fluid sidebar-logo">
        <button type="button" class="btn-close position-absolute top-0 end-0 m-2" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <ul class="nav flex-column px-2 gap-2 pt-3">
            <?php foreach($menusidebar as $halaman => [$ikon, $label]): ?>
                <?php if(bolehakses($halaman)): ?>
                <li class="nav-item color-input rounded" style="border: 1px solid var(--font-color);">
                    <a class="nav-link color-font fw-bold fs-6" href="<?= $halaman ?>">
                        <i class="fa-solid <?= $ikon ?> me-2 fs-6 color-button"></i><?= $label ?>
                    </a>
                </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>

        <?php if(isset($_SESSION['user'])): ?>
        <ul class="nav flex-column px-2 mt-auto pt-3">
            <li class="mb-3 px-1 color-font" style="font-size: 18px;">
                Login Sebagai<br>
                <b><?= htmlspecialchars($_SESSION['user']['username']) ?></b>
                (<?= htmlspecialchars($_SESSION['user']['role']) ?>)
            </li>
            <li class="nav-item color-input rounded" style="border: 1px solid var(--font-color);">
                <a class="nav-link color-font" href="logout.php">
                    <i class="fa-solid fa-right-from-bracket me-2 fs-6 color-button"></i>Logout
                </a>
            </li>
        </ul>
        <?php endif; ?>
    </div>
</div>