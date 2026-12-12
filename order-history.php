<?php 
    require_once 'auth.php';
    wajibakses('order-history.php');
    include  'config/eksekusi.php';

   $orderhistory = getorderhistory();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <div class="d-flex min-vh-100">
        <?php include 'sidebar.php'; ?>
        <main class="flex-grow-1" style="min-width: 0;">
            <?php include 'header.php'; ?>
            <div class="p-2 p-md-3">
                <div class="d-flex justify-content-between align-items-center p-2 p-md-3">
                    <h4 style="font-weight: bold;">Riwayat Pesanan</h4>
                </div>
                <div class="table-responsive">
                    <table class="table table-borderless table-hover align-middle text-center">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th class="d-none d-md-table-cell">No Meja</th>
                                <th class="d-none d-md-table-cell">Menu</th>
                                <th class="d-none d-md-table-cell">Tanggal</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orderhistory as $order): ?>
                                <tr>
                                    <td><?= htmlspecialchars($order['id_order']) ?></td>
                                    <td>
                                        <?= htmlspecialchars($order['nama_customer']) ?>
                                        <div class="d-md-none small fw-normal text-muted">
                                            Meja <?= htmlspecialchars($order['no_meja']) ?> &middot; <?= htmlspecialchars($order['created_at']) ?>
                                        </div>
                                        <div class="d-md-none small fw-normal text-muted"><?= htmlspecialchars($order['menu']) ?></div>
                                    </td>
                                    <td class="d-none d-md-table-cell"><?= htmlspecialchars($order['no_meja']) ?></td>
                                    <td class="d-none d-md-table-cell"><?= htmlspecialchars($order['menu']) ?></td>
                                    <td class="d-none d-md-table-cell"><?= htmlspecialchars($order['created_at']) ?></td>
                                    <td>Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                                    <td>
                                        <form action="config/eksekusi.php" method="POST" onsubmit="return confirm('Apakah anda yakin ingin mengubah status pesanan ini?');">
                                            <button type="submit" name="undoorder" value="<?= (int)$order['id_order'] ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>