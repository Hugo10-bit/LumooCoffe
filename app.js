/* Lumoo Coffee - Smooth Animations & Mobile Interactions */
(function () {
  'use strict';

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function initScrollReveal() {
    const selectors = [
      '.about-left',
      '.about-right',
      '.bs-title',
      '.product-card',
      '.load-btn',
      '.mading-inner',
      '.mission .col-left',
      '.mission .col-right',
      '.values .col-left',
      '.values .col-right',
      '.stat',
      '.poster',
      '.filters-wrap',
      '.menus-section .section-title',
      '.menu-card',
      '.location-section-title',
      '.location-card',
      '.location-promo-image',
      '.contact-hero-copy',
      '.contact-card',
      '.contact-form-card',
      '.footer-top',
      '.dashboard-hero',
      '.dashboard-cards .card',
      '.admin-card',
      '.cat-dist-card',
      '.message-card',
      '.auth-form-box'
    ];

    const targets = Array.from(document.querySelectorAll(selectors.join(', ')));
    if (!targets.length) return;

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
      return;
    }

    const staggerGroups = new Map();

    targets.forEach((el) => {
      el.classList.add('reveal');

      const parent = el.parentElement;
      if (
        parent &&
        parent.matches(
          '.product-grid, .menu-grid, .location-grid, .stats-row, .poster-row, .contact-left, .dashboard-cards, .category-grid, .message-cards-container'
        )
      ) {
        const idx = staggerGroups.get(parent) || 0;
        staggerGroups.set(parent, idx + 1);
        const delayMs = Math.min((idx % 6) * 65, 320);
        el.style.transitionDelay = delayMs + 'ms';
      }
    });

    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
    );

    targets.forEach((el) => observer.observe(el));

    // Safety fallback: ensure elements already in viewport on load appear immediately
    requestAnimationFrame(() => {
      const vh = window.innerHeight || document.documentElement.clientHeight;
      targets.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top < vh * 0.95) {
          el.classList.add('is-visible');
          observer.unobserve(el);
        }
      });
    });
  }

  function initNavbar() {
    const navbar = document.querySelector('.navbar');
    const navToggle = document.getElementById('nav-toggle');
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');
    const userDropdown = document.getElementById('userDropdown');

    if (navbar) {
      const onScroll = () => {
        navbar.classList.toggle('scrolled', window.scrollY > 12);
      };
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    }

    if (hamburger && navToggle) {
      hamburger.setAttribute('role', 'button');
      hamburger.setAttribute('aria-label', 'Toggle navigation menu');
      hamburger.setAttribute('aria-expanded', 'false');

      navToggle.addEventListener('change', () => {
        hamburger.setAttribute('aria-expanded', navToggle.checked ? 'true' : 'false');
      });

      if (navLinks) {
        navLinks.querySelectorAll('a').forEach((link) => {
          link.addEventListener('click', () => {
            navToggle.checked = false;
            hamburger.setAttribute('aria-expanded', 'false');
          });
        });
      }

      document.addEventListener('click', (e) => {
        if (navToggle.checked && navbar && !navbar.contains(e.target)) {
          navToggle.checked = false;
          hamburger.setAttribute('aria-expanded', 'false');
        }
      });
    }

    if (userDropdown) {
      document.addEventListener('click', (e) => {
        if (!userDropdown.contains(e.target)) {
          userDropdown.classList.remove('open');
        }
      });
    }

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        if (navToggle && navToggle.checked) {
          navToggle.checked = false;
          if (hamburger) hamburger.setAttribute('aria-expanded', 'false');
        }
        if (userDropdown) {
          userDropdown.classList.remove('open');
        }
        const adminDropdown = document.getElementById('adminProfileDropdown');
        if (adminDropdown) {
          adminDropdown.classList.remove('open');
          const trig = adminDropdown.querySelector('.admin-profile-trigger');
          if (trig) trig.setAttribute('aria-expanded', 'false');
        }
        document.body.classList.remove('sidebar-open');
      }
    });
  }

  function initMenuUrlFilter() {
    const filterBar = document.getElementById('filter-bar');
    if (!filterBar) return;
    const params = new URLSearchParams(window.location.search);
    const kat = params.get('kat');
    if (!kat) return;

    const btn = filterBar.querySelector('.filter-btn[data-cat="' + CSS.escape(kat) + '"]');
    if (btn) {
      btn.click();
    }
  }

  function initAdminSidebar() {
    const sidebar = document.querySelector('.sidebar');
    if (!sidebar) return;

    // Highlight active sidebar link
    const currentFile = window.location.pathname.split('/').pop();
    sidebar.querySelectorAll('ul li a').forEach((link) => {
      const href = (link.getAttribute('href') || '').split('/').pop();
      if (href && href === currentFile) {
        link.classList.add('active');
      }
    });

    // Create backdrop for mobile drawer
    const backdrop = document.createElement('div');
    backdrop.className = 'sidebar-backdrop';
    document.body.appendChild(backdrop);

    const toggleSidebar = () => {
      document.body.classList.toggle('sidebar-open');
    };

    const closeSidebar = () => {
      document.body.classList.remove('sidebar-open');
    };

    const header = document.querySelector('.header');
    let barsIcon = header ? header.querySelector('.fa-bars') : null;

    if (barsIcon) {
      barsIcon.classList.add('mobile-menu-trigger');
      barsIcon.setAttribute('role', 'button');
      barsIcon.setAttribute('aria-label', 'Toggle sidebar menu');
      barsIcon.addEventListener('click', toggleSidebar);
    } else if (header) {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'mobile-menu-btn';
      btn.setAttribute('aria-label', 'Toggle sidebar menu');
      btn.innerHTML = '<i class="fas fa-bars"></i>';
      btn.addEventListener('click', toggleSidebar);
      header.insertBefore(btn, header.firstChild);
    }

    backdrop.addEventListener('click', closeSidebar);
    sidebar.querySelectorAll('a').forEach((a) => {
      a.addEventListener('click', () => {
        if (window.innerWidth <= 900) closeSidebar();
      });
    });

    // Clickable Admin Profile Dropdown (Ke Beranda & Logout)
    const adminDropdown = document.getElementById('adminProfileDropdown');
    if (adminDropdown) {
      const trigger = adminDropdown.querySelector('.admin-profile-trigger');
      if (trigger) {
        trigger.addEventListener('click', (e) => {
          e.stopPropagation();
          const isOpen = adminDropdown.classList.toggle('open');
          trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
      }
      document.addEventListener('click', (e) => {
        if (!adminDropdown.contains(e.target)) {
          adminDropdown.classList.remove('open');
          if (trigger) trigger.setAttribute('aria-expanded', 'false');
        }
      });
    }
  }

  function initNotifications() {
    if (typeof Swal === 'undefined') return;

    const Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3500,
      timerProgressBar: true,
      didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer);
        toast.addEventListener('mouseleave', Swal.resumeTimer);
      }
    });

    // 1. Check URL query parameters for feedback notifications
    const params = new URLSearchParams(window.location.search);
    const notif = params.get('notif');
    const pesan = params.get('pesan');

    if (notif === 'login_sukses') {
      Toast.fire({
        icon: 'success',
        title: 'Berhasil login! Selamat datang kembali.'
      });
    } else if (notif === 'edit_sukses') {
      Toast.fire({
        icon: 'success',
        title: 'Perubahan data berhasil disimpan.'
      });
    } else if (notif === 'tambah_sukses') {
      Toast.fire({
        icon: 'success',
        title: 'Data baru berhasil ditambahkan.'
      });
    } else if (notif === 'hapus_sukses') {
      Toast.fire({
        icon: 'success',
        title: 'Data berhasil dihapus.'
      });
    } else if (notif === 'profile_sukses') {
      Toast.fire({
        icon: 'success',
        title: 'Profil akun berhasil diperbarui.'
      });
    } else if (notif === 'password_sukses') {
      Toast.fire({
        icon: 'success',
        title: 'Password akun berhasil diperbarui.'
      });
    } else if (notif === 'bs_sukses') {
      Toast.fire({
        icon: 'success',
        title: 'Status Best Seller berhasil diperbarui.'
      });
    } else if (notif === 'bs_max') {
      Swal.fire({
        icon: 'warning',
        title: 'Slot Best Seller Penuh',
        text: 'Maksimal 4 produk Best Seller! Lepas salah satu produk terlebih dahulu.',
        confirmButtonColor: '#382814',
        confirmButtonText: 'Mengerti'
      });
    } else if (notif === 'demo_mode') {
      Swal.fire({
        icon: 'info',
        title: 'Mode Demo Cloud Aktif',
        text: 'Database belum terhubung ke cloud. Aksi disimulasikan pada sesi saat ini.',
        confirmButtonColor: '#382814',
        confirmButtonText: 'Mengerti'
      });
    }

    if (pesan === 'logout') {
      Swal.fire({
        icon: 'success',
        title: 'Berhasil Logout',
        text: 'Anda telah keluar dari akun. Silakan login kembali jika ingin masuk.',
        confirmButtonColor: '#382814',
        confirmButtonText: 'OK'
      });
    } else if (pesan === 'login') {
      Swal.fire({
        icon: 'warning',
        title: 'Sesi Diperlukan',
        text: 'Sesi Anda telah berakhir atau Anda belum login. Silakan masuk terlebih dahulu.',
        confirmButtonColor: '#382814',
        confirmButtonText: 'Masuk Sekarang'
      });
    } else if (pesan === 'registered') {
      Swal.fire({
        icon: 'success',
        title: 'Registrasi Berhasil',
        text: 'Akun Anda berhasil didaftarkan! Silakan login untuk melanjutkan.',
        confirmButtonColor: '#382814',
        confirmButtonText: 'Login Sekarang'
      });
    }

    // Clean up URL params so refreshing doesn't replay alerts
    if (notif || pesan) {
      const cleanUrl = window.location.pathname;
      window.history.replaceState({}, document.title, cleanUrl);
    }

    // 2. Global event delegation for Logout links
    document.addEventListener('click', (e) => {
      const logoutLink = e.target.closest('a[href*="logout"]');
      if (logoutLink) {
        e.preventDefault();
        const targetUrl = logoutLink.getAttribute('href');
        Swal.fire({
          title: 'Konfirmasi Logout',
          text: 'Apakah Anda yakin ingin keluar? Anda harus login kembali untuk mengakses akun.',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#382814',
          cancelButtonColor: '#9ca3af',
          confirmButtonText: '<i class="fas fa-sign-out-alt"></i> Ya, Logout',
          cancelButtonText: 'Batal',
          reverseButtons: true,
          focusCancel: true
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.replace(targetUrl);
          }
        });
        return;
      }

      // 3. Global event delegation for Hapus (Delete) links
      const deleteLink = e.target.closest('a[href*="hapus_proses"], a.delete, a.delete-btn');
      if (deleteLink) {
        e.preventDefault();
        const targetUrl = deleteLink.getAttribute('href');
        const row = deleteLink.closest('tr') || deleteLink.closest('.message-card');
        let itemName = '';
        if (row) {
          const nameEl = row.querySelector('strong') || row.querySelector('.cat-name-highlight') || row.querySelector('.msg-sender');
          if (nameEl) itemName = nameEl.innerText.trim();
        }

        Swal.fire({
          title: 'Konfirmasi Hapus Data',
          html: itemName 
            ? 'Apakah Anda yakin ingin menghapus <strong>"' + itemName + '"</strong>?<br><span style="color:#ef4444; font-size:13px; font-weight:600;"><i class="fas fa-exclamation-triangle"></i> Tindakan ini tidak dapat dibatalkan!</span>'
            : 'Apakah Anda yakin ingin menghapus data ini?<br><span style="color:#ef4444; font-size:13px; font-weight:600;"><i class="fas fa-exclamation-triangle"></i> Tindakan ini tidak dapat dibatalkan!</span>',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#dc2626',
          cancelButtonColor: '#9ca3af',
          confirmButtonText: '<i class="fas fa-trash-alt"></i> Ya, Hapus Data',
          cancelButtonText: 'Batal',
          reverseButtons: true,
          focusCancel: true
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.replace(targetUrl);
          }
        });
        return;
      }

      // 4. Global event delegation for Toggle Best Seller
      const bsToggle = e.target.closest('a[href*="toggle_bs"]');
      if (bsToggle) {
        e.preventDefault();
        const targetUrl = bsToggle.getAttribute('href');
        const isCurrentlyBS = bsToggle.classList.contains('bs-on');
        const title = isCurrentlyBS ? 'Lepas Best Seller?' : 'Jadikan Best Seller?';
        const text = isCurrentlyBS 
          ? 'Produk ini tidak akan lagi ditampilkan pada slot Best Seller di beranda.'
          : 'Produk ini akan disorot pada slot Best Seller di beranda kafe.';

        Swal.fire({
          title: title,
          text: text,
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#d97706',
          cancelButtonColor: '#9ca3af',
          confirmButtonText: isCurrentlyBS ? 'Ya, Lepas Status' : 'Ya, Jadikan Best Seller',
          cancelButtonText: 'Batal',
          reverseButtons: true
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.replace(targetUrl);
          }
        });
        return;
      }
    });

    // 5. Intercept Form Submit on Admin CRUD forms (Add / Edit / Profile / Password)
    document.querySelectorAll('form').forEach((form) => {
      const h3 = form.querySelector('h3');
      if (!h3) return;
      const title = h3.innerText.toLowerCase();
      const isCrud =
        title.includes('add') ||
        title.includes('tambah') ||
        title.includes('edit') ||
        title.includes('profile') ||
        title.includes('account') ||
        title.includes('password');
      if (!isCrud) return;

      form.addEventListener('submit', function (e) {
        if (form.dataset.confirmed === 'true') return;

        e.preventDefault();
        const isPw = title.includes('password');
        const isAdd = title.includes('add') || title.includes('tambah');
        const confirmTitle = isPw
          ? 'Ubah Password Akun?'
          : isAdd
            ? 'Tambah Data Baru?'
            : 'Simpan Perubahan Data?';
        const confirmText = isPw
          ? 'Pastikan Anda mengingat password baru yang dimasukkan.'
          : isAdd
            ? 'Pastikan data baru yang dimasukkan sudah benar sebelum disimpan.'
            : 'Apakah data perubahan yang Anda masukkan sudah benar?';

        Swal.fire({
          title: confirmTitle,
          text: confirmText,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#382814',
          cancelButtonColor: '#9ca3af',
          confirmButtonText: isAdd ? '<i class="fas fa-plus"></i> Ya, Tambahkan' : '<i class="fas fa-check"></i> Ya, Simpan',
          cancelButtonText: 'Batal',
          reverseButtons: true
        }).then((result) => {
          if (result.isConfirmed) {
            form.dataset.confirmed = 'true';
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && submitBtn.name) {
              const hidden = document.createElement('input');
              hidden.type = 'hidden';
              hidden.name = submitBtn.name;
              hidden.value = '1';
              form.appendChild(hidden);
            }
            form.submit();
          }
        });
      });
    });
  }

  function initSmoothScroll() {
    if (document.body.classList.contains('auth-page')) {
      return;
    }

    // 1. Lightweight Back-to-Top button
    const topBtn = document.createElement('button');
    topBtn.type = 'button';
    topBtn.className = 'scroll-top-btn';
    topBtn.setAttribute('aria-label', 'Scroll to top');
    topBtn.innerHTML = '&#8593;';
    document.body.appendChild(topBtn);

    let ticking = false;
    const updateScrollUI = () => {
      ticking = false;
      const scrollTop = window.scrollY || document.documentElement.scrollTop;
      topBtn.classList.toggle('is-visible', scrollTop > 320);
    };

    const onScroll = () => {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(updateScrollUI);
      }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    updateScrollUI();

    topBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
    });

    // 2. Smooth anchor link scrolling with sticky navbar offset (native scrolling, zero wheel hijack)
    document.addEventListener('click', (e) => {
      const anchor = e.target.closest('a[href^="#"]');
      if (!anchor) return;
      const hash = anchor.getAttribute('href');
      if (!hash || hash === '#') return;
      const target = document.querySelector(hash);
      if (!target) return;

      e.preventDefault();
      const navbar = document.querySelector('.navbar');
      const offset = navbar ? navbar.offsetHeight + 12 : 12;
      const targetY = target.getBoundingClientRect().top + window.scrollY - offset;
      window.scrollTo({ top: Math.max(0, targetY), behavior: prefersReducedMotion ? 'auto' : 'smooth' });
      history.pushState(null, '', hash);
    });
  }

  function initPageTransitions() {
    if (prefersReducedMotion) return;

    // Non-blocking top transition indicator; navigation itself uses native zero-delay @view-transition
    const bar = document.createElement('div');
    bar.className = 'page-transition-bar';
    bar.setAttribute('aria-hidden', 'true');
    document.body.appendChild(bar);

    document.addEventListener('click', (e) => {
      if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
        return;
      }

      const link = e.target.closest('a[href]');
      if (!link) return;

      const rawHref = link.getAttribute('href');
      if (
        !rawHref ||
        rawHref.startsWith('#') ||
        rawHref.startsWith('mailto:') ||
        rawHref.startsWith('tel:') ||
        rawHref.startsWith('javascript:') ||
        link.hasAttribute('download') ||
        (link.target && link.target !== '_self') ||
        link.matches('a[href*="logout"], a[href*="hapus_proses"], a[href*="toggle_bs"], a.delete, a.delete-btn')
      ) {
        return;
      }

      let dest;
      try {
        dest = new URL(link.href, window.location.href);
      } catch (_) {
        return;
      }

      if (dest.origin !== window.location.origin) return;
      if (dest.pathname === window.location.pathname && dest.search === window.location.search && dest.hash) return;

      bar.classList.add('is-active');
    });
  }

  function initSliderA11y() {
    document.querySelectorAll('.dots .dot').forEach((dot, idx) => {
      dot.setAttribute('role', 'button');
      dot.setAttribute('tabindex', '0');
      dot.setAttribute('aria-label', 'Go to slide ' + (idx + 1));
      dot.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          dot.click();
        }
      });
    });
  }

  function initLogoutBackGuard() {
    // 1. Jika baru saja logout di login.php, kunci tombol Back agar tidak kembali ke halaman sebelum logout
    if (document.body.dataset.loggedOut === '1') {
      try {
        window.history.replaceState({ lumooLoggedOut: true }, document.title, window.location.pathname);
        window.history.pushState({ lumooLoggedOut: true }, document.title, window.location.pathname);
        window.addEventListener('popstate', () => {
          window.history.pushState({ lumooLoggedOut: true }, document.title, window.location.pathname);
          if (typeof Swal !== 'undefined') {
            Swal.fire({
              icon: 'warning',
              title: 'Wajib Login Kembali',
              text: 'Anda sudah logout. Silakan login kembali untuk mengakses halaman sebelumnya.',
              confirmButtonColor: '#382814',
              confirmButtonText: 'OK'
            });
          }
        });
      } catch (_) {}
    }
  }

  function init() {
    initScrollReveal();
    initSmoothScroll();
    initPageTransitions();
    initNavbar();
    initSliderA11y();
    initMenuUrlFilter();
    initAdminSidebar();
    initLogoutBackGuard();
    initNotifications();
  }

  // Cegah akses halaman lama lewat tombol Back/Forward setelah logout (bfcache & back_forward)
  window.addEventListener('pageshow', (e) => {
    document.body.classList.remove('is-page-leaving');
    const bar = document.querySelector('.page-transition-bar');
    if (bar) bar.classList.remove('is-active');

    const navEntries = performance.getEntriesByType ? performance.getEntriesByType('navigation') : [];
    const navType = navEntries.length ? navEntries[0].type : '';
    const isProtectedPath = /\/(admin|user)\//i.test(window.location.pathname);

    if (e.persisted || (navType === 'back_forward' && (isProtectedPath || document.getElementById('userDropdown')))) {
      if (isProtectedPath) {
        document.documentElement.style.visibility = 'hidden';
      }
      window.location.reload();
    }
  });

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
