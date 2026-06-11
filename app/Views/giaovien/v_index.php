<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trang Giáo Viên</title>

  <!-- Đồng bộ style như học sinh -->
  <link rel="stylesheet" href="<?= base_url('assets/css/root.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/trangchu/layout.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/giaovien/giaovien.css') ?>">
</head>

<body>
  <?= view('p_header') ?>

  <!-- Mobile toggle -->
  <button id="gv-toggle" class="gv_btn_toggle" aria-label="Mở menu" aria-expanded="false">☰</button>
  <div id="gv-backdrop" class="gv_backdrop" aria-hidden="true"></div>

  <div class="giaovien_page">
    <div class="giaovien_leftnav" id="gv-sidebar">
      <a href="#" id="personal-info-link" class="active">Thông tin cá nhân</a>
      <a href="#" id="homeroom-link">Lớp chủ nhiệm</a>
      <a href="#" id="teaching-schedule-link">Quản lý điểm</a>

      <?php if (!empty($khoa)): ?>
        <div class="gv_nav_divider"></div>
        <div class="gv_nav_label">Dành cho trưởng khoa</div>
        <a href="#" id="department-head-link">Quản lý khoa</a>
        <a href="#" id="teaching-management-link">Quản lý giảng dạy</a>
        <a href="#" id="assignment-management-link">Quản lý phân công</a>
      <?php endif; ?>
    </div>

    <div class="giaovien_content">
      <div id="personal-info-area" class="content-panel" style="display:block;">
        <div class="gv_page_header">
          <h2 class="gv_page_title">Thông tin cá nhân</h2>
          <p class="gv_page_desc">Thông tin giáo viên trong hệ thống.</p>
        </div>

        <div class="gv_profile_card">
          <?php
            $gvFullName = trim(($giaovien['ho'] ?? '') . ' ' . ($giaovien['ten'] ?? ''));
            $gvIni = '';
            if ($gvFullName !== '') {
              $parts = preg_split('/\s+/', $gvFullName);
              $gvIni = mb_strtoupper(mb_substr(end($parts), 0, 1));
            }
          ?>
          <div class="gv_profile_top">
            <div class="gv_avatar"><?= esc($gvIni ?: 'GV') ?></div>
            <div>
              <div class="gv_name"><?= esc($gvFullName ?: 'N/A') ?></div>
              <div class="gv_meta">
                <span>Mã GV: <?= esc($giaovien['magv'] ?? 'N/A') ?></span>
              </div>
            </div>
          </div>

          <div class="gv_note">
            Chọn chức năng ở menu để quản lý lớp, điểm và giảng dạy.
          </div>
        </div>
      </div>

      <div id="homeroom-area" class="content-panel">
        <h2>Lớp chủ nhiệm</h2>
        <div id="homeroom-class-list"></div>
        <div id="homeroom-student-list"></div>
      </div>

      <div id="teaching-schedule-area" class="content-panel">
        <h2>Quản lý điểm</h2>
        <div id="assignment-list"></div>
      </div>

      <div id="grade-editor-area" class="content-panel"></div>
      <div id="department-head-area" class="content-panel"></div>

      <div id="teaching-management-area" class="content-panel">
        <h2>Quản lý giảng dạy</h2>
        <div id="teaching-management-class-list" class="clickable-list"></div>
        <div id="dayhoc-editor-area"></div>
      </div>

      <div id="assignment-management-area" class="content-panel"></div>
    </div>

    <div class="giaovien_footer">
      &copy; <?= date('Y') ?> Hệ thống Sổ Liên Lạc Điện Tử.
    </div>
  </div>

  <!-- UI script (offcanvas sidebar) -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const sidebar = document.getElementById('gv-sidebar');
      const btnToggle = document.getElementById('gv-toggle');
      const backdrop = document.getElementById('gv-backdrop');

      if (!sidebar || !btnToggle || !backdrop) return;

      const openSidebar = () => {
        sidebar.classList.add('gv_sidebar_open');
        backdrop.classList.add('open');
        btnToggle.setAttribute('aria-expanded', 'true');
      };

      const closeSidebar = () => {
        sidebar.classList.remove('gv_sidebar_open');
        backdrop.classList.remove('open');
        btnToggle.setAttribute('aria-expanded', 'false');
      };

      btnToggle.addEventListener('click', () => {
        const isOpen = sidebar.classList.contains('gv_sidebar_open');
        isOpen ? closeSidebar() : openSidebar();
      });

      backdrop.addEventListener('click', closeSidebar);

      document.querySelectorAll('.giaovien_leftnav a').forEach(a => {
        a.addEventListener('click', () => {
          if (window.matchMedia('(max-width: 900px)').matches) closeSidebar();
        });
      });

      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeSidebar();
      });
    });
  </script>

  <!-- SCRIPT BE (GIỮ NGUYÊN LOGIC) + thêm helper responsive table -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const contentPanels = Object.fromEntries([...document.querySelectorAll('.content-panel')].map(p => [p.id.replace('-area',''), p]));
      const links = Object.fromEntries([...document.querySelectorAll('.giaovien_leftnav a')].map(l => [l.id.replace('-link',''), l]));

      const siteUrl = '<?= site_url() ?>';
      const managedKhoa = <?= json_encode($khoa ?? []) ?>;
      let allMonHoc = [];
      let allTeachers = [];

      function showPanel(panelKey, activeLinkKey = null) {
        Object.values(contentPanels).forEach(p => p.style.display = 'none');
        Object.values(links).forEach(l => l && l.classList.remove('active'));
        if (contentPanels[panelKey]) contentPanels[panelKey].style.display = 'block';
        const linkToShow = links[activeLinkKey || panelKey];
        if (linkToShow) linkToShow.classList.add('active');
      }

      const apiFetch = (url, options = {}) => {
        return fetch(url, options).then(res => {
          if (!res.ok) return res.json().then(err => { throw new Error(err.messages?.error || `Lỗi ${res.status}`) });
          return res.json();
        });
      };

      /* ========= HELPER: làm table đẹp trên desktop + mobile ========= */
      function setHTML(el, html) {
        el.innerHTML = html;
        enhanceContainer(el);
      }

      function enhanceContainer(scope){
        if(!scope) return;
        scope.querySelectorAll('table').forEach(t => enhanceTable(t));
      }

      function enhanceTable(table){
        // wrap table => chỉ bảng scroll ngang, không ảnh hưởng panel
        if(!table.parentElement || !table.parentElement.classList.contains('table-wrap')){
          const wrap = document.createElement('div');
          wrap.className = 'table-wrap';
          table.parentNode.insertBefore(wrap, table);
          wrap.appendChild(table);
        }

        // nếu có thead => auto gán data-label cho từng td để mobile chuyển card
        const ths = [...table.querySelectorAll('thead th')].map(th => th.textContent.trim()).filter(Boolean);
        if(ths.length){
          table.classList.add('gv-table');
          table.querySelectorAll('tbody tr').forEach(tr => {
            const tds = [...tr.children].filter(x => x.tagName && x.tagName.toLowerCase() === 'td');
            tds.forEach((td, i) => {
              if(ths[i]) td.setAttribute('data-label', ths[i]);
            });
          });
        }
      }

      // --- Event Listeners ---
      Object.entries(links).forEach(([key, link]) => {
        if (!link) return;
        link.addEventListener('click', e => {
          e.preventDefault();
          switch (key) {
            case 'personal-info': showPanel('personal-info'); break;
            case 'homeroom': showPanel('homeroom'); fetchHomeroomClasses(); break;
            case 'teaching-schedule': showPanel('teaching-schedule'); fetchTeachingAssignments(); break;
            case 'department-head': showPanel('department-head'); loadManagedKhoaList(); break;
            case 'teaching-management': showPanel('teaching-management'); fetchClassesForTeachingManagement(); break;
            case 'assignment-management': showPanel('assignment-management'); loadAllClassesForAssignment(); break;
          }
        });
      });

      // --- Department Head: Quản lý khoa ---
      function loadManagedKhoaList() {
        const container = contentPanels['department-head'];
        let html = '<h2>Quản lý khoa</h2>';
        if (!managedKhoa || managedKhoa.length === 0) {
          html += '<p>Bạn không phải là trưởng khoa.</p>';
        } else {
          html += '<ul class="clickable-list">';
          managedKhoa.forEach(k => {
            html += `<li><a href="#" class="khoa-link" data-makhoa="${k.makhoa}" data-tenkhoa="${k.ten_khoa}">${k.ten_khoa}</a></li>`;
          });
          html += '</ul>';
        }
        setHTML(container, html);
        container.querySelectorAll('.khoa-link').forEach(link => {
          link.addEventListener('click', e => {
            e.preventDefault();
            loadClassesInKhoa(e.target.dataset.makhoa, e.target.dataset.tenkhoa);
          });
        });
      }

      function loadClassesInKhoa(makhoa, tenkhoa) {
        const container = contentPanels['department-head'];
        setHTML(container, `<p>Đang tải lớp cho khoa ${tenkhoa}...</p>`);
        apiFetch(`${siteUrl}giaovien/api/v1/classes-in-khoa/${makhoa}`)
          .then(classes => {
            let html = `<h2>Khoa: ${tenkhoa}</h2>`;
            html += `<button class="btn btn-sm btn-secondary back-to-khoa-list mb-3">Quay lại danh sách khoa</button>`;
            if (!classes || classes.length === 0) {
              html += '<p>Không có lớp nào trong khoa này.</p>';
            } else {
              html += '<table><thead><tr><th>Mã Lớp</th><th>Tên Lớp</th><th>GVCN</th><th>Hành động</th></tr></thead><tbody>';
              classes.forEach(c => {
                const gvcn = (c.ho && c.ten) ? `${c.ho} ${c.ten}` : 'Chưa có';
                html += `<tr><td>${c.malop}</td><td>${c.ten_lop}</td><td>${gvcn}</td>
                         <td><button class="btn btn-sm student-list-btn" data-malop="${c.malop}" data-tenlop="${c.ten_lop}">Xem DSHS</button></td></tr>`;
              });
              html += '</tbody></table><div id="class-student-list"></div>';
            }
            setHTML(container, html);
            container.querySelector('.back-to-khoa-list').addEventListener('click', () => loadManagedKhoaList());
            container.querySelectorAll('.student-list-btn').forEach(btn => {
              btn.addEventListener('click', e => {
                fetchStudentsForClass(e.target.dataset.malop, document.getElementById('class-student-list'), `Danh sách học sinh lớp ${e.target.dataset.tenlop}`);
              });
            });
          })
          .catch(err => setHTML(container, `<p style="color:red;">${err.message}</p><button class="btn btn-sm btn-secondary back-to-khoa-list">Quay lại</button>`));
      }

      // --- Assignment Management: Quản lý phân công ---
      function loadAllClassesForAssignment() {
        const container = contentPanels['assignment-management'];
        setHTML(container, '<h2>Quản lý phân công</h2><p>Đang tải danh sách lớp...</p>');
        apiFetch(`${siteUrl}giaovien/api/v1/all-classes`)
          .then(classes => {
            let html = '<h2>Quản lý phân công</h2><p>Chọn một lớp để quản lý phân công giáo viên dạy.</p>';
            if (!classes || classes.length === 0) {
              html += '<p>Không có lớp nào trong hệ thống.</p>';
            } else {
              html += '<div class="clickable-list"><ul>';
              classes.forEach(c => {
                html += `<li><a href="#" class="assignment-class-link" data-malop="${c.malop}" data-tenlop="${c.ten_lop}">${c.ten_lop} (${c.malop})</a></li>`;
              });
              html += '</ul></div><div id="assignment-editor-area"></div>';
            }
            setHTML(container, html);
            container.querySelectorAll('.assignment-class-link').forEach(link => {
              link.addEventListener('click', e => {
                e.preventDefault();
                loadAssignmentEditor(e.target.dataset.malop, e.target.dataset.tenlop);
              });
            });
          })
          .catch(err => setHTML(container, `<p style="color:red;">${err.message}</p>`));
      }

      function loadAssignmentEditor(malop, tenlop) {
        const editorContainer = document.getElementById('assignment-editor-area');
        setHTML(editorContainer, `<p>Đang tải trình chỉnh sửa phân công cho lớp ${tenlop}...</p>`);

        const assignmentsPromise = apiFetch(`${siteUrl}giaovien/api/v1/assignments-for-class/${malop}`);
        const teachersPromise = allTeachers.length > 0 ? Promise.resolve(allTeachers) : apiFetch(`${siteUrl}giaovien/api/v1/all-teachers`).then(data => { allTeachers = data; return data; });

        Promise.all([assignmentsPromise, teachersPromise])
          .then(([assignments, teachers]) => {
            renderAssignmentEditor(editorContainer, assignments, teachers, malop, tenlop);
          })
          .catch(err => setHTML(editorContainer, `<p style="color:red;">${err.message}</p>`));
      }

      function renderAssignmentEditor(container, assignments, teachers, malop, tenlop) {
        let html = `<h3>Phân công giáo viên cho Lớp: ${tenlop}</h3>`;
        if (!assignments || assignments.length === 0) {
          html += '<p>Lớp này chưa được cấu hình môn học. Vui lòng vào "Quản lý giảng dạy" để thêm môn học cho lớp.</p>';
          setHTML(container, html);
          return;
        }

        const teacherOptions = `<option value="">-- Bỏ chọn --</option>` + teachers.map(t => `<option value="${t.magv}">${t.ho} ${t.ten} (${t.magv})</option>`).join('');

        html += `<table class="data-table"><thead><tr><th>Môn học</th><th>Giáo viên được phân công</th></tr></thead><tbody>`;
        assignments.forEach(a => {
          html += `<tr data-dayhoc-id="${a.day_hoc_id}" data-phancong-id="${a.phan_cong_id || ''}">
                    <td>${a.ten_mon} (${a.mamon})</td>
                    <td><select class="teacher-select">${teacherOptions}</select></td>
                   </tr>`;
        });
        html += `</tbody></table><button class="btn btn-success" id="save-assignments-btn">Lưu phân công</button>`;
        setHTML(container, html);

        assignments.forEach(a => {
          if (a.magv) {
            const row = container.querySelector(`tr[data-dayhoc-id="${a.day_hoc_id}"]`);
            if(row) row.querySelector('select.teacher-select').value = a.magv;
          }
        });

        container.querySelector('#save-assignments-btn').addEventListener('click', () => saveAllAssignments(malop, tenlop));
      }

      function saveAllAssignments(malop, tenlop) {
        const payload = { assignments: [] };
        document.querySelectorAll('#assignment-editor-area tbody tr').forEach(row => {
          payload.assignments.push({
            day_hoc_id: row.dataset.dayhocId,
            phan_cong_id: row.dataset.phancongId,
            magv: row.querySelector('select.teacher-select').value
          });
        });

        const btn = document.getElementById('save-assignments-btn');
        btn.textContent = 'Đang lưu...';
        btn.disabled = true;

        apiFetch(`${siteUrl}giaovien/api/v1/assignments`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          body: JSON.stringify(payload)
        })
        .then(res => {
          alert(res.message);
          loadAssignmentEditor(malop, tenlop);
        })
        .catch(err => {
          alert('Lỗi: ' + err.message);
        })
        .finally(() => {
          btn.textContent = 'Lưu phân công';
          btn.disabled = false;
        });
      }

      // --- Generic & Legacy Functions ---
      function fetchStudentsForClass(malop, containerEl, title = 'Danh sách học sinh') {
        setHTML(containerEl, `<p>Đang tải danh sách học sinh cho lớp ${malop}...</p>`);
        apiFetch(`${siteUrl}giaovien/api/v1/students-in-class/${malop}`)
          .then(students => {
            let html = `<h4>${title}</h4>`;
            if (!students || students.length === 0) {
              html += '<p>Không có học sinh nào trong lớp này.</p>';
            } else {
              html += '<table><thead><tr><th>Mã HS</th><th>Họ</th><th>Tên</th><th>Ngày sinh</th><th>Email</th></tr></thead><tbody>';
              students.forEach(s => {
                html += `<tr><td>${s.mahs}</td><td>${s.ho}</td><td>${s.ten}</td><td>${s.ngay_sinh || ''}</td><td>${s.email || ''}</td></tr>`;
              });
              html += '</tbody></table>';
            }
            setHTML(containerEl, html);
          })
          .catch(err => setHTML(containerEl, `<p style="color:red;">${err.message}</p>`));
      }

      function fetchHomeroomClasses() {
        const listEl = document.getElementById('homeroom-class-list');
        const studentListEl = document.getElementById('homeroom-student-list');
        setHTML(listEl, '<p>Đang tải...</p>');
        setHTML(studentListEl, '');

        apiFetch(`${siteUrl}giaovien/api/v1/homeroom-classes`)
          .then(classes => {
            if (!classes || classes.length === 0) {
              setHTML(listEl, '<p>Bạn không phải là giáo viên chủ nhiệm của lớp nào.</p>');
              return;
            }
            let html = '<div class="clickable-list"><ul>';
            classes.forEach(c => {
              html += `<li><a href="#" class="homeroom-class-link" data-malop="${c.malop}">${c.ten_lop}</a></li>`;
            });
            html += '</ul></div>';
            setHTML(listEl, html);
            listEl.querySelectorAll('.homeroom-class-link').forEach(link => {
              link.addEventListener('click', e => {
                e.preventDefault();
                fetchStudentsForClass(e.target.dataset.malop, studentListEl);
              });
            });
          })
          .catch(err => setHTML(listEl, `<p style="color:red;">${err.message}</p>`));
      }

      function fetchClassesForTeachingManagement() {
        const classListEl = document.getElementById('teaching-management-class-list');
        const editorEl = document.getElementById('dayhoc-editor-area');
        setHTML(classListEl, '<p>Đang tải...</p>');
        setHTML(editorEl, '');

        const promises = managedKhoa.map(k => apiFetch(`${siteUrl}giaovien/api/v1/classes-in-khoa/${k.makhoa}`));
        Promise.all(promises)
          .then(results => {
            const classes = results.flat();
            if (classes.length === 0) { setHTML(classListEl, '<p>Không có lớp nào trong các khoa bạn quản lý.</p>'); return; }
            let html = '<ul>';
            classes.forEach(c => {
              html += `<li><a href="#" class="dayhoc-mgmt-class-link" data-malop="${c.malop}" data-tenlop="${c.ten_lop}">${c.ten_lop}</a></li>`;
            });
            html += '</ul>';
            classListEl.classList.add('clickable-list');
            setHTML(classListEl, html);

            classListEl.querySelectorAll('.dayhoc-mgmt-class-link').forEach(link => {
              link.addEventListener('click', e => { e.preventDefault(); loadDayHocEditor(e.target.dataset.malop, e.target.dataset.tenlop); });
            });
          })
          .catch(err => setHTML(classListEl, `<p style="color:red;">Lỗi khi tải danh sách lớp: ${err.message}</p>`));
      }

      function loadDayHocEditor(malop, tenlop) {
        const editorEl = document.getElementById('dayhoc-editor-area');
        setHTML(editorEl, '<p>Đang tải...</p>');

        const dayhocPromise = apiFetch(`${siteUrl}giaovien/api/v1/dayhoc-in-class/${malop}`);
        const monhocPromise = allMonHoc.length > 0 ? Promise.resolve(allMonHoc) : apiFetch(`${siteUrl}giaovien/api/v1/monhoc`).then(data => { allMonHoc = data; return data; });

        Promise.all([dayhocPromise, monhocPromise])
          .then(([dayhocItems, monhocList]) => { renderDayHocEditor(editorEl, dayhocItems, monhocList, malop, tenlop); })
          .catch(err => setHTML(editorEl, `<p style="color:red;">${err.message}</p>`));
      }

      function renderDayHocEditor(container, items, monhocList, malop, tenlop) {
        let html = `<h3>Quản lý môn học cho Lớp ${tenlop}</h3>
          <table class="data-table">
            <thead><tr><th>Môn học</th><th>Năm học</th><th>Học kỳ</th><th>Ngày BĐ</th><th>Ngày KT</th></tr></thead><tbody>`;

        items.forEach(item => {
          html += `<tr data-id="${item.id}" data-original='${JSON.stringify(item)}'>
            <td>${item.ten_mon} (${item.mamon})</td>
            <td><input type="number" value="${item.nam_hoc}" class="dayhoc-namhoc"></td>
            <td><input type="number" value="${item.hoc_ky}" class="dayhoc-hocky"></td>
            <td><input type="date" value="${item.ngay_bat_dau}" class="dayhoc-bd"></td>
            <td><input type="date" value="${item.ngay_ket_thuc}" class="dayhoc-kt"></td>
          </tr>`;
        });

        html += `</tbody></table><hr><h4>Thêm phân công mới</h4>
        <table class="data-table"><tbody id="new-dayhoc-row">
          <tr><td>Môn học</td><td><select class="dayhoc-mamon-new"><option value="">Chọn môn</option>${monhocList.map(m => `<option value="${m.mamon}">${m.ten_mon} (${m.mamon})</option>`).join('')}</select></td></tr>
          <tr><td>Năm học</td><td><input type="number" placeholder="YYYY" class="dayhoc-namhoc-new"></td></tr>
          <tr><td>Học kỳ</td><td><input type="number" placeholder="1, 2, hoặc 3" class="dayhoc-hocky-new"></td></tr>
          <tr><td>Ngày bắt đầu</td><td><input type="date" class="dayhoc-bd-new"></td></tr>
          <tr><td>Ngày kết thúc</td><td><input type="date" class="dayhoc-kt-new"></td></tr>
        </tbody></table>
        <button id="add-dayhoc-btn" class="btn">Thêm</button>
        <button id="save-dayhoc-btn" class="btn btn-success">Lưu tất cả thay đổi</button>`;

        setHTML(container, html);
        container.querySelector('#add-dayhoc-btn').addEventListener('click', () => addNewDayHoc(malop, tenlop));
        container.querySelector('#save-dayhoc-btn').addEventListener('click', () => saveAllDayHoc(malop, tenlop));
      }

      function addNewDayHoc(malop, tenlop) {
        const row = document.getElementById('new-dayhoc-row');
        const payload = {
          malop: malop,
          mamon: row.querySelector('.dayhoc-mamon-new').value,
          nam_hoc: row.querySelector('.dayhoc-namhoc-new').value,
          hoc_ky: row.querySelector('.dayhoc-hocky-new').value,
          ngay_bat_dau: row.querySelector('.dayhoc-bd-new').value,
          ngay_ket_thuc: row.querySelector('.dayhoc-kt-new').value,
        };
        if (!payload.mamon || !payload.nam_hoc || !payload.hoc_ky || !payload.ngay_bat_dau || !payload.ngay_ket_thuc) {
          alert('Vui lòng điền đầy đủ thông tin cho phân công mới.');
          return;
        }
        apiFetch(`${siteUrl}giaovien/api/v1/dayhoc`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify(payload) })
          .then(() => { alert('Thêm phân công thành công!'); loadDayHocEditor(malop, tenlop); })
          .catch(err => alert(`Lỗi: ${err.message}`));
      }

      function saveAllDayHoc(malop, tenlop) {
        const updates = [];
        document.querySelectorAll('#dayhoc-editor-area tbody tr[data-id]').forEach(row => {
          const originalData = JSON.parse(row.dataset.original);
          const currentData = {
            id: originalData.id,
            malop: malop,
            nam_hoc: row.querySelector('.dayhoc-namhoc').value,
            hoc_ky: row.querySelector('.dayhoc-hocky').value,
            ngay_bat_dau: row.querySelector('.dayhoc-bd').value,
            ngay_ket_thuc: row.querySelector('.dayhoc-kt').value,
          };
          const hasChanged =
            originalData.nam_hoc != currentData.nam_hoc ||
            originalData.hoc_ky != currentData.hoc_ky ||
            originalData.ngay_bat_dau != currentData.ngay_bat_dau ||
            originalData.ngay_ket_thuc != currentData.ngay_ket_thuc;

          if(hasChanged) updates.push(currentData);
        });

        if (updates.length === 0) { alert('Không có thay đổi nào để lưu.'); return; }

        apiFetch(`${siteUrl}giaovien/api/v1/dayhoc`, { method: 'PUT', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify({ updates: updates }) })
          .then(() => { alert('Lưu thay đổi thành công!'); loadDayHocEditor(malop, tenlop); })
          .catch(err => alert(`Lỗi: ${err.message}`));
      }

      function fetchTeachingAssignments() {
        const listEl = document.getElementById('assignment-list');
        setHTML(listEl, '<p>Đang tải danh sách lớp/môn...</p>');
        apiFetch(`${siteUrl}giaovien/api/v1/teaching-assignments`)
          .then(assignments => {
            if (!assignments || assignments.length === 0) { setHTML(listEl, '<p>Không có dữ liệu.</p>'); return; }
            let html = '<ul class="clickable-list">';
            assignments.forEach(a => {
              html += `<li><a href="#" class="assignment-link" data-dayhoc-id="${a.phan_cong_id}">${a.ten_mon} - Lớp ${a.ten_lop} (Năm ${a.nam_hoc} - Kỳ ${a.hoc_ky})</a></li>`;
            });
            html += '</ul>';
            setHTML(listEl, html);

            listEl.querySelectorAll('.assignment-link').forEach(link => {
              link.addEventListener('click', e => { e.preventDefault(); loadGradeEditor(e.target.dataset.dayhocId); });
            });
          })
          .catch(err => setHTML(listEl, `<p style="color:red;">Lỗi khi tải: ${err.message}</p>`));
      }

      function loadGradeEditor(dayHocId) {
        showPanel('grade-editor', 'teaching-schedule');
        setHTML(contentPanels['grade-editor'], '<p>Đang tải bảng điểm...</p>');
        apiFetch(`${siteUrl}giaovien/api/v1/grades-by-assignment/${dayHocId}`)
          .then(data => renderGradeEditor(data, dayHocId))
          .catch(err => setHTML(contentPanels['grade-editor'], `<p style="color:red;">Lỗi khi tải bảng điểm: ${err.message}</p>`));
      }

      function renderGradeEditor(data, dayHocId) {
        const { assignment_info, students } = data;
        const diemCauTruc = assignment_info.diem_cau_truc || [];

        let html = `<h3>Bảng điểm: ${assignment_info.ten_mon} - Lớp ${assignment_info.ten_lop}</h3>
          <button class="btn btn-sm btn-secondary mb-3" onclick="document.getElementById('teaching-schedule-link').click()">Quay lại danh sách</button>
          <table class="data-table">
            <thead><tr><th>Mã HS</th><th>Họ</th><th>Tên</th>${diemCauTruc.map(c => `<th>${c.name}</th>`).join('')}</tr></thead><tbody>`;

        students.forEach(s => {
          html += `<tr data-mahs="${s.hoc_sinh.mahs}" data-diem-id="${s.diem ? s.diem.id : ''}">
            <td>${s.hoc_sinh.mahs}</td><td>${s.hoc_sinh.ho}</td><td>${s.hoc_sinh.ten}</td>`;

          const diemChiTietMap = new Map(s.diem && s.diem.diem_chi_tiet ? s.diem.diem_chi_tiet.map(item => [item.id, item.diem]) : []);
          diemCauTruc.forEach(c => {
            const score = diemChiTietMap.get(c.id) || '';
            html += `<td><input type="number" step="0.1" min="0" max="10" data-cautruc-id="${c.id}" value="${score}" /></td>`;
          });

          html += `</tr>`;
        });

        html += `</tbody></table><button id="save-grades-btn" class="btn btn-success">Lưu Bảng Điểm</button>`;

        setHTML(contentPanels['grade-editor'], html);
        document.getElementById('save-grades-btn').addEventListener('click', () => saveGrades(dayHocId));
      }

      function saveGrades(dayHocId) {
        const gradesData = [];
        document.querySelectorAll('#grade-editor-area tbody tr').forEach(row => {
          const diemChiTiet = [];
          row.querySelectorAll('input[type="number"]').forEach(input => {
            if (input.value !== '') diemChiTiet.push({ id: input.dataset.cautrucId, diem: parseFloat(input.value) });
          });
          gradesData.push({ mahs: row.dataset.mahs, diem_id: row.dataset.diemId || null, diem_chi_tiet: diemChiTiet });
        });

        const payload = { day_hoc_id: dayHocId, grades: gradesData };
        const saveBtn = document.getElementById('save-grades-btn');
        saveBtn.textContent = 'Đang lưu...';
        saveBtn.disabled = true;

        apiFetch(`${siteUrl}giaovien/api/v1/grades-by-assignment`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          body: JSON.stringify(payload)
        })
          .then(result => { alert(result.message); loadGradeEditor(dayHocId); })
          .catch(err => { alert(`Lỗi: ${err.message}`); })
          .finally(() => { saveBtn.textContent = 'Lưu Bảng Điểm'; saveBtn.disabled = false; });
      }

      // Initial view
      showPanel('personal-info');
    });
  </script>
</body>

</html>
