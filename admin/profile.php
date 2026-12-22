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
    $pass1  = $_POST['pass1'] ?? '';
    $pass2  = $_POST['pass2'] ?? '';

    $wantsPasswordChange = ($pass1 !== '' || $pass2 !== '');

    if ($wantsPasswordChange && (strlen($pass1) < 6 || strlen($pass1) > 32)) {
        $profile_error = 'Password harus antara 6 sampai 32 karakter.';
    } elseif ($wantsPasswordChange && $pass2 !== $pass1) {
        $profile_error = 'Confirm New Password does not match.';
    } elseif (!$conn) {
        $_SESSION['nama'] = $nama;
        $_SESSION['username'] = $user;
        lumoo_save_auth_cookie($d->admin_id, 'admin', $nama, $user);
        header('Location: profile.php?notif=demo_mode');
        exit;
    } else {
        $cek = mysqli_prepare($conn, "SELECT admin_id FROM tb_admin WHERE username = ? AND admin_id <> ? LIMIT 1");
        mysqli_stmt_bind_param($cek, 'si', $user, $d->admin_id);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $profile_error = 'Username is already taken.';
        } else {
            if ($wantsPasswordChange) {
                $hash = password_hash($pass1, PASSWORD_DEFAULT);
                $up = mysqli_prepare($conn, "UPDATE tb_admin SET admin_name = ?, username = ?, telpon = ?, email = ?, alamat = ?, password = ? WHERE admin_id = ?");
                mysqli_stmt_bind_param($up, 'ssssssi', $nama, $user, $hp, $email, $alamat, $hash, $d->admin_id);
            } else {
                $up = mysqli_prepare($conn, "UPDATE tb_admin SET admin_name = ?, username = ?, telpon = ?, email = ?, alamat = ? WHERE admin_id = ?");
                mysqli_stmt_bind_param($up, 'sssssi', $nama, $user, $hp, $email, $alamat, $d->admin_id);
            }

            if (mysqli_stmt_execute($up)) {
                $_SESSION['nama'] = $nama;
                $_SESSION['username'] = $user;
                lumoo_save_auth_cookie($d->admin_id, 'admin', $nama, $user);
                $notif = $wantsPasswordChange ? 'password_sukses' : 'profile_sukses';
                header('Location: profile.php?notif=' . $notif);
                exit;
            } else {
                $profile_error = 'Failed to update profile: ' . mysqli_error($conn);
            }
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
    <link rel="icon" type="image/png" href="../img/LumooCoffe.png" />
    <link rel="apple-touch-icon" href="../img/LumooCoffe.png" />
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

                <form id="contact" action="" method="post">
                    <h3 style="margin-top:0; margin-bottom:24px; color:#382814; font-size:22px; text-align:left;">Account Information</h3>

                    <fieldset>
                        <label for="profile-nama" style="font-weight:700; color:#382814; display:block; margin-bottom:8px;">Full Name</label>
                        <input id="profile-nama" type="text" name="nama" placeholder="Full Name" class="form-control" value="<?php echo htmlspecialchars($d->admin_name ?? $d->nama ?? 'LumooCoffe'); ?>" required>
                    </fieldset>
                    <fieldset>
                        <label for="profile-user" style="font-weight:700; color:#382814; display:block; margin-bottom:8px;">Username</label>
                        <input id="profile-user" type="text" name="user" placeholder="Username" class="form-control" value="<?php echo htmlspecialchars($d->username ?? 'LumooCoffe'); ?>" required>
                    </fieldset>
                    <fieldset>
                        <label for="profile-hp" style="font-weight:700; color:#382814; display:block; margin-bottom:8px;">Phone Number</label>
                        <input id="profile-hp" type="text" name="hp" placeholder="Phone Number" class="form-control" value="<?php echo htmlspecialchars($d->telpon ?? '081234567890'); ?>" required>
                    </fieldset>
                    <fieldset>
                        <label for="profile-email" style="font-weight:700; color:#382814; display:block; margin-bottom:8px;">Email Address</label>
                        <input id="profile-email" type="email" name="email" placeholder="Email" class="form-control" value="<?php echo htmlspecialchars($d->email ?? 'lumoo_coffee@gmail.com'); ?>" required>
                    </fieldset>
                    <fieldset>
                        <label for="profile-alamat" style="font-weight:700; color:#382814; display:block; margin-bottom:8px;">Address</label>
                        <input id="profile-alamat" type="text" name="alamat" placeholder="Address" class="form-control" value="<?php echo htmlspecialchars($d->alamat ?? 'Lumoo Coffee'); ?>" required>
                    </fieldset>

                    <hr style="border:none; border-top:1px solid #e6dfd7; margin:28px 0 24px;">

                    <h4 style="margin:0 0 6px; color:#382814; font-size:18px; font-weight:800;">Change Password</h4>
                    <p style="margin:0 0 18px; color:#5a5048; font-size:13px;">Minimal 6 karakter, maksimal 32 karakter. Kosongkan jika tidak ingin mengubah password.</p>

                    <fieldset>
                        <label for="profile-pass1" style="font-weight:700; color:#382814; display:block; margin-bottom:8px;">New Password</label>
                        <input id="profile-pass1" type="password" name="pass1" placeholder="Enter new password (6-32 karakter)" class="form-control" autocomplete="new-password" minlength="6" maxlength="32">
                    </fieldset>
                    <fieldset>
                        <label for="profile-pass2" style="font-weight:700; color:#382814; display:block; margin-bottom:8px;">Confirm New Password</label>
                        <input id="profile-pass2" type="password" name="pass2" placeholder="Repeat new password (6-32 karakter)" class="form-control" autocomplete="new-password" minlength="6" maxlength="32">
                    </fieldset>

                    <fieldset style="margin-top: 24px; margin-bottom: 0;">
                        <button name="submit" type="submit" id="contact-submit" data-submit="...Sending">Save Changes</button>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
  <script src="../app.js?v=<?php echo filemtime(__DIR__ . '/../app.js'); ?>" defer></script>
</body>
</html>
