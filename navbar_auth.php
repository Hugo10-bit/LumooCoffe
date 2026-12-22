<?php
$isLoggedIn = !empty($_SESSION['status_login']);
$navUsername = htmlspecialchars($_SESSION['username'] ?? $_SESSION['nama'] ?? 'User');
$navLevel = $_SESSION['level'] ?? '';
$dashboardHref = ($navLevel === 'admin') ? 'admin/dashboard.php' : 'user/dashboard_user.php';
$dashboardLabel = ($navLevel === 'admin') ? 'Dashboard Admin' : 'Dashboard';
$logoutHref = ($navLevel === 'admin') ? 'logout.php' : 'user/logout_user.php';
?>
<?php if ($isLoggedIn): ?>
    <div class="nav-user-dropdown" id="userDropdown">
      <button type="button" class="nav-user-btn" aria-haspopup="menu" aria-expanded="false" onclick="const p=this.closest('.nav-user-dropdown'); const o=p.classList.toggle('open'); this.setAttribute('aria-expanded', o ? 'true' : 'false');">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1a1a1a" stroke-width="2" aria-hidden="true">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
          <circle cx="12" cy="7" r="4"/>
        </svg>
        <span class="nav-username">Hi, <?php echo $navUsername; ?></span>
        <svg class="nav-user-chevron" viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
          <path d="M6 9l6 6 6-6"/>
        </svg>
      </button>
      <div class="nav-user-menu" role="menu">
        <a href="<?php echo $dashboardHref; ?>" class="nav-user-menu-item" role="menuitem">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <rect x="3" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="14" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/>
          </svg>
          <?php echo $dashboardLabel; ?>
        </a>
        <a href="<?php echo $logoutHref; ?>" class="nav-user-menu-item" role="menuitem">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
          </svg>
          Logout
        </a>
      </div>
    </div>
<?php else: ?>
    <a href="login.php" class="nav-user" aria-label="Login">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1a1a1a" stroke-width="2" aria-hidden="true">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
        <circle cx="12" cy="7" r="4"/>
      </svg>
    </a>
<?php endif; ?>
