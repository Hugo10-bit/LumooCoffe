<?php
include 'db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
lumoo_restore_auth_session();

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0, private');
header('Pragma: no-cache');
header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');

function redirect_by_level($level, $justLoggedIn = false) {
    $suffix = $justLoggedIn ? '?notif=login_sukses' : '';
    if ($level === 'admin') {
        header('Location: admin/dashboard.php' . $suffix);
    } elseif ($level === 'pelanggan') {
        header('Location: user/dashboard_user.php' . $suffix);
    } else {
        header('Location: index.php');
    }
    exit;
}

// Sudah login? Langsung ke dashboard masing-masing
if (!empty($_SESSION['status_login'])) {
    redirect_by_level($_SESSION['level'] ?? '');
}

$error  = '';
$notice = '';
$pesan  = $_GET['pesan'] ?? '';
if ($pesan === 'logout')     $notice = 'You have been logged out. Please log in again.';
if ($pesan === 'login')      $notice = 'Please log in first to continue.';
if ($pesan === 'registered') $notice = 'Registration successful. Please log in.';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['user'] ?? '');
    $password = $_POST['pass'] ?? '';

    if (strlen($password) > 32) {
        $error = 'Password maksimal 32 karakter.';
    } elseif (!$conn) {
        // Fallback login saat database cloud belum dihubungkan (mode demo/preview)
        if ($username === 'LumooCoffe' && $password === 'lumo10') {
            session_regenerate_id(true);
            $_SESSION['id_login']     = 3;
            $_SESSION['level']        = 'admin';
            $_SESSION['status_login'] = true;
            $_SESSION['nama']         = 'LumooCoffe';
            $_SESSION['username']     = 'LumooCoffe';
            lumoo_save_auth_cookie(3, 'admin', 'LumooCoffe', 'LumooCoffe');
            redirect_by_level('admin', true);
        } elseif ($username === 'user' && $password === '123') {
            session_regenerate_id(true);
            $_SESSION['id_login']     = 5;
            $_SESSION['level']        = 'pelanggan';
            $_SESSION['status_login'] = true;
            $_SESSION['nama']         = 'User';
            $_SESSION['username']     = 'user';
            lumoo_save_auth_cookie(5, 'pelanggan', 'User', 'user');
            redirect_by_level('pelanggan', true);
        } else {
            $error = 'Incorrect username or password.';
        }
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM tb_admin WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        $valid = false;
        if ($row) {
            $stored = $row['password'];
            $isHash = !empty(password_get_info($stored)['algo']);

            if ($isHash && password_verify($password, $stored)) {
                $valid = true;
            } elseif (!$isHash && hash_equals($stored, $password)) {
                // Password lama masih teks biasa: terima sekali, lalu langsung diubah jadi hash
                $valid = true;
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $up = mysqli_prepare($conn, "UPDATE tb_admin SET password = ? WHERE admin_id = ?");
                mysqli_stmt_bind_param($up, 'si', $newHash, $row['admin_id']);
                mysqli_stmt_execute($up);
            }
        }

        if ($valid) {
            session_regenerate_id(true);
            $_SESSION['id_login']     = $row['admin_id'];
            $_SESSION['level']        = $row['level'];
            $_SESSION['status_login'] = true;
            $_SESSION['nama']         = $row['nama'] ?: $row['username'];
            $_SESSION['username']     = $row['username'];
            lumoo_save_auth_cookie($row['admin_id'], $row['level'], $_SESSION['nama'], $row['username']);
            redirect_by_level($row['level'], true);
        }

        $error = 'Incorrect username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Lumoo Coffee</title>
    <link rel="icon" type="image/png" href="img/LumooCoffe.png" />
    <link rel="apple-touch-icon" href="img/LumooCoffe.png" />
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Nunito:wght@400;600;700;800;900&family=Permanent+Marker&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime('style.css'); ?>" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
</head>
<body class="auth-page"<?php echo ($pesan === 'logout') ? ' data-logged-out="1"' : ''; ?>>

  <div class="auth-layout">
    <div class="auth-left">
      <img src="img/login.png" alt="Lumoo Club" class="auth-poster">
    </div>

    <div class="auth-right">
      <div class="auth-form-box">
        <h2>Login</h2>

        <?php if ($error): ?>
          <div class="auth-alert auth-alert-error" role="alert"><?php echo htmlspecialchars($error); ?></div>
        <?php elseif ($notice): ?>
          <div class="auth-alert" role="status"><?php echo htmlspecialchars($notice); ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
          <div class="auth-form-group">
            <label for="user" class="sr-only">Username</label>
            <input type="text" id="user" name="user" placeholder="Username" autocomplete="username"
                   value="<?php echo htmlspecialchars($_POST['user'] ?? ''); ?>" required>
          </div>

          <div class="auth-form-group">
            <label for="pass" class="sr-only">Password</label>
            <input type="password" id="pass" name="pass" placeholder="Password" autocomplete="current-password" maxlength="32" required>
          </div>

          <button type="submit" name="submit" class="auth-btn">Login</button>

          <div class="auth-footer-text">
            Don't have an account? <a href="register.php">Click here to register.</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="app.js?v=<?php echo filemtime('app.js'); ?>" defer></script>
  <?php if (!empty($error)): ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'error',
          title: 'Gagal Login',
          text: <?php echo json_encode($error); ?>,
          confirmButtonColor: '#dc2626',
          confirmButtonText: 'Coba Lagi'
        });
      }
    });
  </script>
  <?php endif; ?>
</body>
</html>
