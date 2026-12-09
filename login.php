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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <title>Perintis Coffee - Login</title>
</head>
<body class="color-bg" style="font-family: 'Cormorant Garamond', serif;">
    <div class="container d-flex justify-content-center align-items-center min-vh-100 py-4">
        <form action="login.php" method="POST" class="color-box rounded-4 p-4 p-sm-5 w-100" style="max-width: 420px; border: 1px solid var(--font-color);">
            <h1 class="text-center fw-normal fs-2 mb-4" style="color: var(--font-color);">LOGIN</h1>

            <?php if($error !== ''): ?>
                <div class="alert alert-danger py-2" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="mb-3">
                <label for="username" class="form-label fs-5">Username:</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 rounded-start-3"
                          style="border-color: var(--font-color); color: var(--button-color);">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input type="text" id="username" name="username"
                           class="form-control border-start-0 rounded-end-3 shadow-none"
                           style="border-color: var(--font-color);"
                           placeholder="Masukkan username"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fs-5">Password:</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 rounded-start-3"
                          style="border-color: var(--font-color); color: var(--button-color);">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" id="password" name="password"
                           class="form-control border-start-0 rounded-end-3 shadow-none"
                           style="border-color: var(--font-color);"
                           placeholder="Masukkan kata sandi" required>
                </div>
            </div>

            <button type="submit" class="btn btn-coffee w-100 fs-5 mt-2">Login</button>
        </form>
    </div>
</body>
</html>