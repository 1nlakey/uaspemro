<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="color-bg">
    <div class="d-flex vh-100 overflow-hidden">
       <?php include 'sidebar.php'; ?>

        <main class="flex-grow-1 d-flex flex-column h-100 overflow-hidden">
            <header class="page-header d-flex align-items-center px-4 flex-shrink-0" style="height: 80px; background-color: var(--font-color); color: #fff;">
                <h1 class="page-title m-2 fs-1 fw-bold">Kasir (POS)</h1>
            </header>

            <div class="d-flex flex-grow-1 overflow-hidden">
                <!-- area card -->
                <div class="d-flex flex-wrap gap-4 p-4 align-content-start align-items-start color-bg flex-grow-1 overflow-y-auto">
                    <div class="card p-2 color-box" style="width: 20%; border: 1px solid #221812;">
                        <div class="card-body">
                            <img src="assets/1.png" alt="Foto 1" class="w-100 object-fit-cover rounded" style="height: 150px;">
                            <div class="mb-2 mt-2">
                                <p class="card-text m-auto fw-bold fs-5"><span class="badge rounded-pill bg-secondary">Coffee</span></p>
                                <p class="card-text m-auto fw-bold fs-4">Americano</p>
                                <p class="card-text m-auto fw-bold fs-5">Rp.15.000</p>
                            </div>
                            <button class="add-to-cart">Add to Cart</button>
                        </div>
                    </div>
                    <div class="card p-2 color-box" style="width: 20%; border: 1px solid #221812;">
                        <div class="card-body">
                            <img src="assets/1.png" alt="Foto 1" class="w-100 object-fit-cover rounded" style="height: 150px;">
                            <div class="mb-2 mt-2">
                                <p class="card-text m-auto fw-bold fs-5">Coffee</p>
                                <p class="card-text m-auto fw-bold fs-4">Americano</p>
                                <p class="card-text m-auto fw-bold fs-4">Rp.15.000</p>
                            </div>
                            <button class="add-to-cart">Add to Cart</button>
                        </div>
                    </div>
                    <div class="card p-2 color-box" style="width: 20%; border: 1px solid #221812;">
                        <div class="card-body">
                            <img src="assets/1.png" alt="Foto 1" class="w-100 object-fit-cover rounded" style="height: 150px;">
                            <div class="mb-2 mt-2">
                                <p class="card-text m-auto fw-bold fs-5">Coffee</p>
                                <p class="card-text m-auto fw-bold fs-4">Americano</p>
                                <p class="card-text m-auto fw-bold fs-4">Rp.15.000</p>
                            </div>
                            <button class="add-to-cart">Add to Cart</button>
                        </div>
                    </div>
                    <div class="card p-2 color-box" style="width: 20%; border: 1px solid #221812;">
                        <div class="card-body">
                            <img src="assets/1.png" alt="Foto 1" class="w-100 object-fit-cover rounded" style="height: 150px;">
                            <div class="mb-2 mt-2">
                                <p class="card-text m-auto fw-bold fs-5">Coffee</p>
                                <p class="card-text m-auto fw-bold fs-4">Americano</p>
                                <p class="card-text m-auto fw-bold fs-4">Rp.15.000</p>
                            </div>
                            <button class="add-to-cart">Add to Cart</button>
                        </div>
                    </div>
                    <div class="card p-2 color-box" style="width: 20%; border: 1px solid #221812;">
                        <div class="card-body">
                            <img src="assets/1.png" alt="Foto 1" class="w-100 object-fit-cover rounded" style="height: 150px;">
                            <div class="mb-2 mt-2">
                                <p class="card-text m-auto fw-bold fs-5">Coffee</p>
                                <p class="card-text m-auto fw-bold fs-4">Americano</p>
                                <p class="card-text m-auto fw-bold fs-4">Rp.15.000</p>
                            </div>
                            <button class="add-to-cart">Add to Cart</button>
                        </div>
                    </div>
                    <div class="card p-2 color-box" style="width: 20%; border: 1px solid #221812;">
                        <div class="card-body">
                            <img src="assets/1.png" alt="Foto 1" class="w-100 object-fit-cover rounded" style="height: 150px;">
                            <div class="mb-2 mt-2">
                                <p class="card-text m-auto fw-bold fs-5">Coffee</p>
                                <p class="card-text m-auto fw-bold fs-4">Americano</p>
                                <p class="card-text m-auto fw-bold fs-4">Rp.15.000</p>
                            </div>
                            <button class="add-to-cart">Add to Cart</button>
                        </div>
                    </div>
                    <div class="card p-2 color-box" style="width: 20%; border: 1px solid #221812;">
                        <div class="card-body">
                            <img src="assets/1.png" alt="Foto 1" class="w-100 object-fit-cover rounded" style="height: 150px;">
                            <div class="mb-2 mt-2">
                                <p class="card-text m-auto fw-bold fs-5">Coffee</p>
                                <p class="card-text m-auto fw-bold fs-4">Americano</p>
                                <p class="card-text m-auto fw-bold fs-4">Rp.15.000</p>
                            </div>
                            <button class="add-to-cart">Add to Cart</button>
                        </div>
                    </div>
                    <div class="card p-2 color-box" style="width: 20%; border: 1px solid #221812;">
                        <div class="card-body">
                            <img src="assets/1.png" alt="Foto 1" class="w-100 object-fit-cover rounded" style="height: 150px;">
                            <div class="mb-2 mt-2">
                                <p class="card-text m-auto fw-bold fs-5">Coffee</p>
                                <p class="card-text m-auto fw-bold fs-4">Americano</p>
                                <p class="card-text m-auto fw-bold fs-4">Rp.15.000</p>
                            </div>
                            <button class="add-to-cart">Add to Cart</button>
                        </div>
                    </div>

                    <!-- tambah card lagi di sini -->
                </div>
                <!-- akhir area card -->

                <!-- panel kanan -->
                <div class="color-bg p-3 d-flex flex-column" style="width: 500px; flex-shrink: 0; height: 100%;">
                    <div class="card color-box rounded-3 h-100 w-100 d-flex flex-column shadow-sm overflow-hidden">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="fs-4 fw-bold m-0 text-dark">Detail Pesanan</h2>
                                <!-- <span class="text-uppercase text-secondary fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Daftar Belanja Aktif</span> -->
                            </div>
                            <button class="btn btn-s text-secondary border-0 p-1" title="Kosongkan Keranjang"><i class="fa-regular fa-trash-can fa-lg"></i></button>
                        </div>
                        <div class="card-body overflow-y-auto flex-grow-1">
                            <div class="card p-3 mb-3 border bg-white shadow-sm rounded-3">
                                <!-- Baris 1: Judul & Harga -->
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="fw-bold text-dark mb-0">Americano</h6>
                                    <span class="fw-bold text-dark">Rp 17.000</span>
                                </div>

                                <!-- Baris 2: Additionals / Opsi -->
                                <ul class="cart-item-additionals">
                                    <li><span class="bullet">●</span> TEMPERATURE: HOT</li>
                                    <li><span class="bullet">●</span> SHOT: 2 (+2000)</li>
                                </ul>

                                <!-- Baris 3: Stepper & Hapus Item -->
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-inline-flex align-items-center border rounded-pill px-2 py-1 gap-3 bg-white">
                                        <button class="btn btn-sm p-0 border-0 fw-bold text-secondary" style="width: 20px; line-height: 1;">−</button>
                                        <span class="fw-bold text-dark small" style="min-width: 14px; text-align: center;">1</span>
                                        <button class="btn btn-sm p-0 border-0 fw-bold text-secondary" style="width: 20px; line-height: 1;">+</button>
                                    </div>
                                    <button class="btn btn-sm text-secondary p-0 border-0" title="Hapus item">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card p-3 mb-3 border bg-white shadow-sm rounded-3">
                                <!-- Baris 1: Judul & Harga -->
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="fw-bold text-dark mb-0">Americano</h6>
                                    <span class="fw-bold text-dark">Rp 17.000</span>
                                </div>

                                <!-- Baris 2: Additionals / Opsi -->
                                <ul class="cart-item-additionals">
                                    <li><span class="bullet">●</span> TEMPERATURE: HOT</li>
                                    <li><span class="bullet">●</span> SHOT: 2 (+2000)</li>
                                </ul>

                                <!-- Baris 3: Stepper & Hapus Item -->
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-inline-flex align-items-center border rounded-pill px-2 py-1 gap-3 bg-white">
                                        <button class="btn btn-sm p-0 border-0 fw-bold text-secondary" style="width: 20px; line-height: 1;">−</button>
                                        <span class="fw-bold text-dark small" style="min-width: 14px; text-align: center;">1</span>
                                        <button class="btn btn-sm p-0 border-0 fw-bold text-secondary" style="width: 20px; line-height: 1;">+</button>
                                    </div>
                                    <button class="btn btn-sm text-secondary p-0 border-0" title="Hapus item">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Total Pembayaran</span>
                                <span class="fw-bold text-dark fs-5">Rp 17.000</span>
                            </div>
                            <button class="add-to-cart w-100 py-2 fw-bold text-uppercase">Proses Pembayaran</button>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</body>
</html>