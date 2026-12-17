<?php
    if (isset($_POST['buatmenu'])) {
        $n = $_POST['menu'];
        $k = $_POST['kategori'];
        $h = $_POST['harga'];
        $s = $_POST['stok'];

        $a = isset($_POST['tersedia']) ? true : false;
        $best = isset($_POST['bestseller']) ? true : false;
        $gambar = uploadgambar($_FILES['gambar'] ?? null);

        addmenu($n, $k, $h, $a, $best, $gambar, $s);
    }

    function uploadgambar($file) {
        if(!$file || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
        if($file['error'] !== UPLOAD_ERR_OK) die("Upload gagal (error code " . $file['error'] . ")");
        if($file['size'] > 2 * 1024 * 1024) die("Ukuran gambar maksimal 2 MB");

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if(!isset($allowed[$mime])) die("Format gambar harus JPG, PNG, WEBP");

        $direktori = __DIR__ . "/../uploads/menu/";
        if(!is_dir($direktori)) mkdir($direktori, 0755, true);

        $namaFile = bin2hex(random_bytes(8)) . "." . $allowed[$mime];
        if(!move_uploaded_file($file['tmp_name'], $direktori . $namaFile)) die("Gagal menyimpan file gambar");

        return $namaFile;
    }

    function addmenu($nmenu, $nktg, $hrg, $trsd, $bs, $gambar, $stok) {
        include 'database.php';

        $stmt = $conn->prepare("INSERT INTO menu (nama, kategori, harga, tersedia, best_seller, gambar, stok) VALUES (?, ?, ?, ?, ?, ?, ?)");
        // Gunakan 'i' untuk integer (0 atau 1) pada kolom boolean
            $stmt->bind_param("ssiiis", $nmenu, $nktg, $hrg, $trsd, $bs, $gambar, $stok);

        if ($stmt->execute()) {
            header("Location: ../menu-management.php");
            exit;
        } else {
            echo "Error: " . $stmt->error;
        }
        
        $stmt->close();
        $conn->close();
    }

    function getmenu() {
        include "database.php";
        
        $query = "SELECT * FROM menu ORDER BY id_menu ASC";
        $result = $conn->query($query);

        $nmenu = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $nmenu[] = $row;
            }
        }
        
        $conn->close();
        return $nmenu;
    }

    function createorder($nama, $meja, $cart) {
        include 'database.php';

        if(empty($cart)) return false;

        $stmt = $conn->prepare("INSERT INTO orders (nama_customer, no_meja, total, status_bayar, status_order) VALUES(?, ?, 0, 'Lunas', 'Diproses')");
        $stmt->bind_param("si", $nama, $meja);
        $stmt->execute();
        $idorder = $conn->insert_id;

        $stmtmenu = $conn->prepare("SELECT nama, harga FROM menu WHERE id_menu = ? AND tersedia = 1 AND stok > 0");
        $stmtitem = $conn->prepare("INSERT INTO order_items (id_order, id_menu, nama_menu, harga, qty) VALUES (?, ?, ?, ?, ?)");
        $stmtstok = $conn->prepare("UPDATE menu SET stok = stok - ? WHERE id_menu = ?");

        $total = 0;
        foreach($cart as $idmenu => $qty) {
            $idmenu = (int)$idmenu;
            $qty = (int)$qty;
            if($qty < 1) continue;

            $stmtmenu->bind_param("i", $idmenu);
            $stmtmenu->execute();
            $menu = $stmtmenu->get_result()->fetch_assoc();
            if(!$menu) continue;

            $stmtitem->bind_param("iisii", $idorder, $idmenu, $menu['nama'], $menu['harga'], $qty);
            $stmtitem->execute();
            $total += $menu['harga'] * $qty;

            $stmtstok->bind_param("ii", $qty, $idmenu);
            $stmtstok->execute();
        }

        $stmttotal = $conn->prepare("UPDATE orders SET total = ? WHERE id_order = ?");
        $stmttotal->bind_param("ii", $total, $idorder);
        $stmttotal->execute();

        return $idorder;
    }

    function getorders($status = 'Diproses') {
        include 'database.php';

        $stmt = $conn->prepare("SELECT o.id_order, o.nama_customer, o.no_meja, o.total, o.status_bayar, o.created_at, i.nama_menu, i.qty FROM orders o JOIN order_items i ON i.id_order = o.id_order WHERE o.status_order = ? ORDER BY o.id_order ASC, i.id_item ASC");
        $stmt->bind_param("s", $status);
        $stmt->execute();
        $result = $stmt->get_result();

        $orders = [];
        while($row = $result->fetch_assoc()) {
            $id = $row['id_order'];
            if(!isset($orders[$id])) {
                $orders[$id] = [
                    'id_order' => $id,
                    'nama_customer' => $row['nama_customer'],
                    'no_meja' => $row['no_meja'],
                    'total' => $row['total'],
                    'status_bayar' => $row['status_bayar'],
                    'created_at' => $row['created_at'],
                    'items' => [],
                ];
            }
            $orders[$id]['items'][] = ['nama' => $row['nama_menu'], 'qty' => $row['qty']];
    }

    $stmt->close();
    $conn->close();
        return array_values($orders);
    }
    
    if(isset($_POST['login'])) {
        $usn = $_POST['username'];
        $pass = $_POST['password'];
        $userrole = $_POST['role'];

        addusers($usn, $pass, $userrole);
    }

    function selesaikanorder($idOrder){
        include "database.php";
    
        $stmt = $conn->prepare("UPDATE orders SET status_order = 'Selesai' WHERE id_order = ? AND status_order = 'Diproses'");
        $stmt->bind_param("i", $idOrder);
        $ok = $stmt->execute() && $stmt->affected_rows > 0;

        $stmt->close();
        $conn->close();
        return $ok;
    }
    
    if(isset($_POST['login'])) {
        $usn = $_POST['username'];
        $pass = $_POST['password'];
        $userrole = $_POST['role'];

        addusers($usn, $pass, $userrole);
    }
    

    function addusers($uname, $pswd, $roles) {
        include "database.php";

        $hash_passwd = password_hash($pswd, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (username, password, role) VALUES ('$uname', '$hash_passwd', '$roles')";

        if($conn->query($query) === TRUE) {
            header("Location: user-management.php");
            exit;
        } else {
            echo "Error: " . $query . "<br>" , $conn->error;
        }
    }

    if(isset($_POST['hapususer'])) {
        $id = (int)$_POST['hapususer'];
        hapususers($id);
    }

    function hapususers($id) {
        include "database.php";
        $query = "DELETE FROM users WHERE id = $id";
        if($conn->query($query) === TRUE) {
            header("Location: ../user-management.php");
            exit;
        } else {
            echo "Error: " . $query . "<br>" , $conn->error;
        }
    }

    if(isset($_POST['edituser'])) {
        $id = $_POST['id_user'];
        $uname = $_POST['username'];
        $pswd = $_POST['password'];
        $roles = $_POST['role'];

        editusers($id, $uname, $pswd, $roles);
    }

    function showpassword($id) {
        include "database.php";
        $query = "SELECT password FROM users WHERE id = $id";
        $result = $conn->query($query);
        if($result && $row = $result->fetch_assoc()) {
            return $row['password'];
        }
    }

    function editusers($id, $uname, $pswd, $roles) {
        include 'database.php';

        if(!empty($pswd)) {
            $hash_passwd = password_hash($pswd, PASSWORD_DEFAULT);
            $query = "UPDATE users SET username = '$uname', password = '$hash_passwd', role = '$roles' WHERE id = $id";
        } else {
            $query = "UPDATE users SET username = '$uname', role = '$roles' WHERE id = $id";
        }

        if($conn->query($query) === TRUE) {
            header("Location: ../user-management.php");
            exit;
        } else {
            echo "Error: " . $query . "<br>" , $conn->error;
        }
    }

    function getusers() {
        include "database.php";
        $query = "SELECT id, username, role, password FROM users ORDER BY id ASC";
        $result = $conn->query($query);

        $users = [];
        if($result) {
            while($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
        }
        return $users;
    }

    if (isset($_POST['editmenu'])) {
        $id   = (int)$_POST['id_menu'];
        $n    = $_POST['menu'];
        $k    = $_POST['kategori'];
        $h    = (int)$_POST['harga'];
        $s    = (int)$_POST['stok'];
        $a    = isset($_POST['tersedia']) ? 1 : 0;
        $best = isset($_POST['bestseller']) ? 1 : 0;
        $gambar = uploadgambar($_FILES['gambar'] ?? null);

        editmenu($id, $n, $k, $h, $a, $best, $gambar, $s);
    }

    function editmenu($id, $nmenu, $nktg, $hrg, $trsd, $bs, $gambar, $stok) {
        include 'database.php';

        if ($gambar !== null) {
            $q = $conn->prepare("SELECT gambar FROM menu WHERE id_menu = ?");
            $q->bind_param("i", $id);
            $q->execute();
            $lama = $q->get_result()->fetch_assoc()['gambar'] ?? null;
            $q->close();

            $stmt = $conn->prepare("UPDATE menu SET nama = ?, kategori = ?, harga = ?, tersedia = ?, best_seller = ?, gambar = ?, stok = ? WHERE id_menu = ?");
            $stmt->bind_param("ssiiisi", $nmenu, $nktg, $hrg, $trsd, $bs, $gambar, $stok, $id);
        } else {
            $stmt = $conn->prepare("UPDATE menu SET nama = ?, kategori = ?, harga = ?, tersedia = ?, best_seller = ?, stok = ? WHERE id_menu = ?");
            $stmt->bind_param("ssiiiii", $nmenu, $nktg, $hrg, $trsd, $bs, $stok, $id);
        }

        if ($stmt->execute()) {
            if (!empty($lama)) {
                $path = __DIR__ . "/../uploads/menu/" . basename($lama);
                if (is_file($path)) unlink($path);
            }
            $stmt->close();
            $conn->close();
            header("Location: ../menu-management.php");
            exit;
        }

        echo "Error: " . $stmt->error;
        $stmt->close();
        $conn->close();
    }

    if (isset($_POST['hapusmenu'])) {
        $id = $_POST['id_menu'];
        hapusmenu($id);
    }

    function hapusmenu($id) {
        include 'database.php';

        $stmt = $conn->prepare('DELETE FROM menu WHERE id_menu = ?');
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header('Location: ../menu-management.php');
            exit;
        }

        $stmt->close();
        $conn->close();
    }

    function handlelogin($usn, $pswd) {
        include 'database.php';

        $stmt = $conn->prepare("SELECT username, password, role FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $usn);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$user) {
            return false;
        }

        if (!password_verify($pswd, $user['password'])) {
            return false; 
        }

        return ['username' => $user['username'], 'role' => $user['role']];
    }

    function headertitle() {
        $title = [
            'pos.php' => 'POS',
            'incoming-order.php' => 'Incoming Order',
            'menu-management.php' => 'Menu Management',
            'order-history.php' => 'Order History',
            'user-management.php' => 'User Management',
        ];
        return $title;
    }

    function getorderhistory() {
        include 'database.php';

        $sql = "SELECT o.id_order, o.nama_customer, o.no_meja, o.total, o.created_at,
                       GROUP_CONCAT(CONCAT(i.qty, 'x ', i.nama_menu) SEPARATOR ', ') AS menu
                FROM orders o
                JOIN order_items i ON i.id_order = o.id_order
                WHERE o.status_order = 'Selesai'
                GROUP BY o.id_order
                ORDER BY o.total ASC";
        $result = $conn->query($sql);

        $orders = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $orders[] = $row;
            }
        }

        $conn->close();
        return $orders;
    }

    if(isset($_POST['undoorder'])) {
        $idOrder = (int)$_POST['undoorder'];
        undoorder($idOrder);
    }
    function undoorder($id) {
        include 'database.php';

        $stmt = $conn->prepare("UPDATE orders SET status_order = 'Diproses' WHERE id_order = ? AND status_order = 'Selesai'");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $stmt->close();
        $conn->close();
        header('Location: ../order-history.php');
        exit;
    }

    function mejaterisi($meja) {
        include 'database.php';

        $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM orders WHERE no_meja = ?  AND status_order = 'Diproses'");
        $stmt->bind_param("i", $meja);
        $stmt->execute();
        $count = $stmt->get_result()->fetch_assoc()['count'];

        $stmt->close();
        $conn->close();
        return $count > 0;
    }

    function aksikeranjang($aksi, $id, $menuById) {
        switch($aksi) {
            case 'tambah':
                if(isset($menuById[$id]) && $menuById[$id]['tersedia'] && $menuById[$id]['stok'] > 0) {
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
        }
    }

    function prosesbayar($nama, $meja, $cart) {
        if($nama === '' || mb_strlen($nama) > 50 || $meja < 1) {
            return ['danger', 'Nama customer dan nomor meja wajib diisi dengan benar.'];
        }
        if(empty($cart)) {
            return ['danger', 'Keranjang masih kosong.'];
        }
        if(mejaterisi($meja)) {
            return ['danger', 'Nomor meja sudah digunakan.'];
        }

        $idOrder = createorder($nama, $meja, $cart);
        if(!$idOrder) {
            return ['danger', 'Gagal membuat pesanan. Silahkan coba lagi.'];
        }

        return ['success', 'Pembayaran berhasil (demo). Pesanan No ' . str_pad($idOrder, 3, '0', STR_PAD_LEFT) . ' atas nama ' . $nama . ' masuk ke Incominc Orders.'];
    }
?>