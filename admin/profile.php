<?php 
include ('session.php');
$d = (object) $user_row;

$profile_error = '';
if (isset($_POST['submit'])) {
    $nama   = ucwords(trim($_POST['nama'] ?? ''));
    $user   = trim($_POST['user'] ?? '');
    $hp     = trim($_POST['hp'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $alamat = ucwords(trim($_POST['alamat'] ?? ''));

    if (!$conn) {
        $_SESSION['nama'] = $nama;
        header('Location: profile.php?notif=demo_mode');
        exit;
    }

    $cek = mysqli_prepare($conn, "SELECT admin_id FROM tb_admin WHERE username = ? AND admin_id <> ? LIMIT 1");
    mysqli_stmt_bind_param($cek, 'si', $user, $d->admin_id);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if (mysqli_stmt_num_rows($cek) > 0) {
        $profile_error = 'Username is already taken.';
    } else {
        $up = mysqli_prepare($conn, "UPDATE tb_admin SET admin_name = ?, username = ?, telpon = ?, email = ?, alamat = ? WHERE admin_id = ?");
        mysqli_stmt_bind_param($up, 'sssssi', $nama, $user, $hp, $email, $alamat, $d->admin_id);

        if (mysqli_stmt_execute($up)) {
            $_SESSION['nama'] = $nama;
            header('Location: profile.php?notif=profile_sukses');
            exit;
        } else {
            $profile_error = 'Failed to update profile: ' . mysqli_error($conn);
        }
    }
}

if (isset($_POST['ubah_password'])) {
    $pass1 = $_POST['pass1'] ?? '';
    $pass2 = $_POST['pass2'] ?? '';

    if ($pass2 !== $pass1) {
        $profile_error = 'Confirm New Password does not match.';
    } else {
        if (!$conn) {
            header('Location: profile.php?notif=demo_mode');
            exit;
        }

        $hash = password_hash($pass1, PASSWORD_DEFAULT);
        $up = mysqli_prepare($conn, "UPDATE tb_admin SET password = ? WHERE admin_id = ?");
        mysqli_stmt_bind_param($up, 'si', $hash, $d->admin_id);

        if (mysqli_stmt_execute($up)) {
            header('Location: profile.php?notif=password_sukses');
            exit;
        } else {
            $profile_error = 'Failed to update password: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Profile | Lumoo Admin</title>
    <link rel="stylesheet" type="text/css" href="styleadmin.css?v=<?php echo filemtime('styleadmin.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <div><i class="fas fa-bars" style="margin-right: 15px; cursor: pointer; color: #382814;"></i> Admin Profile</div>
            <div class="header-right">
                <?php include 'header_profile.php'; ?>
            </div>
        </div>
        <div class="sidebar">
            <div class="sidebar-title"><b>LumooCoffee</b></div>
            <ul>
                <?php include 'sidebar.php' ?>
            </ul>
        </div>

        <div class="section">
            <div class="container">
                <div style="margin-bottom: 25px;">
                    <h2 class="card-title">Profile Settings</h2>
                    <p class="muted">Manage your administrator account credentials and contact info.</p>
                </div>

                <?php if ($profile_error !== ''): ?>
                <div style="margin-bottom: 20px; padding: 14px 18px; border-radius: 12px; background: #fdecea; color: #a12a1b; font-weight: 700; font-size: 14px;" role="alert">
                    <?php echo htmlspecialchars($profile_error); ?>
                </div>
                <?php endif; ?>

                <form id="contact" action="" method="post" style="margin-bottom: 30px;">
                    <h3 style="margin-top:0; color:#382814; font-size:20px;"><i class="fas fa-user-shield"></i> Account Information</h3>
                    
                    <fieldset>
                        <label style="font-weight:700; color:#382814; display:block; margin-bottom:8px;">Full Name</label>
                        <input type="text" name="nama" placeholder="Full Name" class="form-control" value="<?php echo htmlspecialchars($d->admin_name ?? $d->nama ?? 'LumooCoffe'); ?>" required>
                    </fieldset>
                    <fieldset>
                        <label style="font-weight:700; color:#382814; display:block; margin-bottom:8px;">Username</label>
                        <input type="text" name="user" placeholder="Username" class="form-control" value="<?php echo htmlspecialchars($d->username ?? 'LumooCoffe'); ?>" required>
                    </fieldset>
                    <fieldset>
                        <label style="font-weight:700; color:#382814; display:block; margin-bottom:8px;">Phone Number</label>
                        <input type="text" name="hp" placeholder="Phone Number" class="form-control" value="<?php echo htmlspecialchars($d->telpon ?? '081234567890'); ?>" required>
                    </fieldset>
                    <fieldset>
                        <label style="font-weight:700; color:#382814; display:block; margin-bottom:8px;">Email Address</label>
                        <input type="email" name="email" placeholder="Email" class="form-control" value="<?php echo htmlspecialchars($d->email ?? 'lumoo_coffee@gmail.com'); ?>" required>
                    </fieldset>
                    <fieldset>
                        <label style="font-weight:700; color:#382814; display:block; margin-bottom:8px;">Address</label>
                        <input type="text" name="alamat" placeholder="Address" class="form-control" value="<?php echo htmlspecialchars($d->alamat ?? 'Lumoo Coffee'); ?>" required>
                    </fieldset>
                    <fieldset style="margin-top: 20px;">
                        <button name="submit" type="submit" id="contact-submit" data-submit="...Sending"><i class="fas fa-save"></i> Update Profile</button>
                    </fieldset>
                </form>

                <form id="password-form" action="" method="post">
                    <h3 style="margin-top:0; color:#382814; font-size:20px;"><i class="fas fa-key"></i> Change Password</h3>
                    <fieldset>
                        <label style="font-weight:700; color:#382814; display:block; margin-bottom:8px;">New Password</label>
                        <input type="password" name="pass1" placeholder="Enter new password" class="form-control" autocomplete="new-password" required>
                    </fieldset>
                    <fieldset>
                        <label style="font-weight:700; color:#382814; display:block; margin-bottom:8px;">Confirm New Password</label>
                        <input type="password" name="pass2" placeholder="Repeat new password" class="form-control" autocomplete="new-password" required>
                    </fieldset>
                    <fieldset style="margin-top: 20px;">
                        <button name="ubah_password" type="submit" id="password-submit" data-submit="...Sending"><i class="fas fa-lock"></i> Change Password</button>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
  <script src="../app.js?v=<?php echo filemtime(__DIR__ . '/../app.js'); ?>" defer></script>
</body>
</html>
