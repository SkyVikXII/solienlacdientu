<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trang Học Sinh</title>

  <link rel="stylesheet" href="<?= base_url('assets/css/root.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/trangchu/layout.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/hocsinh/hocsinh.css') ?>">
</head>

<body>
  <?= view('p_header') ?>

  <button id="sv-toggle" class="sv_btn_toggle" aria-label="Mở menu" aria-expanded="false">☰</button>
  <div id="sv-backdrop" class="sv_backdrop" aria-hidden="true"></div>

  <div class="sinhvien_page">
    <div class="sinhvien_leftnav" id="sv-sidebar">
      <a href="<?= base_url('/') ?>" id="home-link">Trang chủ</a>

      <div class="sv_nav_divider"></div>

      <a href="#" id="info-link" class="active">Thông tin cá nhân</a>
      <a href="#" id="diem-link">Xem Điểm</a>

      <div class="sv_nav_divider"></div>

      <a href="<?= site_url('logout') ?>" id="logout-link" class="sv_danger">Đăng xuất</a>
    </div>

    <div class="sinhvien_content">
      <div id="content-area">
        <div class="sv_page_header">
          <h2 class="sv_page_title">Thông tin cá nhân</h2>
          <p class="sv_page_desc">
            Thông tin học sinh được nhà trường lưu trữ để phục vụ liên lạc, quản lý học tập và rèn luyện.
          </p>
        </div>

        <div class="sv_profile_card">
          <div class="sv_profile_top">
            <?php
              $fullName = trim(($sinhvien['ho'] ?? '') . ' ' . ($sinhvien['ten'] ?? ''));
              $ini = '';
              if ($fullName !== '') {
                $parts = preg_split('/\s+/', $fullName);
                $ini = mb_strtoupper(mb_substr(end($parts), 0, 1));
              }
            ?>
            <div class="sv_avatar"><?= esc($ini ?: 'HS') ?></div>

            <div class="sv_profile_title">
              <div class="sv_name"><?= esc($fullName) ?></div>
              <div class="sv_meta">
                <span>Mã HS: <?= esc($sinhvien['mahs'] ?? '') ?></span>
                <span class="sv_dot">•</span>
                <span>Email: <?= esc($sinhvien['email'] ?? '') ?></span>
              </div>
            </div>
          </div>

          <div class="sv_info_grid">
            <div class="sv_info_item">
              <div class="sv_label">Ngày sinh</div>
              <div class="sv_value"><?= esc($sinhvien['ngay_sinh'] ?? '') ?></div>
            </div>

            <div class="sv_info_item">
              <div class="sv_label">Giới tính</div>
              <div class="sv_value"><?= esc($sinhvien['gioi_tinh'] ?? '') ?></div>
            </div>

            <div class="sv_info_item">
              <div class="sv_label">Địa chỉ</div>
              <div class="sv_value"><?= esc($sinhvien['diachi'] ?? '') ?></div>
            </div>

            <div class="sv_info_item">
              <div class="sv_label">Họ và tên</div>
              <div class="sv_value"><?= esc($fullName) ?></div>
            </div>
          </div>

          <div class="sv_note">
            Chọn <b>"Xem Điểm"</b> từ menu bên trái để xem bảng điểm của bạn.
          </div>
        </div>
      </div>
    </div>

    <div class="sinhvien_footer">
      &copy; <?= date('Y') ?> Hệ thống Sổ Liên Lạc Điện Tử.
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const sidebar = document.getElementById('sv-sidebar');
      const btnToggle = document.getElementById('sv-toggle');
      const backdrop = document.getElementById('sv-backdrop');

      const infoLink = document.getElementById('info-link');
      const contentArea = document.getElementById('content-area');

      if (!sidebar || !btnToggle || !backdrop || !contentArea) return;

      const defaultInfoHtml = contentArea.innerHTML;

      const openSidebar = () => {
        sidebar.classList.add('sv_sidebar_open');
        backdrop.classList.add('open');
        btnToggle.setAttribute('aria-expanded', 'true');
      };

      const closeSidebar = () => {
        sidebar.classList.remove('sv_sidebar_open');
        backdrop.classList.remove('open');
        btnToggle.setAttribute('aria-expanded', 'false');
      };

      btnToggle.addEventListener('click', () => {
        const isOpen = sidebar.classList.contains('sv_sidebar_open');
        isOpen ? closeSidebar() : openSidebar();
      });

      backdrop.addEventListener('click', closeSidebar);

      document.querySelectorAll('.sinhvien_leftnav a').forEach(a => {
        a.addEventListener('click', () => {
          if (window.matchMedia('(max-width: 900px)').matches) closeSidebar();
        });
      });

      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeSidebar();
      });

      if (infoLink) {
        infoLink.addEventListener('click', function (e) {
          e.preventDefault();
          document.querySelectorAll('.sinhvien_leftnav a').forEach(link => link.classList.remove('active'));
          infoLink.classList.add('active');
          contentArea.innerHTML = defaultInfoHtml;
        });
      }
      
      // Clear cache khi logout
      const logoutLink = document.getElementById('logout-link');
      if(logoutLink){
          logoutLink.addEventListener('click', function(){
              sessionStorage.removeItem('hs_diem_cache');
          });
      }
    });
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const diemLink = document.getElementById('diem-link');
      const contentArea = document.getElementById('content-area');

      const CACHE_KEY = 'hs_diem_cache';
      const CACHE_DURATION = 2 * 60 * 1000; 

      if (!diemLink || !contentArea) return;

      diemLink.addEventListener('click', function(event) {
        event.preventDefault();
        
        document.querySelectorAll('.sinhvien_leftnav a').forEach(link => link.classList.remove('active'));
        diemLink.classList.add('active');

        contentArea.innerHTML = '<p>Đang tải bảng điểm...</p>';

        const cachedDataJSON = sessionStorage.getItem(CACHE_KEY);
        let useCache = false;

        if (cachedDataJSON) {
            try {
                const cached = JSON.parse(cachedDataJSON);
                const now = Date.now();
                if (now - cached.timestamp < CACHE_DURATION) {
                    console.log('Loading grades from Cache (Frontend Optimization)');
                    renderDiem(cached.data.diem, cached.data.sinhvien);
                    useCache = true;
                }
            } catch (e) {
                console.warn('Cache error, falling back to API');
                sessionStorage.removeItem(CACHE_KEY);
            }
        }

        if (!useCache) {
            console.log('Fetching grades from API...');
            fetch('<?= site_url('hocsinh/api/v1/diem/byhocsinh') ?>')
              .then(res => {
                if (!res.ok) throw new Error(`Network response was not ok: ${res.statusText}`);
                return res.json();
              })
              .then(response => {
                if (response.error) throw new Error(response.error);

                const cachePayload = {
                    timestamp: Date.now(),
                    data: response
                };
                sessionStorage.setItem(CACHE_KEY, JSON.stringify(cachePayload));

                renderDiem(response.diem, response.sinhvien);
              })
              .catch(error => {
                console.error('Error fetching grades:', error);
                contentArea.innerHTML = '<p>Không thể tải bảng điểm. Vui lòng kiểm tra kết nối mạng hoặc thử lại sau.</p>';
              });
        }
      });

      function renderDiem(diems, sinhvien) {
        if (!diems || diems.length === 0) {
          contentArea.innerHTML = '<h2>Bảng điểm</h2><p>Không có dữ liệu điểm.</p>';
          return;
        }

        let html = `<h2>Bảng điểm của học sinh: ${sinhvien.ho} ${sinhvien.ten}</h2>`;

        const diemsBySemester = diems.reduce((acc, diem) => {
          const key = `${diem.nam_hoc}-${diem.hoc_ky}`;
          if (!acc[key]) acc[key] = [];
          acc[key].push(diem);
          return acc;
        }, {});

        Object.keys(diemsBySemester).sort().reverse().forEach(semester => {
          const [namHoc, hocKy] = semester.split('-');
          html += `<h3>Năm học ${namHoc} - Học kỳ ${hocKy}</h3>`;

          diemsBySemester[semester].forEach(diem => {
            const monHocName = diem.ten_mon || 'N/A';
            const lopName = diem.ten_lop || 'N/A';
            const giaoVienName = (diem.gv_ho && diem.gv_ten) ? `${diem.gv_ho} ${diem.gv_ten}` : 'N/A';

            html += `<h4>${monHocName} - Lớp ${lopName} (GV: ${giaoVienName})</h4>`;

            const diemCauTruc = diem.diem_cau_truc;
            const diemChiTiet = diem.diem_chi_tiet;

            if (diemChiTiet && Array.isArray(diemChiTiet) && diemCauTruc && Array.isArray(diemCauTruc)) {
              const scoreMap = new Map(diemChiTiet.map(item => [item.id, item.diem]));

              html += `<table class="diem-table"><thead><tr>`;
              diemCauTruc.forEach(item => { html += `<th>${item.name}</th>`; });
              html += `<th>Tổng kết</th>`;
              html += `</tr></thead><tbody><tr>`;

              diemCauTruc.forEach(item => {
                const score = scoreMap.get(item.id);
                html += `<td>${score !== undefined ? score : 'N/A'}</td>`;
              });

              html += `<td><strong>${diem.diem_tong_hop !== null ? diem.diem_tong_hop : 'N/A'}</strong></td>`;
              html += `</tr></tbody></table>`;
            } else {
              html += `<p>Không có cấu trúc điểm chi tiết cho môn này.</p>`;
            }
          });
        });

        html += `<div style="margin-top: 20px; text-align: right;">
                    <button onclick="sessionStorage.removeItem('hs_diem_cache'); document.getElementById('diem-link').click();" 
                    style="padding: 5px 10px; cursor: pointer; background: #f0f0f0; border: 1px solid #ccc; border-radius: 4px;">
                    🔄 Cập nhật điểm mới nhất
                    </button>
                 </div>`;

        contentArea.innerHTML = html;
      }
    });
  </script>
</body>
</html>