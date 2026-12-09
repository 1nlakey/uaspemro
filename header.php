<?php
    require_once 'auth.php';
    require_once 'config/eksekusi.php';
?>
<header class="page-header d-flex align-items-center px-3 px-md-4 py-2 flex-shrink-0"
        style="min-height: 80px; background-color: var(--font-color); color: #fff;">
    <?php if(punyasidebar()): ?>
    <button class="btn text-white border-0 me-3 p-0 flex-shrink-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka menu">
        <i class="fa-solid fa-bars fs-3"></i>
    </button>
    <?php endif; ?>
    <h1 class="page-title m-0 fs-2 fs-md-1 fw-bold text-truncate">
        <?= htmlspecialchars(headertitle()[basename($_SERVER['PHP_SELF'])] ?? 'Dashboard') ?>
    </h1>
</header>