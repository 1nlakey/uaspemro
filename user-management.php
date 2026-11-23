 <?php 
   require_once 'auth.php';
   wajibakses('user-management.php');
   include 'config/eksekusi.php';
   $users = getusers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <title>Management User</title>
</head>
<body style="font-family: 'Cormorant Garamond', serif;">
    <div class="d-flex min-vh-100">
        <?php include 'sidebar.php'; ?>
        <main class="flex-grow-1 d-flex flex-column" style="min-width: 0";>
            <header class="page-header d-flex align-items-center px-4" style="height: 80px; background-color: var(--font-color); color: #fff;">
                <h1 class="page-title m-2 fs-1 fw-bold">Management User</h1>
                <?php include 'header-actions.php'; ?>
            </header>
            <div class="flex-grow-1 py-5 px-3 color-bg">
                <!-- <div class="card color-box h-75" style="border-radius: 10px 10px 0 0;"> -->
                    <div class="row p-3">
                        <div class="col-md-6">
                            <div class="card color-box rounded-4 p-3 h-100 d-flex flex-column" style="border: 1px solid var(--font-color);">
                                <form method="post" action="" class="d-flex flex-column flex-grow-1">
                                    <h2 class="mb-3">Tambah User</h2>

                                    <div class="d-flex flex-column gap-3">
                                        <!-- Username -->
                                        <div>
                                            <label for="username" class="form-label mb-1"><b>Username</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0 rounded-start-3"
                                                    style="border-color: var(--font-color); color: var(--button-color);">
                                                    <i class="fa-solid fa-user"></i>
                                                </span>
                                                <input type="text" id="username" name="username"
                                                    class="form-control border-start-0 rounded-end-3 shadow-none"
                                                    style="border-color: var(--font-color);"
                                                    placeholder="Masukkan username" required>
                                            </div>
                                        </div>

                                        <!-- Password -->
                                        <div>
                                            <label for="password" class="form-label mb-1"><b>Password</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0 rounded-start-3"
                                                    style="border-color: var(--font-color); color: var(--button-color);">
                                                    <i class="fa-solid fa-lock"></i>
                                                </span>
                                                <input type="password" id="password" name="password"
                                                    class="form-control border-start-0 rounded-end-3 shadow-none"
                                                    style="border-color: var(--font-color);"
                                                    placeholder="Masukkan password" required>
                                            </div>
                                        </div>

                                        <!-- Role -->
                                        <div>
                                            <label for="role" class="form-label mb-1"><b>Role</b></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0 rounded-start-3"
                                                    style="border-color: var(--font-color); color: var(--button-color);">
                                                    <i class="fa-solid fa-user-tag"></i>
                                                </span>
                                                <select id="role" name="role"
                                                        class="form-select border-start-0 rounded-end-3 shadow-none"
                                                        style="border-color: var(--font-color);" required>
                                                    <option value="" disabled selected>Pilih Role</option>
                                                    <option value="Super Admin">Super Admin</option>
                                                    <option value="Admin">Admin</option>
                                                    <option value="Owner">Owner</option>
                                                    <option value="Barista">Barista</option>
                                                    <option value="Kasir">Kasir</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2 mt-auto pt-4">
                                        <button type="submit" name="login" class="btn btn-coffee w-50 text-white">
                                            <i class="fa-solid fa-floppy-disk"></i>
                                        </button>
                                        <button type="reset" class="btn btn-coffee-outline w-50">
                                            <i class="fa-solid fa-rotate"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>   
                        </div>
                        <div class="col-md-6">
                            <div class=" card color-box rounded-4 p-3 h-100 position-relative" style="border: 1px solid var(--font-color);">
                                <div style="max-height:320px; overflow-y: auto;">
                                    <table class="w-100">
                                        <thead class="kepala">
                                            <tr class="list-user">
                                                <th>Username</th>
                                                <th>Password</th>
                                                <th>Role</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(empty($users)): ?>
                                                <tr>
                                                    <td colspan="3" class="text-center py-3">Belum ada data user.</td>
                                                </tr>
                                            <?php else: ?>
                                                <?php foreach($users as $u): ?>
                                                    <tr class="list-user">
                                                        <td><?= htmlspecialchars($u['username']) ?></td>
                                                        <td>********</td>
                                                        <td><?= htmlspecialchars($u['role']) ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>  
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>    
    </div>
</body>
</html>