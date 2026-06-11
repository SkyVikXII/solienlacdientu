<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tính năng | Sổ Liên Lạc Điện Tử</title>

  <link rel="stylesheet" href="<?= base_url('assets/css/root.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/trangchu/layout.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/trangchu/tinhnang.css') ?>">
</head>

<body>
  <?= view('p_header') ?>

  <!-- HERO -->
  <section class="feat_hero">
    <div class="container">
      <h1 class="feat_title">Tính năng nổi bật</h1>
      <p class="feat_sub">
        Một vài tính năng mẫu để bạn làm khung trước. Sau này muốn thêm mục nào, chỉ cần copy thêm card.
      </p>

      <div class="feat_actions">
        <a class="btn_primary" href="<?= site_url('login') ?>">Dùng thử</a>
        <a class="btn_outline" href="#feat-list">Xem nhanh</a>
      </div>
    </div>
  </section>

  <!-- LIST -->
  <section class="feat_section" id="feat-list">
    <div class="container">
      <h2 class="section_title">Danh sách tính năng</h2>
      <p class="section_desc">
        Chia theo nhóm đối tượng: Học sinh/Phụ huynh – Giáo viên – Nhà trường.
      </p>

      <div class="feat_grid">
        <div class="feat_card">
          <div class="feat_icon">📊</div>
          <h3>Xem điểm & bảng điểm</h3>
          <p>Theo học kỳ, theo môn, hiển thị điểm chi tiết và điểm tổng hợp.</p>
        </div>

        <div class="feat_card">
          <div class="feat_icon">🧾</div>
          <h3>Thông tin cá nhân</h3>
          <p>Thông tin cơ bản của học sinh, lớp, năm học, trạng thái học tập.</p>
        </div>

        <div class="feat_card">
          <div class="feat_icon">🔔</div>
          <h3>Thông báo</h3>
          <p>Nhà trường/giáo viên gửi thông báo đến học sinh và phụ huynh.</p>
        </div>

        <div class="feat_card">
          <div class="feat_icon">📚</div>
          <h3>Tài liệu – Bài tập</h3>
          <p>Tải tài liệu theo môn học, lọc theo ngày upload (sau này bạn bổ sung).</p>
        </div>

        <div class="feat_card">
          <div class="feat_icon">🗓️</div>
          <h3>Thời khóa biểu</h3>
          <p>Xem lịch học theo tuần, theo ngày; cập nhật khi có thay đổi.</p>
        </div>

        <div class="feat_card">
          <div class="feat_icon">💬</div>
          <h3>Tin nhắn với giáo viên</h3>
          <p>Kênh trao đổi giữa phụ huynh/học sinh và giáo viên.</p>
        </div>
      </div>

      <div class="feat_note">
        <strong>Lưu ý:</strong> Nội dung chỉ là demo do nhóm sinh viên thực tập viết.
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="feat_cta">
    <div class="container cta_box">
      <div>
        <h2 class="cta_title">Sẵn sàng triển khai?</h2>
        <p class="cta_desc">Đăng nhập để trải nghiệm website (học sinh/giáo viên/admin).</p>
      </div>
      <a class="btn_primary" href="<?= site_url('login') ?>">Đăng nhập</a>
    </div>
  </section>

  <?= view('p_footer') ?>
</body>
</html>
