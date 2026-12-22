<?php
$hp_admin_name = htmlspecialchars($user_row['admin_name'] ?? $user_row['nama'] ?? 'Lumoo Admin');
?>
<div class="admin-profile-dropdown" id="adminProfileDropdown">
    <button type="button" class="admin-chip admin-profile-trigger" aria-haspopup="menu" aria-expanded="false" aria-label="Menu Profil Admin">
        <img src="../img/user-icon.png" alt="Admin" class="admin-avatar" onerror="this.onerror=null; this.src='../img/login.png';">
        <span class="admin-name"><?php echo $hp_admin_name; ?></span>
        <i class="fas fa-chevron-down admin-chevron" aria-hidden="true"></i>
    </button>
    <div class="admin-profile-menu" role="menu">
        <a href="../index.php" class="admin-profile-item" role="menuitem">
            <i class="fas fa-home" aria-hidden="true"></i>
            <span>Ke Beranda</span>
        </a>
        <a href="../logout.php" class="admin-profile-item admin-profile-logout" role="menuitem">
            <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
            <span>Logout</span>
        </a>
    </div>
</div>
