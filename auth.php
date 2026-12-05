<?php
    if(session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    function akseshalaman() {
        return [
            'pos.php' => ['Super Admin', 'Admin', 'Kasir'],
            'incoming-order.php' => ['Super Admin', 'Admin', 'Barista'],
            'menu-management.php' => ['Super Admin', 'Admin', 'Owner'],
            'order-history.php' => ['Super Admin', 'Admin', 'Owner', 'Kasir'],
            'user-management.php' => ['Super Admin'],
        ];
    }

    function rolesidebar() {
        return ['Super Admin', 'Admin', 'Owner', 'Kasir', 'Barista'];
    }

    function punyasidebar() {
        $role = $_SESSION['user']['role'] ?? null;
        return in_array($role, rolesidebar(), true);
    }

    function menunavigasi() {
        return [
            'pos.php' => ['fa-cash-register', 'POS'],
            'incoming-order.php' => ['fa-bell', 'Incoming Order'],
            'menu-management.php' => ['fa-utensils', 'Menu Management'],
            'order-history.php' => ['fa-file-invoice', 'Order History'],
            'user-management.php' => ['fa-users', 'User Management'],
        ];
    }

    function halamanawal($role) {
        $awal = [
            'Super Admin' => 'user-management.php',
            'Admin' => 'menu-management.php',
            'Owner' => 'order-history.php',
            'Kasir' => 'pos.php',
            'Barista' => 'incoming-order.php'
        ];
        return $awal[$role] ?? null;
    }

    function bolehakses($halaman) {
        $role = $_SESSION['user']['role'] ?? null;

        if($role === null) return false;
        return in_array($role, akseshalaman()[$halaman] ?? [], true);
    }

    function wajibakses($halaman) {
        $user = $_SESSION['user'] ?? null;

        if(!$user) {
            header("Location: login.php");
            exit;
        }

        if(!bolehakses($halaman)) {
            $tujuan = halamanawal($user['role']);

            if($tujuan === null) {
                $_SESSION = [];
                session_destroy();
                header("Location: login.php");
                exit;
            }

            header("Location: ". $tujuan);
            exit;
        }
    }
?>
    