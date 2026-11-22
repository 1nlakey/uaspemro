<?php
if (isset($_POST['simpanmenu'])) {
    $n = $_POST['menu'];
    $k = $_POST['kategori'];
    $h = $_POST['harga'];
    
    // Konversi checkbox ke boolean (1 atau 0)
    $a = isset($_POST['tersedia']) ? true : false;
    $best = isset($_POST['bestseller']) ? true : false;

    simpanm($n, $k, $h, $a, $best);
}

function simpanm($nmenu, $nktg, $hrg, $trsd, $bs) {
    include 'database.php';

    $stmt = $conn->prepare("INSERT INTO menu (nama, kategori, harga, tersedia, best_seller) VALUES (?, ?, ?, ?, ?)");
    // Gunakan 'i' untuk integer (0 atau 1) pada kolom boolean
    $stmt->bind_param("ssiii", $nmenu, $nktg, $hrg, $trsd, $bs);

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
?>