<?php
    require_once 'auth.php';
    wajibakses('pos.php');
    include 'config/eksekusi.php';
    $menus = getmenu();

    $menuById = [];
    foreach($menus as $m) {
        $menuById[$m['id_menu']] = $m;
    }

    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {
        $id = (int)($_POST['id'] ?? 0);

        switch($_POST['aksi']) {
            case 'tambah':
                if(isset($menuById[$id]) && $menuById[$id]['tersedia']) {
                    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
                }
                break;
            case 'plus':
                if(isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id]++;
                break;
            case 'minus':
                if(isset($_SESSION['cart'][$id]) && --$_SESSION['cart'][$id] <= 0) {
                    unset($_SESSION['cart'][$id]);
                }
                break;
            case 'hapus':
                unset($_SESSION['cart'][$id]);
                break;
            case 'kosongkan':
                $_SESSION['cart'] = [];
                break;
            case 'bayar':
                $nama = trim($_POST['nama_customer'] ?? '');
                $meja = (int)($_POST['no_meja'] ?? 0);

                if ($nama === '' || mb_strlen($nama) > 50 || $meja < 1) {
                    $_SESSION['flash'] = ['danger', 'Nama customer dan nomor meja wajib diisi dengan benar.'];
                } elseif(empty($_SESSION['cart'])) {
                    $_SESSION['flash'] = ['danger', 'Keranjang masih kosong.'];
                } else {
                    $idOrder = createorder($nama, $meja, $_SESSION['cart']);
                    if($idOrder) {
                        $_SESSION['cart'] = [];
                        $_SESSION['flash'] = ['success', 'Pembayaran berhasil (demo). Pesanan No ' . str_pad($idOrder, 3, '0', STR_PAD_LEFT). ' atas nama ' . $nama . ' masuk ke Incominc Orders.'];
                    } else {
                        $_SESSION['flash'] = ['danger', 'Gagal membuat pesanan. Silahkan coba lagi.'];
                    }
                }
                break;
        }

        $aksikeranjang = ['plus', 'minus', 'hapus', 'kosongkan'];
        $kembali = in_array($_POST['aksi'], $aksikeranjang, true) ? 'pos.php#panel-pesanan' :  'pos.php';
        header("Location: pos.php");
        exit;
    }

    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    $items = [];
    $total = 0;
    foreach($_SESSION['cart'] as $id => $qty) {
        if(!isset($menuById[$id])) {
            unset($_SESSION['cart'][$id]);
            continue;
        }
        $subtotal = $menuById[$id]['harga'] * $qty;
        $total += $subtotal;
        $items[] = [
            'id' => $id,
            'nama' => $menuById[$id]['nama'],
            'qty' => $qty,
            'subtotal' => $subtotal,
        ];
    }
    $jumlahitem = array_sum(array_column($items, 'qty'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="color-bg">
    <div class="pos-layout d-flex">
       <?php include 'sidebar.php'; ?>

        <main class="pos-main flex-grow-1 d-flex flex-column">
            <?php include 'header.php'; ?>
            <?php if($flash): ?>
                <div class="alert alert-<?= htmlspecialchars($flash[0]) ?> m-3 mb-3 flex-shrink-0 fw-semibold" role="alert">
                    <?= htmlspecialchars($flash[1]) ?>
                </div>
            <?php endif; ?>

             <div class="pos-body d-flex flex-column flex-lg-row flex-grow-1">
                <div class="pos-scroll col-12 col-lg-7 col-xl-8 col-xxl-9 color-bg p-3 p-lg-4">
                    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3 g-lg-4">
                        <?php foreach($menus as $m): ?>
                        <div class="col">
                            <div class="card h-100 p-1 p-md-2 color-box" style="border: 1px solid #221812;">
                                <div class="card-body d-flex flex-column p-2 p-md-3">
                                    <img src="<?= $m['gambar'] ? 'uploads/menu/' . htmlspecialchars($m['gambar']) : 'assets/1.png' ?>"
                                        alt="<?= htmlspecialchars($m['nama']) ?>"
                                        class="w-100 object-fit-cover rounded" style="height: 150px;">
                                    <div class="mb-2 mt-2">
                                        <p class="card-text m-auto fw-bold fs-5">
                                            <span class="badge rounded-pill bg-secondary"><?= htmlspecialchars($m['kategori']) ?></span>
                                            <?php if($m['best_seller']): ?>
                                                <span class="badge rounded-pill bg-warning text-dark">Best Seller</span>
                                            <?php endif; ?>
                                        </p>
                                        <p class="card-text m-auto fw-bold fs-5"><?= htmlspecialchars($m['nama']) ?></p>
                                        <p class="card-text m-auto fw-bold fs-6">Rp.<?= number_format($m['harga'], 0, ',', '.') ?></p>
                                    </div>
                                    <form method="POST" class="mt-auto">
                                        <input type="hidden" name="aksi" value="tambah">
                                        <input type="hidden" name="id" value="<?= (int)$m['id_menu'] ?>">
                                        <button type="submit" class="add-to-cart" <?= $m['tersedia'] ? '' : 'disabled' ?>>
                                            <?= $m['tersedia'] ? 'Add To Cart' : 'Habis' ?>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

               <div id="panel-pesanan" class="panel-pesanan pos-scroll col-lg-5 col-xl-4 col-xxl-3 color-bg">
                    <div class="d-flex d-lg-none justify-content-between align-items-center px-3 py-2 border-bottom flex-shrink-0">
                        <h5 class="fw-bold m-0">Keranjang</h5>
                        <a href="#tutup" class="btn-close" aria-label="Tutup"></a>
                    </div>
                    <div class="panel-body p-3 d-flex flex-column flex-grow-1">
                        <div class="card color-box rounded-3 flex-grow-1 w-100 d-flex flex-column shadow-sm overflow-hidden">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h2 class="fs-4 fw-bold m-0 text-dark">Detail Pesanan</h2>
                                <form method="POST" class="m-0">
                                    <input type="hidden" name="aksi" value="kosongkan">
                                    <button type="submit" class="btn btn-s text-secondary border-0 p-1" title="Kosongkan Keranjang">
                                        <i class="fa-regular fa-trash-can fa-lg"></i>
                                    </button>
                                </form>
                            </div>

                            <div class="card-body overflow-y-auto flex-grow-1">
                                <?php if (empty($items)): ?>
                                    <p class="text-center text-muted mt-3">Keranjang masih kosong</p>
                                <?php endif; ?>

                                <?php foreach ($items as $it): ?>
                                <div class="card p-3 mb-3 border bg-white shadow-sm rounded-3">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                        <h6 class="fw-bold text-dark mb-0"><?= htmlspecialchars($it['nama']) ?></h6>
                                        <span class="fw-bold text-dark text-nowrap">Rp <?= number_format($it['subtotal'], 0, ',', '.') ?></span>
                                    </div>

                                    <form method="POST" class="d-flex justify-content-between align-items-center m-0">
                                        <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                                        <div class="d-inline-flex align-items-center border rounded-pill px-2 py-1 gap-3 bg-white">
                                            <button type="submit" name="aksi" value="minus" class="btn btn-sm p-0 border-0 fw-bold text-secondary" style="width: 20px; line-height: 1;">−</button>
                                            <span class="fw-bold text-dark small" style="min-width: 14px; text-align: center;"><?= $it['qty'] ?></span>
                                            <button type="submit" name="aksi" value="plus" class="btn btn-sm p-0 border-0 fw-bold text-secondary" style="width: 20px; line-height: 1;">+</button>
                                        </div>
                                        <button type="submit" name="aksi" value="hapus" class="btn btn-sm text-secondary p-0 border-0" title="Hapus item">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="card-footer mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Total Pembayaran</span>
                                    <span class="fw-bold text-dark fs-5">Rp <?= number_format($total, 0, ',', '.') ?></span>
                                </div>
                                <button type="button" class="add-to-cart w-100 py-2 fw-bold text-uppercase" data-bs-toggle="modal" data-bs-target="#modalBayar" <?= empty($items) ? 'disabled' : '' ?>>
                                    Proses Pembayaran
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sticky-bottom d-lg-none color-bg p-2 border-top" style="z-index: 1020;">
                <a href="#panel-pesanan" class="btn btn-coffee w-100 d-flex justify-content-between align-items-center fw-bold">
                    <span><i class="fas fa-cart-shopping me-2"></i>Keranjang (<?= (int)$jumlahitem ?>)</span>
                    <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
                </a>
            </div>
        </main>
    </div>
    <div class="modal fade" id="modalBayar" tabindex="-1" aria-labelledby="modalBayarLabel" aria-hidden="true">
        <div class="modal-dialog color-bg">
            <div class="modal-content fw-semibold">
                <div class="modal-header color-bg">
                    <h5 class="modal-title fw-bold" id="modalBayarLabel">Proses Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="aksi" value="bayar">

                        <div class="mb-3">
                            <label for="namaCustomer" class="form-label">Nama Customer</label>
                            <input type="text" class="form-control" id="namaCustomer" name="nama_customer"
                                   placeholder="Masukkan nama customer" maxlength="50" required>
                        </div>
                        <div class="mb-3">
                            <label for="noMeja" class="form-label">No. Meja</label>
                            <input type="number" class="form-control" id="noMeja" name="no_meja"
                                   placeholder="Masukkan nomor meja" min="1" required>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Total Pembayaran</span>
                            <span class="fw-bold fs-5">Rp <?= number_format($total, 0, ',', '.') ?></span>
                        </div>
                        <small class="text-muted d-block">Mode demo: pembayaran otomatis dianggap lunas.</small>

                        <div class="modal-footer mt-3">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-coffee">Bayar Sekarang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>