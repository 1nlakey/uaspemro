<?php
    require_once 'auth.php';
    include 'config/eksekusi.php';

    if(isset($_SESSION['user'])) {
        $direct = halamanawal($_SESSION['user']['role']);
        if($direct !== null) {
            header("Location: ". $direct);
            exit;
        }
    }

    $error = '';
    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
        $user = handlelogin(trim($_POST['username']), $_POST['password']);

        if(!$user) {
            $error = 'Username atau Password salah';
        } elseif (halamanawal($user['role']) === null) {
            $error = 'Role "' . $user['role'] . '" belum punya akses ke aplikasi';
        } else {
            session_regenerate_id(true);
            $_SESSION['user'] = $user;
            header("Location: " . halamanawal($user['role']));
            exit;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel=>
    <title>Perintis Coffee - Login</title>
    <style>
        @import url('https://fonts.cdnfonts.com/css/footlight-mt-pro');
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #e9e0cb;
            font-family: 'Footlight MT', sans-serif;
            margin: 0;
        }
        form {
            display: flex;
            flex-direction: column;
            width: 300px;
            padding: 40px;
            background-color: #f4eee3;
            border: 1px solid #221812;
            border-radius: 20px;
        }
        .input-group {
            display: flex;
            flex-direction: column;
            width: 100%;
            margin-bottom: 15px;
        }
        label {
            margin-bottom: 5px;
            color: #221812;
            text-align: left;
            font-size: 18px;
        }
        .input-field {
            position: relative;
            display: flex;
            align-items: center;
        }
        input {
            width: 100%;
            padding: 10px 10px 10px 35px;
            border: 1px solid #221812;
            border-radius: 10px;
            box-sizing: border-box;
            background-color: #fff;
            font-size: 13px;
        }
        .input-field i {
            position: absolute;
            left: 12px;
            color: maroon;
            pointer-events: none;
            font-size: 14px;
        }
        button {
            padding: 10px;
            background-color: maroon;
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-family: 'Footlight MT', sans-serif;
            font-size: 20px;
            margin-top: 10px;
        }
        button:hover {
            background-color: #cf0e2f;
        }
        h1 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
            color: #221812;
            font-weight: normal;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <form action="login.php" method="POST">
            <h1>LOGIN</h1>
            <?php if($error !== ''): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <div class="input-group">
                <label for="username">Username:</label>
                <div class="input-field">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" id="username" name="username" placeholder="mufid_barista" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>
            </div>
            <div class="input-group">
                <label for="password">Password:</label>
                <div class="input-field">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
                </div>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html> 