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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            <header class="page-header d-flex align-items-center px-4" style="background-color: var(--font-color); color: #fff; height: 80px;">
                <h3 class="page-title m-2 fs-1 fw-bold">Order History</h3>
                <?php include 'header-actions.php'; ?>
            </header>
        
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
                            <th>No Meja</th>
                            <th>Menu</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                     <?php
                        if ($result->num_rows > 0) {
                            // output data tiap barismmk
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>#" . str_pad($row['id_order'], 3) . "</td>";
                                echo "<td>" . htmlspecialchars($row['nama_customer']) . "</td>";
                                echo "<td>" . $row['no_meja'] . "</td>";
                                echo "<td>" . htmlspecialchars($row['menu']) . "</td>";
                                echo "<td>" . date('d-m-Y H:i', strtotime($row['created_at'])) . "</td>";
                                echo "<td>Rp" . number_format($row['total'], 0, ',', '.') . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-muted py-4'>Belum ada riwayat pesanan</td></tr>";
                        }
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </form>
            </div>
        </div>
    </main>
    </div>
</body>
</html>