<?php
    require_once 'auth.php';

    if(!punyasidebar()) return;

    $menusidebar = menunavigasi();
?>
<div class="sidebar-slot d-flex">
    <div class="d-flex" style="min-height: 100vh;">
        <div class="collapse collapse-horizontal show">
            <!-- Tambahkan border-right langsung di sini -->
            <nav class="sidebar h-100" style="width: 250px; border-right: 0.5px solid var(--font-color); background-color: var(--form-color);">
                
                <!-- Bagian atas sidebar (sejajar dengan header) -->
                <div class="d-flex align-items-center justify-content-center" style="height: 80px; background-color: var(--primary-color); border-bottom: 0.5px solid var(--font-color);">
                    <span class="navbar-brand fw-bold text-white m-0"></span>
                </div>

                <!-- List menu -->
                <ul class="nav flex-column px-3 py-4">
                    <?php foreach($menusidebar as $halaman => [$ikon, $label]): ?>
                        <?php if(bolehakses($halaman)): ?>
                        <li class="nav-item color-input mb-3 rounded" style="border: 1px solid var(--font-color);">
                            <a class="nav-link color-font" aria-current="page" href="<?= $halaman ?>">
                                <i class="fa-solid <?= $ikon ?> me-2 fs-6 color-button"></i><?= $label ?>
                            </a>
                        </li>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <?php if(isset($_SESSION['user'])): ?>
                    <li class="mb-3 px-1 small color-font">
                        Login Sebagai<br>
                        <b><?= htmlspecialchars($_SESSION['user']['username']) ?></b>
                        (<?= htmlspecialchars($_SESSION['user']['role']) ?>)
                    </li>
                    <li class="nav-item color-input mb-3 rounded" style="border: 1px solid var(--font-color);">
                        <a class="nav-link color-font" href="logout.php">
                            <i class="fa-solid fa-right-from-bracket me-2 fs-6 color-button"></i>Logout
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>

            </nav>
        </div>
    </div>
</div>