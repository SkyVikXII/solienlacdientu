<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thông tin tài khoản</title>

  <link rel="stylesheet" href="<?= base_url('assets/css/root.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/trangchu/layout.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/user.css') ?>">
</head>

<body class="u_body">
  <?= view('p_header'); ?>

  <main class="u_main">
    <div class="u_container">

      <div class="u_profile_header">
        <div>
          <h1>User Profile</h1>
          <p>Thông tin tài khoản và thông tin chủ sở hữu (nếu có).</p>
        </div>
      </div>

      <div class="u_profile_card">
        <?php if (!empty($user)): ?>

          <div class="u_profile_grid">
            <div class="u_row">
              <div class="k">Username</div>
              <div class="v"><?= esc($user['ten_dang_nhap']) ?></div>
            </div>

            <div class="u_row">
              <div class="k">Role</div>
              <div class="v"><?= esc($user['vai_tro']) ?></div>
            </div>
          </div>

          <?php if (!empty($owner)): ?>
            <hr class="u_divider">

            <h2 style="margin:0 0 10px; font-size:1.1rem; font-weight:900;">Details</h2>

            <div class="u_profile_grid">
              <?php if ($user['loai_chu_so_huu'] === 'hoc_sinh'): ?>
                <div class="u_row">
                  <div class="k">Full Name</div>
                  <div class="v"><?= esc($owner['ho'] . ' ' . $owner['ten']) ?></div>
                </div>

                <div class="u_row">
                  <div class="k">Student ID</div>
                  <div class="v"><?= esc($owner['mahs']) ?></div>
                </div>

                <div class="u_row">
                  <div class="k">Date of Birth</div>
                  <div class="v"><?= esc($owner['ngay_sinh']) ?></div>
                </div>

              <?php elseif ($user['loai_chu_so_huu'] === 'giao_vien'): ?>
                <div class="u_row">
                  <div class="k">Full Name</div>
                  <div class="v"><?= esc($owner['ho_ten']) ?></div>
                </div>

                <div class="u_row">
                  <div class="k">Teacher ID</div>
                  <div class="v"><?= esc($owner['magv']) ?></div>
                </div>

                <div class="u_row">
                  <div class="k">Phone</div>
                  <div class="v"><?= esc($owner['sdt']) ?></div>
                </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <div class="u_actions">
            <a class="u_btn_danger" href="<?= site_url('logout') ?>">Logout</a>
          </div>

        <?php else: ?>
          <div class="u_alert u_alert_error">
            Could not load user information.
          </div>
        <?php endif; ?>
      </div>

    </div>
  </main>

  <?= view('p_footer'); ?>
</body>
</html>
