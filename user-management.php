 <?php 
   require_once 'auth.php';
   wajibakses('user-management.php');
   include 'config/eksekusi.php';
   $users = getusers();

   $edituser = null;
   if(isset($_POST['edituserid'])) {
       foreach($users as $u) {
           if((int)$u['id'] === (int)$_POST['edituserid']) {
               $edituser = $u;
               break;
           }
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <title>Management User</title>
</head>
<body style="font-family: 'Cormorant Garamond', serif;">
    <div class="d-flex min-vh-100">
        <?php include 'sidebar.php'; ?>
        <main class="flex-grow-1 d-flex flex-column" style="min-width: 0;">
            <?php include 'header.php'; ?>
            <div class="flex-grow-1 py-4 px-3 px-md-4 color-bg">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card color-box rounded-4 p-3 h-100 d-flex flex-column" style="border: 1px solid var(--font-color);">
                                <form method="post" action="" class="d-flex flex-column flex-grow-1">
                                    <h2 class="mb-3">Tambah User</h2>

                                    <div class="d-flex flex-column gap-3">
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
                        <?php if($edituser): ?>
                            <div class="modal fade show" style="display:block;" tabindex="-1" role="dialog" aria-modal="true">
                                <div class="modal-dialog color-bg">
                                    <div class="modal-content fw-semibold">
                                        <div class="modal-header color-bg">
                                            <h5 class="modal-title fw-bold">Edit User</h5>
                                            <a href="user-management.php" class="btn-close" aria-label="Close"></a>
                                        </div>
                                        <form action="config/eksekusi.php" method="POST">
                                            <div class="modal-body">
                                                <input type="hidden" name="id_user" value="<?= (int)$edituser['id'] ?>">

                                                <div class="mb-3">
                                                    <label for="editUsername" class="form-label">Username</label>
                                                    <input type="text" class="form-control" id="editUsername" name="username"
                                                        value="<?= htmlspecialchars($edituser['username']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="editPassword" class="form-label">Password</label>
                                                    <input type="password" class="form-control" id="editPassword" name="password">
                                                    <div class="form-text">Kosongkan jika tidak ingin mengganti password.</div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="editRole" class="form-label">Role</label>
                                                    <select class="form-select" id="editRole" name="role" required>
                                                        <?php foreach(['Super Admin','Admin','Owner','Barista','Kasir'] as $r): ?>
                                                            <option value="<?= $r ?>" <?= $edituser['role'] === $r ? 'selected' : '' ?>><?= $r ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" name="edituser" class="btn btn-coffee text-white">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-backdrop fade show"></div>
                        <?php endif; ?>
                        <div class="col-md-6">
                            <div class=" card color-box rounded-4 p-3 h-100 position-relative" style="border: 1px solid var(--font-color);">
                                <div style="max-height:320px; overflow-y: auto;">
                                    <table class="w-100 align-middle text-center">
                                        <thead class="kepala">
                                            <tr class="list-user">
                                                <th>Username</th>
                                                <th>Role</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(empty($users)): ?>
                                                <tr>
                                                    <td colspan="4" class="text-center py-3">Belum ada data user.</td>
                                                </tr>
                                            <?php else: ?>
                                                <?php foreach($users as $u): ?>
                                                    <tr class="list-user">
                                                        <td><?= htmlspecialchars($u['username']) ?></td>
                                                        <td><?= htmlspecialchars($u['role']) ?></td>
                                                        <td>
                                                            <form action="" method="POST" class="d-inline">
                                                                <button type="submit" name="edituserid" value="<?= (int)$u['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                                    <i class="bi bi-pencil"></i>
                                                                </button>
                                                            </form>
                                                            <form action="config/eksekusi.php" method="POST" class="d-inline" onsubmit="return confirm('Apakah anda yakin ingin menghapus user ini?');">
                                                                <input type="hidden" name="hapususer" value="<?= (int)$u['id'] ?>">
                                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </form>
                                                        </td>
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
        </main>    
    </div>
</body>
</html>