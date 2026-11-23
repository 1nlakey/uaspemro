 <?php 
    require_once 'auth.php';
    wajibakses('menu-management.php'); 
    include 'config/eksekusi.php';
    $menu = getmenu();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Management</title>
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
                <h3 class="page-title m-2 fs-1 fw-bold">Menu Management</h3>
                <?php include 'header-actions.php'; ?>
            </header>

            <div class="d-flex justify-content-between align-items-center p-3">
                <h4 style="font-weight: bold;">Daftar Menu</h4>
                <button type="button" class="btn btn-primary btn-tambah-menu" data-bs-toggle="modal" data-bs-target="#myModal" style="background-color: var(--button-color); border: none;">
                    + Tambah Menu
                </button>
            </div>

            <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog color-bg">
                    <div class="modal-content fw-semibold">
                        <div class="modal-header color-bg">
                            <h5 class="modal-title fw-bold" id="myModalLabel">Tambah Menu</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="config/eksekusi.php" method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="gambar" class="form-label">Gambar Menu</label>
                                    <input type="file" class="form-control" id="gambar" name="gambar"
                                        accept="image/png, image/jpeg, image/webp">
                                    <div class="form-text">JPG, PNG, atau WEBP Maksimal 2 MB.</div>
                                </div>
                                <div class="mb-3">
                                    <label for="menuName" class="form-label">Nama Menu</label>
                                    <input type="text" class="form-control" id="menuName" name="menu" placeholder="Masukkan nama menu">
                                </div>
                                <div class="mb-3">
                                    <label for="category" class="form-label">Kategori</label>
                                    <select class="form-select" id="category" name="kategori">
                                        <option value="" selected disabled>Pilih kategori</option>
                                        <option value="Coffee">Coffee</option>
                                        <option value="Non-Coffee">Non-Coffee</option>
                                        <option value="Food">Food</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="price" class="form-label">Harga</label>
                                    <input type="number" class="form-control" id="price" name="harga" placeholder="Masukkan harga menu">
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="availableCheck" name="tersedia">
                                    <label class="form-check-label" for="availableCheck">Tersedia</label>
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="bestSellerCheck" name="bestseller">
                                    <label class="form-check-label" for="bestSellerCheck">Best Seller</label>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary" name="buatmenu">Simpan</button>
                                </div>
                            </form>
                        </div>
                        
                    </div>
                </div>
            </div>

            <div class="table-responsive p-3">
                <table class="table table-borderless table-hover align-middle text-center">
                    <thead class="table-secondary">
                        <tr>
                            <!-- <th>No.</th> -->
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Best Seller</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($menu as $m): ?>
                            <tr>
                                <td><?= htmlspecialchars($m['nama']) ?></td>
                                <td><?= htmlspecialchars($m['kategori']) ?></td>
                                <td>Rp <?= number_format($m['harga'], 0, ',', '.') ?></td>
                                <td>
                                    <!-- Mengecek nilai boolean true/1 atau false/0 -->
                                    <span class="badge <?= ($m['tersedia']) ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= ($m['tersedia']) ? 'Tersedia' : 'Habis' ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?= ($m['best_seller']) ? 'bg-warning text-dark' : 'bg-light text-dark' ?>">
                                        <?= ($m['best_seller']) ? 'Ya' : 'Tidak' ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <!-- <tr>
                            <td>1.</td>
                            <td>Americano</td>
                            <td>Coffee</td>
                            <td>15.000 Rp</td>
                            <td><span class="badge bg-success">Tersedia</span></td>
                            <td><span class="badge bg-warning text-dark">Ya</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>2.</td>
                            <td>Matcha</td>
                            <td>Non-Coffee</td>
                            <td>20.000 Rp</td>
                            <td><span class="badge bg-success">Tersedia</span></td>
                            <td><span class="badge bg-warning text-dark">Ya</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>3.</td>
                            <td>Americano</td>
                            <td>Coffee</td>
                            <td>15.000 Rp</td>
                            <td><span class="badge bg-success">Tersedia</span></td>
                            <td><span class="badge bg-warning text-dark">Ya</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>4.</td>
                            <td>Americano</td>
                            <td>Coffee</td>
                            <td>15.000 Rp</td>
                            <td><span class="badge bg-success">Tersedia</span></td>
                            <td><span class="badge bg-warning text-dark">Ya</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr> -->
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>