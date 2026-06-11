<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sổ Liên Lạc Điện Tử</title>
  
  <link rel="stylesheet" href="<?= base_url('assets/css/root.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/trangchu/layout.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/trangchu/trangchu.css') ?>">
</head>

<body>
  <?= view('p_header') ?>

  <section class="hero_section">
    <div class="container">
      <h1 class="hero_title">Nền tảng Sổ Liên Lạc Điện Tử</h1>
      <p class="hero_subtitle">Kết nối Nhà trường – Giáo viên – Phụ huynh – Học sinh</p>
      <a class="btn_hero" href="<?= site_url('login') ?>">Bắt đầu ngay</a>
    </div>
  </section>

  <section class="features_section">
    <div class="container">
      <h2 class="features_title">Vì sao chọn Sổ Liên Lạc Điện Tử?</h2>

      <div class="features_grid">
        <div class="feature_item">
          <div class="feature_number">1</div>
          <p>Cập nhật điểm – học tập – hạnh kiểm theo thời gian thực.</p>
        </div>

        <div class="feature_item">
          <div class="feature_number">2</div>
          <p>Kết nối giáo viên và phụ huynh qua tin nhắn – thông báo.</p>
        </div>

        <div class="feature_item">
          <div class="feature_number">3</div>
          <p>Nhà trường quản lý thống kê – báo cáo tổng hợp chính xác.</p>
        </div>
      </div>
    </div>
  </section>

  <?= view('p_footer') ?>
</body>
</html>
