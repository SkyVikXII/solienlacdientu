<?php
  $session = session();
  $isLoggedIn = $session->get('logged_in');
  $role = $session->get('role');
  $username = $session->get('username');
  $currentURL = current_url();

  // tương thích role BE có thể là 'giaovien' hoặc tách 'gvbm','gvcn'
  $isTeacher = $isLoggedIn && in_array($role, ['giaovien', 'gvbm', 'gvcn'], true);
?>

<header class="site-header">
  <div class="container">
    <div class="header_inner">

      <div class="header_top">
        <a class="logo" href="<?= site_url('/') ?>">
          <div class="logo_badge">
            <img
              src="<?= base_url('assets/image/logo.png') ?>"
              alt="Logo Sổ Liên Lạc Điện Tử"
              class="logo_img_badge"
            />
          </div>

          <div>
            <div class="logo_text">DEMO - SỔ LIÊN LẠC ĐIỆN TỬ</div>
            <div class="logo_sub">Kết nối nhà trường &amp; gia đình</div>
          </div>
        </a>

        <button class="nav_toggle" id="navToggle" type="button" aria-label="Mở menu">
          <span></span><span></span><span></span>
        </button>
      </div>

      <nav class="nav" id="mainNav">
        <a class="nav_item" href="<?= site_url('/') ?>">Trang chủ</a>
        <a class="nav_item" href="<?= site_url('tinhnang') ?>">Tính năng</a>

        <div class="nav_dropdown" id="navDropdown">
          <span class="nav_item">Hệ thống ▾</span>
          <div class="dropdown_menu">
            <?php if ($isLoggedIn && $role === 'hocsinh'): ?>
              <a href="<?= site_url('hocsinh') ?>">Trang học sinh</a>
            <?php endif; ?>

            <?php if ($isTeacher): ?>
              <a href="<?= site_url('giaovien') ?>">Trang giáo viên</a>
            <?php endif; ?>

            <?php if ($isLoggedIn && $role === 'admin'): ?>
              <a href="<?= site_url('admin') ?>">Bảng điều khiển</a>
            <?php endif; ?>

            <?php if (!$isLoggedIn): ?>
              <a href="<?= site_url('login') ?>">Đăng nhập hệ thống</a>
            <?php endif; ?>
          </div>
        </div>

        <a class="nav_item" href="<?= site_url('gioithieu') ?>">Giới thiệu</a>

        <?php if ($isLoggedIn): ?>
          <a class="nav_item" href="<?= site_url('user') ?>">Tài khoản</a>
          <a class="nav_item" href="<?= site_url('logout') ?>">Đăng xuất</a>
        <?php else: ?>
          <a class="nav_item btn_login" href="<?= site_url('login') ?>">Đăng nhập</a>
        <?php endif; ?>
      </nav>

    </div>
  </div>
</header>

<script>
  // Mobile hamburger + dropdown
  (function () {
    const btn = document.getElementById('navToggle');
    const nav = document.getElementById('mainNav');
    const dd  = document.getElementById('navDropdown');

    if (btn && nav) {
      btn.addEventListener('click', function () {
        nav.classList.toggle('nav_open');
        btn.classList.toggle('nav_toggle_open');
      });
    }

    if (dd) {
      const trigger = dd.querySelector('.nav_item');
      if (trigger) {
        trigger.addEventListener('click', function () {
          dd.classList.toggle('open');
        });
      }

      document.addEventListener('click', function (e) {
        if (!dd.contains(e.target)) dd.classList.remove('open');
      });
    }
  })();
</script>
