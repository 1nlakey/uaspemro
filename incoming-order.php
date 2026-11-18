<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

        <!-- flex-grow-1 + min-width:0 supaya konten mengisi sisa lebar dan tidak overflow -->
        <div class="flex-grow-1" style="min-width: 0;">

            <header class="page-header d-flex align-items-center px-4" style="background-color: var(--font-color); color: var(--primary-color); height: 80px;">
                <h1 class="page-title m-2 fs-2">Incoming Orders</h1>
            </header>

            <div class="container-fluid py-4 px-4">
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4">

                    <!-- ORDER 001 -->
                    <div class="col">
                        <div class="card shadow-sm order-card h-100 rounded-4 overflow-hidden">
                            <div class="card-header d-flex justify-content-between order-header">
                                <div>
                                    <small>No. Pesanan</small>
                                    <p class="fw-bold m-0">001</p>
                                </div>
                            </div>

                            <div class="card-body d-flex flex-column">
                                <div class="mb-3">
                                    <p class="fw-bold">nayayai</p>
                                    <span class="badge order-tag">MEJA 1</span>
                                    <span class="badge order-tag">CASH</span>
                                </div>

                                <div class="rounded p-3 order-items flex-grow-1">
                                    <div class="fw-bold">1x Matcha</div>
                                    <small class="d-block">- Sugar level: Normal</small>
                                    <small class="d-block fst-italic mb-3 order-note">Note: banyakin bubuk matchanya pls</small>

                                    <div class="fw-bold mb-3">1x Roti Bakar</div>

                                    <div class="fw-bold">1x Kentang Goyeng</div>
                                    <small class="d-block">- Tambah Sambal (+2000)</small>
                                </div>
                            </div>

                            <div class="card-footer bg-transparent d-flex">
                                <button class="btn fw-bold btn-coffee flex-fill">Pesanan Selesai</button>
                            </div>
                        </div>
                    </div>

                    <!-- ORDER 002 -->
                    <div class="col">
                        <div class="card shadow-sm order-card h-100 rounded-4 overflow-hidden">
                            <div class="card-header d-flex justify-content-between order-header">
                                <div>
                                    <small>No. Pesanan</small>
                                    <p class="fw-bold m-0">002</p>
                                </div>
                            </div>

                            <div class="card-body d-flex flex-column">
                                <div class="mb-3">
                                    <p class="fw-bold">budi</p>
                                    <span class="badge order-tag">MEJA 4</span>
                                    <span class="badge order-tag">QRIS</span>
                                </div>

                                <div class="rounded p-3 order-items flex-grow-1">
                                    <div class="fw-bold">2x Kopi Susu</div>
                                    <small class="d-block mb-3">- Sugar level: Less</small>

                                    <div class="fw-bold">1x Croissant</div>
                                </div>
                            </div>

                            <div class="card-footer bg-transparent d-flex">
                                <button class="btn fw-bold btn-coffee flex-fill">Pesanan Selesai</button>
                            </div>
                        </div>
                    </div>

                    <!-- ORDER 003 -->
                    <div class="col">
                        <div class="card shadow-sm order-card h-100 rounded-4 overflow-hidden">
                            <div class="card-header d-flex justify-content-between order-header">
                                <div>
                                    <small>No. Pesanan</small>
                                    <p class="fw-bold m-0">003</p>
                                </div>
                            </div>

                            <div class="card-body d-flex flex-column">
                                <div class="mb-3">
                                    <p class="fw-bold">sari</p>
                                    <span class="badge order-tag">MEJA 2</span>
                                    <span class="badge order-tag">CASH</span>
                                </div>

                                <div class="rounded p-3 order-items flex-grow-1">
                                    <div class="fw-bold">1x Americano</div>
                                    <small class="d-block fst-italic mb-3 order-note">Note: tanpa gula ya kak</small>

                                    <div class="fw-bold">1x Pisang Goreng</div>
                                </div>
                            </div>

                            <div class="card-footer bg-transparent d-flex">
                                <button class="btn fw-bold btn-coffee flex-fill">Pesanan Selesai</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</body>
</html>