<?php 
    require_once 'auth.php';
    wajibakses('order-history.php');
     include 'config/database.php';   // menghasilkan variabel $conn

    // Ambil pesanan yang sudah selesai (PHP MySQL Select Data)
    $sql = "SELECT o.id_order, o.nama_customer, o.no_meja, o.total, o.created_at,
                   GROUP_CONCAT(CONCAT(i.qty, 'x ', i.nama_menu) SEPARATOR ', ') AS menu
            FROM orders o
            JOIN order_items i ON i.id_order = o.id_order
            WHERE o.status_order = 'Selesai'
            GROUP BY o.id_order
            ORDER BY o.nama_customer ASC";
    $result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/menu.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <div class="d-flex min-vh-100">
        <?php include 'sidebar.php'; ?>
        <main class="flex-grow-1" style="min-width: 0;">
           <?php include 'header.php'; ?>

            <div class="table-responsive p-3">
                <div class="table-responsive p-3">
                    <div class="d-flex justify-content-between align-items-center p-3">
                    <h4 style="font-weight: bold;">Pesanan</h4>
                    </div>
                    <form action="" method="post">
                    <table class="table table-borderless table-hover align-middle text-center">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Customer</th>
                                <th>Order Menu</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                            <!-- azhar tambrus -->
                        </thead>
                        <tbody>
                            <tr>
                                <td>#01</td>
                                <td>Azhar</td>
                                <td>Americano</td>
                                <td>10-11-2026</td>
                                <td>Rp.100.000</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>