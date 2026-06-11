<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng nhập</title>

  <link rel="stylesheet" href="<?= base_url('assets/css/root.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/trangchu/layout.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/user.css') ?>">
</head>

<body class="u_body">
  <?= view('p_header'); ?>

  <main class="u_main">
    <div class="u_container u_auth_wrap">
      <div class="u_card">
        <h2 class="u_title">Đăng nhập hệ thống</h2>
        <p class="u_subtitle">Dành cho Học sinh – Phụ huynh – Giáo viên – Nhà trường</p>

        <?php if (session()->getFlashdata('error')) : ?>
          <div class="u_alert u_alert_error" style="margin-bottom:12px;">
            <?= esc(session()->getFlashdata('error')) ?>
          </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')) : ?>
          <div class="u_alert u_alert_success" style="margin-bottom:12px;">
            <?= esc(session()->getFlashdata('success')) ?>
          </div>
        <?php endif; ?>

        <form class="u_form" action="<?= base_url('/login') ?>" method="post">
          <div>
            <div class="u_label">Mã đăng nhập</div>
            <input class="u_input" type="text" name="username" placeholder="Nhập mã sinh viên hoặc mã giáo viên..." required>
            <div class="u_help">
              • Học sinh/Phụ huynh: dùng mã học sinh<br>
              • Giáo viên: dùng mã giáo viên
            </div>
          </div>

          <div>
            <div class="u_label">Mật khẩu</div>
            <input class="u_input" type="password" name="password" placeholder="Nhập mật khẩu..." required>
          </div>

          <button class="u_btn" type="submit">Đăng nhập</button>
        </form>

        <p class="u_linkline">
          Chưa có tài khoản? <a href="<?= site_url('register') ?>">Đăng ký ngay</a>
        </p>
      </div>
    </div>
  </main>

  <?= view('p_footer'); ?>
</body>
</html>
