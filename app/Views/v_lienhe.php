<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liên hệ</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/root.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/trangchu/layout.css') ?>">
  <style>
      .page-content { padding: 60px 0; min-height: 60vh; }
      .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
      .contact-info p { margin-bottom: 10px; font-size: 1.1rem; }
      .contact-form input, .contact-form textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 4px; }
      .btn-send { background: var(--primary-color); color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
      @media(max-width: 768px) { .contact-grid { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
  <?= view('p_header') ?>

  <div class="container page-content">
      <h1 class="page-title">Liên hệ với chúng tôi (demo)</h1>

      <div class="contact-grid">
          <div class="contact-info">
              <h3>Thông tin liên lạc</h3>
              <p>📍 <strong>Địa chỉ:</strong> ABC, BCD, VL</p>
              <p>📧 <strong>Email:</strong> email@email.email</p>
              <p>☎️ <strong>Hotline:</strong> 0123 456 789</p>
              <p>🕒 <strong>Giờ làm việc:</strong> Thứ 2 - Thứ 6 (7:00 - 17:00)</p>
          </div>

          <div class="contact-form">
              <h3>Gửi tin nhắn</h3>
              <form action="#" method="post" onsubmit="alert('Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm nhất.'); return false;">
                  <input type="text" placeholder="Họ và tên của bạn" required>
                  <input type="email" placeholder="Email liên hệ" required>
                  <textarea rows="5" placeholder="Nội dung cần hỗ trợ..." required></textarea>
                  <button type="submit" class="btn-send">Gửi tin nhắn</button>
              </form>
          </div>
      </div>
  </div>

  <?= view('p_footer') ?>
</body>
</html>