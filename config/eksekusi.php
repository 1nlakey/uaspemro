<?php
    if (isset($_POST['simpanmenu'])) {
        $n = $_POST['menu'];
        $k = $_POST['kategori'];
        $h = $_POST['harga'];
        
        // Konversi checkbox ke boolean (1 atau 0)
        $a = isset($_POST['tersedia']) ? true : false;
        $best = isset($_POST['bestseller']) ? true : false;
        $gambar = uploadGambar($_FILES['gambar'] ?? null);

        simpanm($n, $k, $h, $a, $best, $gambar);
    }

    function uploadGambar($file) {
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
    function simpanm($nmenu, $nktg, $hrg, $trsd, $bs, $gambar) {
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
    
    if(isset($_POST['login'])) {
        $usn = $_POST['username'];
        $pass = $_POST['password'];
        $userrole = $_POST['role'];

        addusers($usn, $pass, $userrole);
    }

    function addusers($uname, $pswd, $roles) {
        include "database.php";
        $query = "INSERT INTO users (username, password, role) VALUES ('$uname', '$pswd', '$roles')";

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
?>