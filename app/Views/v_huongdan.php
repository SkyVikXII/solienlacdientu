<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hướng dẫn sử dụng</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/root.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/trangchu/layout.css') ?>">
  <style>
      .page-content { padding: 60px 0; min-height: 60vh; }
      .page-title { color: var(--primary-color); margin-bottom: 30px; }
      .guide-card { background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid var(--primary-color); }
      .guide-card h3 { margin-top: 0; }
  </style>
</head>
<body>
  <?= view('p_header') ?>

  <div class="container page-content">
      <h1 class="page-title">Hướng dẫn sử dụng hệ thống (demo)</h1>

      <div class="guide-card">
          <h3>Dành cho Học sinh</h3>
          <p><strong>Bước 1:</strong> Đăng nhập bằng Mã học sinh và Mật khẩu được cấp.</p>
          <p><strong>Bước 2:</strong> Truy cập menu "Trang học sinh" để xem điểm số và thời khóa biểu.</p>
      </div>

      <div class="guide-card">
          <h3>Dành cho Giáo viên</h3>
          <p><strong>Bước 1:</strong> Đăng nhập bằng tài khoản Giáo viên.</p>
          <p><strong>Bước 2:</strong> Vào "Trang giáo viên" để quản lý lớp học, nhập điểm và xem lịch dạy.</p>
      </div>

      <div class="guide-card">
          <h3>Quên mật khẩu?</h3>
          <p>Vui lòng liên hệ phòng đào tạo hoặc quản trị viên hệ thống để được cấp lại mật khẩu mới.</p>
      </div>
  </div>

  <?= view('p_footer') ?>
</body>
</html>