<?php
    require_once 'auth.php';

    if(!punyasidebar()) return;

    $menusidebar = menunavigasi();
?>
<div class="offcanvas offcanvas-start" style="width: 250px; border-right: 0.5px solid var(--font-color); background-color: var(--form-color);" id="sidebar" tabindex="-1">
    <div class="collapse collapse-horizontal show">
        <div class="offcanvas-header d-flex align-items-center justify-content-center" style="height: 130px; background-color: var(--form-color);">
            <img src="assets/logo.png" alt="Logo" class="me-2" style="height: 290px; width: 170px; padding-top: 80px;">
        </div>
        <div class="offcanvas-body" style="height: 830px;">
            <ul class="nav flex-column px-2 gap-2" style="padding-top: 50px;">
                <?php foreach($menusidebar as $halaman => [$ikon, $label]): ?>
                    <?php if(bolehakses($halaman)): ?>
                    <li class="nav-item color-input mb-3 rounded" style="border: 1px solid var(--font-color);">
                        <a class="nav-link color-font fw-bold fs-6" aria-current="page" href="<?= $halaman ?>">
                            <i class="fa-solid <?= $ikon ?> me-2 fs-6 color-button"></i><?= $label ?>
                        </a>
                    </li>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if(isset($_SESSION['user'])): ?>
                <li class="mb-3 px-1 color-font" style="position: relative; top: 300px; font-size: 18px;">
                    Login Sebagai<br>
                    <b><?= htmlspecialchars($_SESSION['user']['username']) ?></b>
                    (<?= htmlspecialchars($_SESSION['user']['role']) ?>)
                </li>
                <li class="nav-item color-input mb-3 rounded" style="border: 1px solid var(--font-color); position: relative; top: 280px;">
                    <a class="nav-link color-font" href="logout.php">
                        <i class="fa-solid fa-right-from-bracket me-2 fs-6 color-button"></i>Logout
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>