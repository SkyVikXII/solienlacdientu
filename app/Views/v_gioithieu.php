<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Giới thiệu | Sổ Liên Lạc Điện Tử</title>

  <link rel="stylesheet" href="<?= base_url('assets/css/root.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/trangchu/layout.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/trangchu/gioithieu.css') ?>">
</head>

<body>
  <?= view('p_header') ?>

  <section class="about_hero">
    <div class="container">
      <h1 class="about_title">Giới thiệu hệ thống</h1>
      <p class="about_sub">
        Nền tảng Sổ Liên Lạc Điện Tử giúp kết nối Nhà trường – Giáo viên – Phụ huynh – Học sinh,
        tối ưu trao đổi thông tin và theo dõi học tập minh bạch.
      </p>

      <div class="about_actions">
        <a class="btn_primary" href="<?= site_url('tinhnang') ?>">Xem tính năng</a>
        <a class="btn_outline" href="<?= site_url('login') ?>">Đăng nhập</a>
      </div>
    </div>
  </section>

  <section class="about_section">
    <div class="container">
      <h2 class="section_title">Tại sao có Sổ Liên Lạc Điện Tử?</h2>
      <p class="section_desc">
        Trong thực tế, việc theo dõi điểm số, hạnh kiểm/rèn luyện, thông báo và trao đổi giữa giáo viên – phụ huynh
        thường rời rạc, mất thời gian và dễ thất lạc. Hệ thống này hướng tới quản lý tập trung, truy cập nhanh,
        dữ liệu rõ ràng, và dễ mở rộng cho nhiều trường.
      </p>

      <div class="about_grid">
        <div class="about_card">
          <div class="about_icon">⚡</div>
          <h3>Nhanh & thuận tiện</h3>
          <p>Tra cứu thông tin ở mọi nơi trên điện thoại hoặc máy tính.</p>
        </div>

        <div class="about_card">
          <div class="about_icon">🔒</div>
          <h3>Bảo mật & phân quyền</h3>
          <p>Phân quyền theo vai trò: học sinh/phụ huynh, giáo viên, admin.</p>
        </div>

        <div class="about_card">
          <div class="about_icon">📈</div>
          <h3>Minh bạch & theo dõi</h3>
          <p>Điểm số, nhận xét, thông báo được lưu trữ rõ ràng, dễ đối soát.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="about_section about_section_alt">
    <div class="container">
      <h2 class="section_title">Đối tượng sử dụng</h2>

      <div class="audience_grid">
        <div class="audience_item">
          <h3>Học sinh / Phụ huynh</h3>
          <ul>
            <li>Xem thông tin cá nhân</li>
            <li>Xem điểm theo học kỳ / môn</li>
            <li>Nhận thông báo từ giáo viên & nhà trường</li>
          </ul>
        </div>

        <div class="audience_item">
          <h3>Giáo viên</h3>
          <ul>
            <li>Quản lý lớp/ môn phụ trách</li>
            <li>Cập nhật điểm, nhận xét</li>
            <li>Gửi thông báo đến học sinh/phụ huynh</li>
          </ul>
        </div>

        <div class="audience_item">
          <h3>Nhà trường / Admin</h3>
          <ul>
            <li>Quản trị dữ liệu (lớp, môn, giáo viên, học sinh)</li>
            <li>Thống kê, tổng hợp</li>
            <li>Thiết lập quy trình vận hành</li>
          </ul>
        </div>
      </div>

      <div class="about_note">
        <strong>Lưu ý:</strong> Nội dung chỉ là demo do nhóm sinh viên thực tập viết.
      </div>
    </div>
  </section>

  <section class="about_cta">
    <div class="container cta_box">
      <div>
        <h2 class="cta_title">Bắt đầu trải nghiệm ngay</h2>
        <p class="cta_desc">Đăng nhập để truy cập dashboard theo vai trò của bạn.</p>
      </div>
      <a class="btn_primary" href="<?= site_url('login') ?>">Đăng nhập</a>
    </div>
  </section>

  <?= view('p_footer') ?>
</body>
</html>
