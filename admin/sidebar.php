<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
?>
<li>
    <a href="dashboard.php" class="<?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>">
        <i class="fas fa-chart-pie sidebar-fa-icon"></i>
        <span>Dashboard</span>
    </a>
</li>
<li>
    <a href="profile.php" class="<?php echo ($currentPage == 'profile.php') ? 'active' : ''; ?>">
        <i class="fas fa-user-circle sidebar-fa-icon"></i>
        <span>Profile</span>
    </a>
</li>
<li>
    <a href="kategori_data.php" class="<?php echo (in_array($currentPage, ['kategori_data.php', 'kategori_tambah.php', 'kategori_edit.php'])) ? 'active' : ''; ?>">
        <i class="fas fa-tags sidebar-fa-icon"></i>
        <span>Categories</span>
    </a>
</li>
<li>
    <a href="produk_data.php" class="<?php echo (in_array($currentPage, ['produk_data.php', 'produk_tambah.php', 'produk_edit.php'])) ? 'active' : ''; ?>">
        <i class="fas fa-coffee sidebar-fa-icon"></i>
        <span>Products</span>
    </a>
</li>
<li>
    <a href="message.php" class="<?php echo ($currentPage == 'message.php') ? 'active' : ''; ?>">
        <i class="fas fa-envelope-open-text sidebar-fa-icon"></i>
        <span>Messages</span>
    </a>
</li>
