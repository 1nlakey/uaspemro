<?php
    require_once 'auth.php';
    wajibakses('menu-management.php');
    include 'config/eksekusi.php';
    $menu = getmenu();

    $editmenu = null;
    if (isset($_POST['editmenuid'])) {
        foreach ($menu as $m) {
            if ((int)$m['id_menu'] === (int)$_POST['editmenuid']) {
                $editmenu = $m;
                break;
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3">
                <h4 class="m-0" style="font-weight: bold;">Daftar Menu</h4>
                <button type="button" class="btn btn-primary btn-tambah-menu" data-bs-toggle="modal" data-bs-target="#myModal" style="background-color: var(--button-color); border: none;">
                    + Tambah Menu
                </button>
            </div>
            <!-- modal tambah menu -->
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
                                <div class="mb-3">
                                    <label for="stock" class="form-label">Stok</label>
                                    <input type="number" class="form-control" id="stock" name="stock" placeholder="Masukkan stok menu">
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

            <!-- modal edit menu -->
            <?php if ($editmenu): ?>
                <form id="closeForm" method="GET" action="menu-management.php"></form>

                <div class="modal fade show" style="display:block;" tabindex="-1" role="dialog" aria-modal="true">
                    <div class="modal-dialog color-bg">
                        <div class="modal-content fw-semibold">
                            <div class="modal-header color-bg">
                                <h5 class="modal-title fw-bold">Edit Menu</h5>
                                <button type="submit" form="closeForm" class="btn-close" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="config/eksekusi.php" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="id_menu" value="<?= (int)$editmenu['id_menu'] ?>">

                                    <div class="mb-3">
                                        <label for="editGambar" class="form-label">Gambar Menu</label>
                                        <input type="file" class="form-control" id="editGambar" name="gambar"
                                            accept="image/png, image/jpeg, image/webp">
                                        <div class="form-text">Kosongkan jika tidak ingin mengganti gambar. JPG, PNG, atau WEBP Maksimal 2 MB.</div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="editNama" class="form-label">Nama Menu</label>
                                        <input type="text" class="form-control" id="editNama" name="menu"
                                            value="<?= htmlspecialchars($editmenu['nama']) ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label for="editKategori" class="form-label">Kategori</label>
                                        <select class="form-select" id="editKategori" name="kategori">
                                            <?php foreach (['Coffee', 'Non-Coffee', 'Food'] as $kat): ?>
                                                <option value="<?= $kat ?>" <?= $editmenu['kategori'] === $kat ? 'selected' : '' ?>>
                                                    <?= $kat ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="editHarga" class="form-label">Harga</label>
                                        <input type="number" class="form-control" id="editHarga" name="harga"
                                            value="<?= (int)$editmenu['harga'] ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label for="editStock" class="form-label">Stok</label>
                                        <input type="number" class="form-control" id="editStock" name="stock"
                                            value="<?= (int)$editmenu['stock'] ?>">
                                    </div>

                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="editTersedia" name="tersedia"
                                            <?= $editmenu['tersedia'] ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="editTersedia">Tersedia</label>
                                    </div>

                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="editBestSeller" name="bestseller"
                                            <?= $editmenu['best_seller'] ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="editBestSeller">Best Seller</label>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="submit" form="closeForm" class="btn btn-secondary">Batal</button>
                                        <button type="submit" class="btn btn-primary" name="editmenu">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-backdrop fade show"></div>
            <?php endif; ?>
            
            <div class="table-responsive p-2 p-md-3">
                <table class="table table-borderless table-hover align-middle text-center">
                    <thead class="table-secondary">
                        <tr>
                            <th class="d-none d-md-table-cell">ID</th>
                            <th>Nama Menu</th>
                            <th class="d-none d-md-table-cell">Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th class="d-none d-md-table-cell">Best Seller</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($menu as $m): ?>
                            <tr>
                                <td class="d-none d-md-table-cell">#<?= htmlspecialchars($m['id_menu']) ?></td>
                                <td>
                                    <?= htmlspecialchars($m['nama']) ?>
                                    <div class="d-md-none small fw-normal text-muted">
                                        #<?= htmlspecialchars($m['id_menu']) ?> &middot; <?= htmlspecialchars($m['kategori']) ?><?= $m['best_seller'] ? ' &middot; Best Seller' :  '' ?>
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell"><?= htmlspecialchars($m['kategori']) ?></td>
                                <td>Rp <?= number_format($m['harga'], 0, ',', '.') ?></td>
                                <td class="d-none d-md-table-cell"><?= (int)$m['stock'] ?></td>
                                <td>
                                    <span class="badge <?= ($m['tersedia']) ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= ($m['tersedia']) ? 'Tersedia' : 'Habis' ?>
                                    </span>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <span class="badge <?= ($m['best_seller']) ? 'bg-warning text-dark' : 'bg-light text-dark' ?>">
                                        <?= ($m['best_seller']) ? 'Ya' : 'Tidak' ?>
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    <form action="" method="POST" class="d-inline">
                                        <button type="submit" name="editmenuid" value="<?= (int)$m['id_menu'] ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                    </form>
                                    <form action="config/eksekusi.php" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                        <input type="hidden" name="id_menu" value="<?= htmlspecialchars($m['id_menu']) ?>">
                                        <button type="submit" name="hapusmenu" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>