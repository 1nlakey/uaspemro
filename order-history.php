<?php 
    require_once 'auth.php';
    wajibakses('order-history.php');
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