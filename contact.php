<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lumoo Coffee - Contact</title>
  <link rel="icon" type="image/png" href="img/LumooCoffe.png" />
  <link rel="apple-touch-icon" href="img/LumooCoffe.png" />
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Nunito:wght@400;600;700;800;900&family=Permanent+Marker&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css?v=<?php echo filemtime('style.css'); ?>" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
</head>
<body>

  <!-- navbar -->
  <nav class="navbar">
    <a href="index.php" class="nav-logo">
      <img src="img/LumooCoffe.png" alt="Lumoo Coffee Logo">
    </a>
    <input type="checkbox" id="nav-toggle" class="nav-toggle" />
    <label for="nav-toggle" class="hamburger">
      <span></span><span></span><span></span>
    </label>

    <?php $current = basename($_SERVER['PHP_SELF']); ?>
    <ul class="nav-links">
      <li><a href="index.php"    class="<?= $current=='index.php'    ? 'active' : '' ?>">Home</a></li>
      <li><a href="aboutus.php"  class="<?= $current=='aboutus.php'  ? 'active' : '' ?>">About Us</a></li>
      <li><a href="ourmenu.php"  class="<?= $current=='ourmenu.php'  ? 'active' : '' ?>">Our Menu</a></li>
      <li><a href="location.php" class="<?= $current=='location.php' ? 'active' : '' ?>">Location</a></li>
      <li><a href="contact.php"  class="<?= $current=='contact.php'  ? 'active' : '' ?>">Contact</a></li>
    </ul>

    <?php include 'navbar_auth.php'; ?>
  </nav>

  <main class="contact-page">
    <section class="contact-hero">
      <div class="contact-hero-copy">
        <h1>Contact</h1>
        <p class="contact-hero-subtitle">We're ready to help you.</p>
        <p class="contact-hero-text">Contact us using the form or information below.</p>
      </div>
    </section>

    <div class="contact-divider"></div>

    <section class="contact-content">
      <div class="contact-left">
        <div class="contact-heading-wrap">
          <h2>GET IN TOUCH</h2>
        </div>

        <?php
          $admin = $conn ? mysqli_query($conn, "SELECT * FROM tb_admin WHERE level = 'admin' ORDER BY admin_id ASC LIMIT 1") : false;
          $a = ($admin && mysqli_num_rows($admin) > 0) ? mysqli_fetch_object($admin) : null;
          $adminEmail = $a ? htmlspecialchars($a->email) : 'lumoo_coffee@gmail.com';
          $adminTelpon = $a ? htmlspecialchars($a->telpon) : '081234567890';
        ?>

        <div class="contact-card">
          <div class="contact-icon">
            <img src="img/contact_email.png?v=1" alt="Email" style="width:24px;height:24px;object-fit:contain;">
          </div>
          <div>
            <p class="contact-label">Email</p>
            <p class="contact-detail"><?php echo $adminEmail; ?></p>
          </div>
        </div>

        <div class="contact-card">
          <div class="contact-icon">
            <img src="img/contact_phone.png?v=1" alt="Phone" style="width:24px;height:24px;object-fit:contain;">
          </div>
          <div>
            <p class="contact-label">Telephone/WhatsApp</p>
            <p class="contact-detail"><?php echo $adminTelpon; ?></p>
          </div>
        </div>

        <div class="contact-card">
          <div class="contact-icon">
            <img src="img/contact_clock.png?v=1" alt="Operational Time" style="width:24px;height:24px;object-fit:contain;">
          </div>
          <div>
            <p class="contact-label">Operational Time</p>
            <p class="contact-detail">Monday - Sunday : 08am - 09pm</p>
          </div>
        </div>

        <div class="contact-card">
          <div class="contact-icon">
            <img src="img/contact_instagram.png?v=1" alt="Instagram" style="width:24px;height:24px;object-fit:contain;">
          </div>
          <div>
            <p class="contact-label">Follow Us</p>
            <p class="contact-detail">@lumoo_coffee</p>
          </div>
        </div>
      </div>

      <div class="contact-right">
        <div class="contact-form-card">
          <h3>SEND US A MESSAGE</h3>
          <form action="" method="POST">
            <div class="contact-row">
              <input type="text" name="nama" placeholder="Full Name" required />
              <input type="email" name="email" placeholder="Email" required />
            </div>
            <input type="text" name="telepon" class="contact-full" placeholder="Phone Number" />
            <textarea name="pesan" placeholder="Your Message" required></textarea>
            <button type="submit" name="submit">Send a Message</button>
          </form>

          <?php 
            if(isset($_POST['submit'])){
              if (!$conn) {
                echo '<script>alert("Message received! (Cloud preview mode - database not connected yet)"); window.location="contact.php";</script>';
              } else {
                // 1. Ambil data pesan yang diketik pelanggan dari form kontak
                $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
                $email   = mysqli_real_escape_string($conn, $_POST['email']);
                $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
                $pesan   = mysqli_real_escape_string($conn, $_POST['pesan']);

                // 2. Simpan pesan tersebut ke tabel tb_message di database
                $insert = mysqli_query($conn, "INSERT INTO tb_message (nama, email, telepon, pesan) VALUES (
                  '$nama',
                  '$email',
                  '$telepon',
                  '$pesan'
                )");

                // 3. Tampilkan notifikasi sukses atau gagal
                if($insert){
                  echo '<script>alert("Message sent successfully! Thank you."); window.location="contact.php";</script>';
                } else {
                  echo 'Failed to send message: ' . htmlspecialchars(mysqli_error($conn));
                }
              }
            }
          ?>
        </div>
      </div>
    </section>
  </main>

  <!-- footer -->
  <footer class="footer">
    <div class="footer-top">
      <div class="ft-menu">
        <div class="ft-logo">
          <img src="img/LumooCoffe.png" alt="Lumoo Coffee Logo">
        </div>
        <p class="ft-slogan">By Light and Warmth</p>
      </div>

      <div class="ft-links">
        <div class="ft-col">
          <h4>Service</h4>
          <ul>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="aboutus.php">About Us</a></li>
            <li><a href="location.php">Location</a></li>
          </ul>
        </div>
        <div class="ft-col">
          <h4>Menus</h4>
          <ul>
            <?php 
              $ft_kategori = get_app_categories($conn);
              if(!empty($ft_kategori)){
                foreach($ft_kategori as $fk){
            ?>
              <li><a href="ourmenu.php?kat=<?php echo $fk['category_id'] ?>"><?php echo htmlspecialchars($fk['category_name']) ?></a></li>
            <?php } } ?>
          </ul>
        </div>
      </div>
    </div>
    <div class="ft-copy">
      <p>&copy; 2026 Lumoo Coffee &nbsp; All Rights Reserved.</p>
    </div>
  </footer>
  <script src="app.js?v=<?php echo filemtime('app.js'); ?>" defer></script>
</body>
</html>
