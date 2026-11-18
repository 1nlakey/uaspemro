<?php
// menu-management.php — halaman + logic CRUD menu
session_start();
require '<config/koneksi.php';

// ---------- CSRF token ----------
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function flash(string $type, string $msg): void
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

// ---------- Proses form (tambah / ubah / hapus) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        flash('danger', 'Token tidak valid, silakan coba lagi.');
        header('Location: menu-management.php');
        exit;
    }

    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'tambah' || $action === 'ubah') {
            $id          = (int) ($_POST['id'] ?? 0);
            $name        = trim($_POST['name'] ?? '');
            $category_id = (int) ($_POST['category_id'] ?? 0);
            $price       = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_INT);
            $available   = isset($_POST['is_available']) ? 1 : 0;
            $bestSeller  = isset($_POST['is_best_seller']) ? 1 : 0;

            // Validasi
            $errors = [];
            if ($name === '' || mb_strlen($name) > 100) {
                $errors[] = 'Nama menu wajib diisi (maksimal 100 karakter).';
            }
            $cek = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
            $cek->execute([$category_id]);
            if (!$cek->fetchColumn()) {
                $errors[] = 'Kategori tidak valid.';
            }
            if ($price === false || $price < 0) {
                $errors[] = 'Harga harus berupa angka 0 atau lebih.';
            }

            if ($errors) {
                flash('danger', implode(' ', $errors));
            } elseif ($action === 'tambah') {
                $stmt = $pdo->prepare(
                    'INSERT INTO menus (name, category_id, price, is_available, is_best_seller)
                     VALUES (?, ?, ?, ?, ?)'
                );
                $stmt->execute([$name, $category_id, $price, $available, $bestSeller]);
                flash('success', 'Menu berhasil ditambahkan.');
            } else {
                $stmt = $pdo->prepare(
                    'UPDATE menus
                     SET name = ?, category_id = ?, price = ?, is_available = ?, is_best_seller = ?
                     WHERE id = ?'
                );
                $stmt->execute([$name, $category_id, $price, $available, $bestSeller, $id]);
                flash('success', 'Menu berhasil diperbarui.');
            }
        } elseif ($action === 'hapus') {
            $id   = (int) ($_POST['id'] ?? 0);
            $stmt = $pdo->prepare('DELETE FROM menus WHERE id = ?');
            $stmt->execute([$id]);
            flash('success', 'Menu berhasil dihapus.');
        }
    } catch (PDOException $ex) {
        flash('danger', 'Terjadi kesalahan pada database.');
    }

    // Post/Redirect/Get agar tidak submit ulang saat refresh
    header('Location: menu-management.php');
    exit;
}

// ---------- Ambil data ----------
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY id')->fetchAll();

$menus = $pdo->query(
    'SELECT m.id, m.name, m.category_id, c.name AS category, m.price,
            m.is_available, m.is_best_seller
     FROM menus m
     JOIN categories c ON c.id = m.category_id
     ORDER BY m.id'
)->fetchAll();

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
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
        <main class="flex-grow-1">
            <header class="page-header d-flex align-items-center px-4" style="background-color: var(--font-color); color: #fff; height: 80px;">
                <h3 class="page-title m-2 fs-1 fw-bold">Menu Management</h3>
            </header>

            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show mx-3 mt-3 mb-0" role="alert">
                    <?= e($flash['msg']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center p-3">
                <h4 style="font-weight: bold;">Daftar Menu</h4>
                <button type="button" class="btn btn-primary btn-tambah-menu" id="btnTambah"
                        data-bs-toggle="modal" data-bs-target="#myModal"
                        style="background-color: var(--button-color); border: none;">
                    + Tambah Menu
                </button>
            </div>

            <!-- Modal Tambah / Ubah -->
            <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog color-bg">
                    <div class="modal-content fw-semibold">
                        <form method="post" action="menu-management.php" id="menuForm">
                            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                            <input type="hidden" name="action" id="formAction" value="tambah">
                            <input type="hidden" name="id" id="menuId" value="">

                            <div class="modal-header color-bg">
                                <h5 class="modal-title fw-bold" id="myModalLabel">Tambah Menu</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="menuName" class="form-label">Nama Menu</label>
                                    <input type="text" class="form-control" id="menuName" name="name"
                                           maxlength="100" placeholder="Masukkan nama menu" required>
                                </div>
                                <div class="mb-3">
                                    <label for="category" class="form-label">Kategori</label>
                                    <select class="form-select" id="category" name="category_id" required>
                                        <option value="" selected disabled>Pilih kategori</option>
                                        <?php foreach ($categories as $c): ?>
                                            <option value="<?= (int) $c['id'] ?>"><?= e($c['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="price" class="form-label">Harga</label>
                                    <input type="number" class="form-control" id="price" name="price"
                                           min="0" step="500" placeholder="Masukkan harga menu" required>
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="availableCheck" name="is_available" value="1" checked>
                                    <label class="form-check-label" for="availableCheck">Tersedia</label>
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="bestSellerCheck" name="is_best_seller" value="1">
                                    <label class="form-check-label" for="bestSellerCheck">Best Seller</label>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tabel Menu -->
            <div class="table-responsive p-3">
                <table class="table table-borderless table-hover align-middle text-center">
                    <thead class="table-secondary">
                        <tr>
                            <th>No.</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Best Seller</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$menus): ?>
                            <tr>
                                <td colspan="7" class="text-muted py-4">Belum ada menu.</td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($menus as $i => $m): ?>
                            <tr>
                                <td><?= $i + 1 ?>.</td>
                                <td><?= e($m['name']) ?></td>
                                <td><?= e($m['category']) ?></td>
                                <td><?= number_format((int) $m['price'], 0, ',', '.') ?> Rp</td>
                                <td>
                                    <?php if ($m['is_available']): ?>
                                        <span class="badge bg-success">Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Habis</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($m['is_best_seller']): ?>
                                        <span class="badge bg-warning text-dark">Ya</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark border">Tidak</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-edit"
                                            data-bs-toggle="modal" data-bs-target="#myModal"
                                            data-id="<?= (int) $m['id'] ?>"
                                            data-name="<?= e($m['name']) ?>"
                                            data-category="<?= (int) $m['category_id'] ?>"
                                            data-price="<?= (int) $m['price'] ?>"
                                            data-available="<?= (int) $m['is_available'] ?>"
                                            data-bestseller="<?= (int) $m['is_best_seller'] ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form method="post" action="menu-management.php" class="d-inline form-hapus"
                                          data-name="<?= e($m['name']) ?>">
                                        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                        <input type="hidden" name="action" value="hapus">
                                        <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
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

    <script>
        const form        = document.getElementById('menuForm');
        const title       = document.getElementById('myModalLabel');
        const formAction  = document.getElementById('formAction');
        const menuId      = document.getElementById('menuId');
        const nameInput   = document.getElementById('menuName');
        const categorySel = document.getElementById('category');
        const priceInput  = document.getElementById('price');
        const availChk    = document.getElementById('availableCheck');
        const bestChk     = document.getElementById('bestSellerCheck');

        // Mode tambah: kosongkan form
        document.getElementById('btnTambah').addEventListener('click', () => {
            form.reset();
            title.textContent = 'Tambah Menu';
            formAction.value  = 'tambah';
            menuId.value      = '';
            categorySel.value = '';
            availChk.checked  = true;
        });

        // Mode ubah: isi form dari data baris
        document.querySelectorAll('.btn-edit').forEach(btn => {
            btn.addEventListener('click', () => {
                const d = btn.dataset;
                title.textContent = 'Ubah Menu';
                formAction.value  = 'ubah';
                menuId.value      = d.id;
                nameInput.value   = d.name;
                categorySel.value = d.category;
                priceInput.value  = d.price;
                availChk.checked  = d.available === '1';
                bestChk.checked   = d.bestseller === '1';
            });
        });

        // Konfirmasi sebelum hapus
        document.querySelectorAll('.form-hapus').forEach(f => {
            f.addEventListener('submit', ev => {
                if (!confirm('Hapus menu "' + f.dataset.name + '"?')) {
                    ev.preventDefault();
                }
            });
        });
    </script>
</body>
</html>