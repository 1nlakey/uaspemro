<?php
    require_once 'auth.php';
    wajibakses('incoming-order.php');
    include 'config/eksekusi.php';

    if($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'selesai') {
        $idOrder = (int)($_POST['id_order'] ?? 0);
        $noOrder = str_pad($idOrder, 3, '0', STR_PAD_LEFT);

        if($idOrder > 0 && selesaikanorder($idOrder)) {
            $_SESSION['flash'] = ['success', 'Pesanan No ' . $noOrder . ' ditandai selesai.'];
        } else {
            $_SESSION['flash'] = ['danger', 'Pesanan No ' . $noOrder . ' gagal diperbarui. Mungkin sudah selesai, coba muat ulang halaman.'];
        }

        header("Location: incoming-order.php");
        exit;
    }

    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    $orders = getorders('Diproses');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="15">
    <title>Incoming Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="color-bg">

    <div class="d-flex">
        <?php include "sidebar.php"; ?>

        <div class="flex-grow-1" style="min-width: 0;">

            <header class="page-header d-flex align-items-center px-4" style="background-color: var(--font-color); color: var(--primary-color); height: 80px;">
                <h1 class="page-title m-2 fs-2">Incoming Orders</h1>
                <!-- <?php include 'header-actions.php'; ?> -->
            </header>

            <?php if($flash): ?>
                <div class="alert alert-<?= htmlspecialchars($flash[0]) ?> mx-4 mt-4 mb-0 fw-semibold" role="alert">
                    <?= htmlspecialchars($flash[1]) ?>
                </div>
            <?php endif; ?>

            <div class="container-fluid py-4 px-4">

                <?php if(empty($orders)): ?>
                    <div class="text-center py-5 color-font">
                        <i class="fa-solid fa-mug-hot fs-1 mb-3 d-block"></i>
                        <p class="fw-bold mb-0">Belum ada pesanan masuk</p>
                        <small>Halaman ini diperbarui otomatis setiap 15 detik.</small>
                    </div>
                <?php else: ?>
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4">

                    <?php foreach($orders as $o): ?>
                    <div class="col">
                        <div class="card shadow-sm order-card h-100 rounded-4 overflow-hidden">
                            <div class="card-header d-flex justify-content-between align-items-start order-header">
                                <div>
                                    <small>No. Pesanan</small>
                                    <p class="fw-bold m-0"><?= str_pad($o['id_order'], 3, '0', STR_PAD_LEFT) ?></p>
                                </div>
                                <small><?= date('H:i', strtotime($o['created_at'])) ?></small>
                            </div>

                            <div class="card-body d-flex flex-column">
                                <div class="mb-3">
                                    <p class="fw-bold"><?= htmlspecialchars($o['nama_customer']) ?></p>
                                    <span class="badge order-tag">MEJA <?= (int)$o['no_meja'] ?></span>
                                    <span class="badge order-tag"><?= htmlspecialchars(strtoupper($o['status_bayar'])) ?></span>
                                </div>

                                <div class="rounded p-3 order-items flex-grow-1">
                                    <?php foreach($o['items'] as $it): ?>
                                        <div class="fw-bold mb-2"><?= (int)$it['qty'] ?>x <?= htmlspecialchars($it['nama']) ?></div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="card-footer bg-transparent d-flex">
                                <form method="POST" class="flex-fill m-0">
                                    <input type="hidden" name="aksi" value="selesai">
                                    <input type="hidden" name="id_order" value="<?= (int)$o['id_order'] ?>">
                                    <button type="submit" class="btn fw-bold btn-coffee w-100">Pesanan Selesai</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                </div>
                <?php endif; ?>

            </div>

        </div>
    </div>

</body>
</html>