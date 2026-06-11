<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Điều khoản sử dụng</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/root.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/trangchu/layout.css') ?>">
  <style>
      .page-content { padding: 60px 0; min-height: 60vh; }
      .page-title { color: var(--primary-color); margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
      .policy-item { margin-bottom: 20px; }
      .policy-item h3 { color: #333; margin-bottom: 10px; font-size: 1.2rem; }
      .policy-item p { line-height: 1.6; color: #555; }
  </style>
</head>
<body>
  <?= view('p_header') ?>

  <div class="container page-content">
      <h1 class="page-title">Điều khoản sử dụng (demo)</h1>
      
      <div class="policy-item">
          <h3>1. Giới thiệu chung</h3>
          <p>Chào mừng bạn đến với hệ thống Sổ Liên Lạc Điện Tử. Khi sử dụng hệ thống này, bạn đồng ý tuân thủ các quy định dưới đây.</p>
      </div>

      <div class="policy-item">
          <h3>2. Quyền và trách nhiệm của người dùng</h3>
          <p>Người dùng (Giáo viên, Phụ huynh, Học sinh) có trách nhiệm bảo mật thông tin tài khoản của mình. Không chia sẻ mật khẩu cho người khác.</p>
      </div>

      <div class="policy-item">
          <h3>3. Quyền riêng tư và bảo mật dữ liệu</h3>
          <p>Hệ thống cam kết bảo mật thông tin cá nhân và kết quả học tập của học sinh, chỉ sử dụng cho mục đích giáo dục và quản lý nhà trường.</p>
      </div>
  </div>

  <?= view('p_footer') ?>
</body>
</html>