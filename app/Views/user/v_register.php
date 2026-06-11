<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng ký</title>

  <link rel="stylesheet" href="<?= base_url('assets/css/root.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/trangchu/layout.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/user.css') ?>">
</head>

<body class="u_body">
  <?= view('p_header'); ?>

  <main class="u_main">
    <div class="u_container u_auth_wrap">
      <div class="u_card">
        <h2 class="u_title">Đăng ký tài khoản</h2>
        <p class="u_subtitle">Tạo tài khoản để sử dụng hệ thống</p>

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

        <?php
          $validation_errors = session()->getFlashdata('errors');
          if ($validation_errors) :
        ?>
          <div class="u_alert u_alert_error" style="margin-bottom:12px;">
            <ul class="u_errors">
              <?php foreach ($validation_errors as $error) : ?>
                <li><?= esc($error) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form id="registerForm" class="u_form" action="<?= base_url('/register') ?>" method="post">
          <div>
            <div class="u_label">Tên đăng nhập</div>
            <input class="u_input" type="text" name="username" id="username" placeholder="Username" required value="<?= old('username') ?>">
          </div>

          <div>
            <div class="u_label">Mật khẩu</div>
            <input class="u_input" type="password" name="password" id="password" placeholder="Password" required>
          </div>

          <div>
            <div class="u_label">Xác nhận mật khẩu</div>
            <input class="u_input" type="password" name="repassword" id="repassword" placeholder="Confirm Password" required>
          </div>

          <div>
            <div class="u_label">Vai trò</div>
            <select class="u_select" name="role" id="role-select" onchange="toggleMaInput()" required>
              <option value="">Select Role...</option>
              <option value="user">User</option>
              <option value="hocsinh">Học Sinh</option>
              <option value="giaovien">Giáo Viên</option>
            </select>
          </div>

          <div id="ma-field" style="display:none;">
            <div class="u_label">Mã học sinh / giáo viên</div>
            <input class="u_input" type="text" name="ma" id="ma-input" placeholder="Mã học sinh / giáo viên">
          </div>

          <button class="u_btn" type="submit">Đăng ký</button>
        </form>

        <p class="u_linkline">
          Đã có tài khoản? <a href="<?= site_url('login') ?>">Đăng nhập</a>
        </p>
      </div>
    </div>
  </main>

  <?= view('p_footer'); ?>

  <script>
    const clientSideErrorsDiv = document.createElement('div');
    clientSideErrorsDiv.className = 'u_alert u_alert_error';
    clientSideErrorsDiv.style.display = 'none';
    clientSideErrorsDiv.style.marginBottom = '12px';
    document.querySelector('.u_card').insertBefore(clientSideErrorsDiv, document.getElementById('registerForm'));

    function displayClientSideErrors(errors) {
      clientSideErrorsDiv.innerHTML = '<ul class="u_errors">' + errors.map(err => `<li>${err}</li>`).join('') + '</ul>';
      clientSideErrorsDiv.style.display = errors.length > 0 ? 'block' : 'none';
    }

    document.getElementById('registerForm').addEventListener('submit', function(event) {
      let errors = [];
      const username = document.getElementById('username').value;
      const password = document.getElementById('password').value;
      const repassword = document.getElementById('repassword').value;
      const role = document.getElementById('role-select').value;
      const ma = document.getElementById('ma-input').value;

      displayClientSideErrors([]);

      if (!username) errors.push('Tên đăng nhập không được để trống.');
      if (password.length < 6) errors.push('Mật khẩu phải có ít nhất 6 ký tự.');
      if (password !== repassword) errors.push('Mật khẩu xác nhận không khớp.');
      if ((role === 'hocsinh' || role === 'giaovien') && !ma) errors.push('Mã học sinh/giáo viên là bắt buộc.');

      if (errors.length > 0) {
        event.preventDefault();
        displayClientSideErrors(errors);
      }
    });

    function toggleMaInput() {
      var roleSelect = document.getElementById("role-select");
      var selectedRole = roleSelect.value;
      var maInput = document.getElementById("ma-input");
      var maField = document.getElementById("ma-field");

      if (selectedRole === "hocsinh" || selectedRole === "giaovien") {
        maField.style.display = "block";
        maInput.required = true;
      } else {
        maField.style.display = "none";
        maInput.required = false;
        maInput.value = "";
      }
    }

    document.addEventListener('DOMContentLoaded', toggleMaInput);
  </script>
</body>
</html>
