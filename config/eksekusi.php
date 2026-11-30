<?php
    if (isset($_POST['buatmenu'])) {
        $n = $_POST['menu'];
        $k = $_POST['kategori'];
        $h = $_POST['harga'];
        
        // Konversi checkbox ke boolean (1 atau 0)
        $a = isset($_POST['tersedia']) ? true : false;
        $best = isset($_POST['bestseller']) ? true : false;
        $gambar = uploadgambar($_FILES['gambar'] ?? null);

        addmenu($n, $k, $h, $a, $best, $gambar);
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

    function addmenu($nmenu, $nktg, $hrg, $trsd, $bs, $gambar) {
        include 'database.php';

        $stmt = $conn->prepare("INSERT INTO menu (nama, kategori, harga, tersedia, best_seller, gambar) VALUES (?, ?, ?, ?, ?, ?)");
        // Gunakan 'i' untuk integer (0 atau 1) pada kolom boolean
            $stmt->bind_param("ssiiis", $nmenu, $nktg, $hrg, $trsd, $bs, $gambar);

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

        $conn->begin_transaction();
        try {
            $id = array_map('intval', array_keys($cart));
            $in = implode(',', $id);
            $result = $conn->query("SELECT id_menu, nama, harga, tersedia FROM menu WHERE id_menu IN ($in)");

            $menu = [];
            while($r = $result->fetch_assoc()) {
                $menu[(int)$r['id_menu']] = $r;
            }

            $total = 0;
            $baris = [];
            foreach($cart as $id => $qty) {
                $id = (int)$id;
                $qty = (int)$qty;
                if($qty < 1 || !isset($menu[$id]) || !$menu[$id]['tersedia']) continue;

                $harga = (int)$menu[$id]['harga'];
                $total += $harga * $qty;
                $baris[] = ['id' => $id, 'nama' => $menu[$id]['nama'], 'harga' => $harga, 'qty' => $qty];
            }

            if(empty($baris)) throw new Exception("Tidak ada item yang valid");

            $stmt = $conn->prepare("INSERT INTO orders (nama_customer, no_meja, total, status_bayar, status_order) VALUES (?, ?, ?, 'Lunas', 'Diproses')");
            $stmt->bind_param("sii", $nama, $meja, $total);
            if(!$stmt->execute()) throw new Exception($stmt->error);
            $idOrder = $conn->insert_id;
            $stmt->close();

            $stmtItem = $conn->prepare("INSERT INTO order_items (id_order, id_menu, nama_menu, harga, qty) VALUES (?, ?, ?, ?, ?)");
            foreach($baris as $b) {
                $stmtItem->bind_param("iisii", $idOrder, $b['id'], $b['nama'], $b['harga'], $b['qty']);
                if(!$stmtItem->execute()) throw new Exception($stmtItem->error);
            }
            $stmtItem->close();
            $conn->commit();
            $conn->close();
            return $idOrder;
        } catch(Throwable $e) {
            $conn->rollback();
            $conn->close();
            return false;
        }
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

    function getusers() {
        include "database.php";
        $query = "SELECT id, username, role FROM users ORDER BY id ASC";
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
        $a    = isset($_POST['tersedia']) ? 1 : 0;
        $best = isset($_POST['bestseller']) ? 1 : 0;
        $gambar = uploadgambar($_FILES['gambar'] ?? null); // null jika tidak ada file baru

        editmenu($id, $n, $k, $h, $a, $best, $gambar);
    }

    function editmenu($id, $nmenu, $nktg, $hrg, $trsd, $bs, $gambar) {
        include 'database.php';

        if ($gambar !== null) {
            // Ambil nama gambar lama untuk dihapus setelah update berhasil
            $q = $conn->prepare("SELECT gambar FROM menu WHERE id_menu = ?");
            $q->bind_param("i", $id);
            $q->execute();
            $lama = $q->get_result()->fetch_assoc()['gambar'] ?? null;
            $q->close();

            $stmt = $conn->prepare("UPDATE menu SET nama = ?, kategori = ?, harga = ?, tersedia = ?, best_seller = ?, gambar = ? WHERE id_menu = ?");
            $stmt->bind_param("ssiiisi", $nmenu, $nktg, $hrg, $trsd, $bs, $gambar, $id);
        } else {
            // Tidak ada gambar baru: kolom gambar tidak disentuh
            $stmt = $conn->prepare("UPDATE menu SET nama = ?, kategori = ?, harga = ?, tersedia = ?, best_seller = ? WHERE id_menu = ?");
            $stmt->bind_param("ssiiii", $nmenu, $nktg, $hrg, $trsd, $bs, $id);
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

        $stmt = $conn->prepare('DELETE FROM menu WHERE id_menu = $id');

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
        
        $verify = password_verify($pswd, $user['password']);
        if ($verify) {
            return ['username' => $user['username'], 'role' => $user['role']];
        } else {
            return false;
        }
    }
?>