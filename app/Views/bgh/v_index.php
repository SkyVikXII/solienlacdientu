<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Trang Ban Giám Hiệu</title>

    <!-- Đồng bộ style như học sinh/giáo viên -->
    <link rel="stylesheet" href="<?= base_url('assets/css/root.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/trangchu/layout.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/bgh/bgh.css') ?>">
</head>
<body>

    <?= view('p_header') ?>

    <!-- Mobile toggle (giống giáo viên) -->
    <button id="bgh-toggle" class="bgh_btn_toggle" aria-label="Mở menu" aria-expanded="false">☰</button>
    <div id="bgh-backdrop" class="bgh_backdrop" aria-hidden="true"></div>

    <div class="bgh-page">
        <div class="bgh-nav" id="bgh-sidebar">
            <a href="#" class="nav-link active" data-target="monhoc">Môn học</a>
            <a href="#" class="nav-link" data-target="khoa">Khoa</a>
            <a href="#" class="nav-link" data-target="lop">Lớp</a>
            <a href="#" class="nav-link" data-target="giaovien">Giáo viên</a>
            <a href="#" class="nav-link" data-target="hocsinh">Học sinh</a>
            <a href="#" class="nav-link" data-target="lophoc">Phân lớp</a>
            <a href="#" class="nav-link" data-target="dayhoc">Dạy học</a>
            <a href="#" class="nav-link" data-target="phancong">Phân công</a>
            <a href="#" class="nav-link" data-target="diem">Xem Điểm</a>
        </div>

        <div class="bgh-content">
            <!-- JS will inject content here -->
        </div>
    </div>

    <!-- UI script (offcanvas sidebar) -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('bgh-sidebar');
            const btnToggle = document.getElementById('bgh-toggle');
            const backdrop = document.getElementById('bgh-backdrop');

            if (!sidebar || !btnToggle || !backdrop) return;

            const openSidebar = () => {
                sidebar.classList.add('bgh_sidebar_open');
                backdrop.classList.add('open');
                btnToggle.setAttribute('aria-expanded', 'true');
            };

            const closeSidebar = () => {
                sidebar.classList.remove('bgh_sidebar_open');
                backdrop.classList.remove('open');
                btnToggle.setAttribute('aria-expanded', 'false');
            };

            btnToggle.addEventListener('click', () => {
                const isOpen = sidebar.classList.contains('bgh_sidebar_open');
                isOpen ? closeSidebar() : openSidebar();
            });

            backdrop.addEventListener('click', closeSidebar);

            document.querySelectorAll('.bgh-nav a').forEach(a => {
                a.addEventListener('click', () => {
                    if (window.matchMedia('(max-width: 900px)').matches) closeSidebar();
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeSidebar();
            });
        });
    </script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const contentArea = document.querySelector('.bgh-content');
    const navLinks = document.querySelectorAll('.nav-link');
    const API_BASE_URL = "<?= base_url('bgh/api/v1/') ?>";

    /* ========= HELPER: responsive table (giống giaovien) ========= */
    function setHTML(html){
        contentArea.innerHTML = html;
        enhanceContainer(contentArea);
    }

    function enhanceContainer(scope){
        if(!scope) return;
        scope.querySelectorAll('table').forEach(t => enhanceTable(t));
    }

    function enhanceTable(table){
        // wrap table => chỉ bảng scroll ngang, không làm panel scroll ngang
        const parent = table.parentElement;
        const wrapped = parent && (parent.classList.contains('table-wrap') || parent.classList.contains('table-responsive'));
        if(!wrapped){
            const wrap = document.createElement('div');
            wrap.className = 'table-wrap';
            table.parentNode.insertBefore(wrap, table);
            wrap.appendChild(table);
        }

        // thead -> data-label => mobile table->card
        const ths = [...table.querySelectorAll('thead th')].map(th => th.textContent.trim()).filter(Boolean);
        if(ths.length){
            table.classList.add('bgh-table');
            table.querySelectorAll('tbody tr').forEach(tr => {
                const tds = [...tr.children].filter(x => x.tagName && x.tagName.toLowerCase() === 'td');
                tds.forEach((td, i) => {
                    if(ths[i]) td.setAttribute('data-label', ths[i]);
                });
            });
        }
    }

    const apiFetch = async (endpoint, options = {}) => {
        try {
            const response = await fetch(`${API_BASE_URL}${endpoint}`, options);
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || `Lỗi ${response.status}`);
            return data.data !== undefined ? data.data : data;
        } catch (error) {
            console.error("API Error:", error);
            alert(`Lỗi: ${error.message}`);
            throw error;
        }
    };

    const apiSubmit = async (endpoint, body, method) => {
        try {
            const response = await fetch(`${API_BASE_URL}${endpoint}`, {
                method,
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify(body),
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || `Lỗi ${response.status}`);
            alert(data.message || 'Thao tác thành công!');
            return true;
        } catch (error) {
            console.error("API Submit Error:", error);
            alert(`Thất bại: ${error.message}`);
            return false;
        }
    };

    const renderForm = async (config, itemData = null) => {
        let formFieldsHtml = '';
        for (const field of config.formFields) {
            const fieldId = `${config.entityName}-${field.name}`;
            const value = itemData ? (itemData[field.name] || '') : (field.default || '');
            const requiredAttr = field.required ? 'required' : '';
            const readonlyAttr = itemData && field.editable === false ? 'readonly' : '';
            if (field.type === 'select') {
                let optionsHtml = '<option value="">-- Chọn --</option>';
                const options = field.optionsApi ? await apiFetch(field.optionsApi) : (field.options || []);
                if (options) {
                    options.forEach(opt => {
                        const val = opt[field.optionValue] || opt.value;
                        const txt = field.optionFormatter ? field.optionFormatter(opt) : (opt[field.optionText] || opt.text);
                        optionsHtml += `<option value="${val}" ${val == value ? 'selected' : ''}>${txt}</option>`;
                    });
                }
                formFieldsHtml += `<div class="form-group"><label for="${fieldId}">${field.label}</label><select class="form-control" id="${fieldId}" name="${field.name}" ${requiredAttr}>${optionsHtml}</select></div>`;
            } else {
                formFieldsHtml += `<div class="form-group"><label for="${fieldId}">${field.label}</label><input type="${field.type}" class="form-control" id="${fieldId}" name="${field.name}" value="${value}" ${requiredAttr} ${readonlyAttr}></div>`;
            }
        }

        setHTML(`
            <h3>${itemData ? 'Sửa' : 'Thêm'} ${config.entityDisplayName}</h3>
            <form id="${config.entityName}-form">${formFieldsHtml}
                <button type="button" class="btn btn-secondary" id="back-to-list-btn">Quay lại</button>
                <button type="submit" class="btn btn-primary">Lưu</button>
            </form>`);

        document.getElementById('back-to-list-btn').addEventListener('click', () => switchPanel(config.entityName));
        document.getElementById(`${config.entityName}-form`).addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());
            const endpoint = itemData ? `${config.entityName}/${itemData.id}` : config.entityName;
            const method = itemData ? 'PUT' : 'POST';
            if (await apiSubmit(endpoint, data, method)) {
                switchPanel(config.entityName);
            }
        });
    };

    const renderList = (config, data) => {
        let tableHtml = `<p>Không có dữ liệu.</p>`;
        if (data && data.length > 0) {
            tableHtml = `<table class="table table-bordered table-hover"><thead><tr>
                ${config.columns.map(c => `<th>${c.label}</th>`).join('')}
                <th>Hành động</th></tr></thead><tbody>
                ${data.map(item => `<tr>
                    ${config.columns.map(c => `<td>${item[c.key] || ''}</td>`).join('')}
                    <td>
                        <button class="btn btn-sm btn-info edit-btn" data-id="${item.id}">Sửa</button>
                        <button class="btn btn-sm btn-danger delete-btn" data-id="${item.id}">Xóa</button>
                    </td></tr>`).join('')}
            </tbody></table>`;
        }

        setHTML(`<h3>Quản lý ${config.entityDisplayName}</h3>
            <button class="btn btn-primary mb-3" id="add-btn">Thêm mới</button>${tableHtml}`);

        document.getElementById('add-btn').addEventListener('click', () => renderForm(config));
        contentArea.querySelectorAll('.edit-btn').forEach(btn => btn.addEventListener('click', async e => {
            const item = await apiFetch(`${config.entityName}/${e.target.dataset.id}`);
            if (item) renderForm(config, item);
        }));
        contentArea.querySelectorAll('.delete-btn').forEach(btn => btn.addEventListener('click', async e => {
            if (confirm(`Bạn có chắc muốn xóa mục này?`)) {
                if (await apiSubmit(`${config.entityName}/${e.target.dataset.id}`, null, 'DELETE')) {
                    switchPanel(config.entityName);
                }
            }
        }));
    };

    const initDiemView = async () => {
        setHTML(`<h3>Xem Điểm</h3><p>Đang tải...</p>`);
        const khoas = await apiFetch('all-khoa');
        if (!khoas || !khoas.length) {
            setHTML(`<h3>Xem Điểm</h3><p>Không có khoa nào được tìm thấy.</p>`);
            return;
        }
        let html = `<h4>Chọn một khoa để xem các lớp:</h4><div class="clickable-list"><ul>`;
        khoas.forEach(k => { html += `<li><a href="#" data-makhoa="${k.makhoa}" data-tenkhoa="${k.ten_khoa}">${k.ten_khoa}</a></li>`; });
        html += `</ul></div>`;
        setHTML(`<h3>Xem Điểm</h3>${html}`);
        contentArea.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                renderLopListForDiem(e.target.dataset.makhoa, e.target.dataset.tenkhoa);
            });
        });
    };

    const renderLopListForDiem = async (makhoa, tenkhoa) => {
        setHTML(`<h3>Xem Điểm</h3><p>Đang tải...</p>`);
        const lops = await apiFetch(`classes-in-khoa/${makhoa}`);
        let html = `<button class="btn btn-secondary mb-3" id="back-to-khoa">Quay lại</button><h4>Khoa: ${tenkhoa}</h4>`;
        if (lops && lops.length) {
            html += `<p>Chọn lớp để xem phân công:</p><div class="clickable-list"><ul>`;
            lops.forEach(l => { html += `<li><a href="#" data-malop="${l.malop}" data-tenlop="${l.ten_lop}">${l.ten_lop}</a></li>`; });
            html += `</ul></div>`;
        } else {
            html += `<p>Không có lớp nào trong khoa này.</p>`;
        }
        setHTML(`<h3>Xem Điểm</h3>${html}`);
        document.getElementById('back-to-khoa').addEventListener('click', initDiemView);
        contentArea.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                renderAssignmentListForDiem(e.target.dataset.malop, e.target.dataset.tenlop, { makhoa, tenkhoa });
            });
        });
    };

    const renderAssignmentListForDiem = async (malop, tenlop, context) => {
        setHTML(`<h3>Xem Điểm</h3><p>Đang tải...</p>`);
        const assignments = await apiFetch(`assignments-for-class/${malop}`);
        let html = `<button class="btn btn-secondary mb-3" id="back-to-lop">Quay lại</button><h4>Lớp: ${tenlop}</h4>`;
        if (assignments && assignments.length) {
            html += `<p>Chọn phân công để xem bảng điểm:</p><div class="table-responsive"><table class="table table-hover">
                <thead><tr><th>Môn học</th><th>Giáo viên</th><th>Năm học-Kỳ</th><th></th></tr></thead><tbody>`;
            assignments.forEach(a => {
                const gv = a.ten_gv ? `${a.ho_gv} ${a.ten_gv}` : 'N/A';
                html += `<tr><td>${a.ten_mon}</td><td>${gv}</td><td>${a.nam_hoc}-${a.hoc_ky}</td>
                           <td><button class="btn btn-sm btn-info view-grades-btn" data-dayhoc-id="${a.day_hoc_id}">Xem Điểm</button></td></tr>`;
            });
            html += `</tbody></table></div>`;
        } else {
            html += `<p>Không có phân công nào cho lớp này.</p>`;
        }
        setHTML(`<h3>Xem Điểm</h3>${html}`);
        document.getElementById('back-to-lop').addEventListener('click', () => renderLopListForDiem(context.makhoa, context.tenkhoa));
        contentArea.querySelectorAll('.view-grades-btn').forEach(btn => {
            btn.addEventListener('click', (e) => renderGradeDetails(e.target.dataset.dayhocId, { ...context, malop, tenlop }));
        });
    };

    const renderGradeDetails = async (dayHocId, context) => {
        setHTML(`<h3>Xem Điểm</h3><p>Đang tải bảng điểm...</p>`);
        const data = await apiFetch(`grades-by-assignment/${dayHocId}`);
        if (!data) return;
        const { assignment_info, students } = data;
        let html = `<button class="btn btn-secondary mb-3" id="back-to-assignments">Quay lại</button><h4>Bảng điểm: ${assignment_info.ten_mon} - Lớp ${assignment_info.ten_lop}</h4>`;
        if (students && students.length > 0) {
            const diemCauTruc = Array.isArray(assignment_info.diem_cau_truc) ? assignment_info.diem_cau_truc : [];
            html += `<div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr><th>Mã HS</th><th>Họ và Tên</th>
                ${diemCauTruc.map(c => `<th>${c.name}</th>`).join('')}<th>Tổng kết</th></tr></thead><tbody>`;
            students.forEach(s => {
                const diemMap = new Map(s.diem && s.diem.diem_chi_tiet ? s.diem.diem_chi_tiet.map(i => [String(i.id), i.diem]) : []);
                html += `<tr><td>${s.hoc_sinh.mahs}</td><td>${s.hoc_sinh.ho} ${s.hoc_sinh.ten}</td>`;
                let totalScore = 0, totalWeight = 0;
                diemCauTruc.forEach(c => {
                    const score = diemMap.get(String(c.id));
                    html += `<td>${score !== undefined ? score : '-'}</td>`;
                    if (score !== undefined && c.weight > 0) {
                        totalScore += score * c.weight;
                        totalWeight += c.weight;
                    }
                });
                const finalScore = totalWeight > 0 ? (totalScore / totalWeight) : 0;
                html += `<td><b>${finalScore.toFixed(2)}</b></td></tr>`;
            });
            html += `</tbody></table></div>`;
        } else {
            html += `<p>Chưa có sinh viên hoặc điểm trong lớp này.</p>`;
        }
        setHTML(`<h3>Xem Điểm</h3>${html}`);
        document.getElementById('back-to-assignments').addEventListener('click', () => renderAssignmentListForDiem(context.malop, context.tenlop, context));
    };

    const entityConfigs = {
        monhoc: {
            entityName: 'monhoc', entityDisplayName: 'Môn học',
            columns: [{ key: 'mamon', label: 'Mã' }, { key: 'ten_mon', label: 'Tên Môn' }, { key: 'so_tin_chi', label: 'Tín Chỉ' }],
            formFields: [{ name: 'mamon', label: 'Mã Môn', type: 'text', required: true, editable: false }, { name: 'ten_mon', label: 'Tên Môn', type: 'text', required: true }, { name: 'so_tin_chi', label: 'Số Tín Chỉ', type: 'number', required: true }]
        },
        khoa: {
            entityName: 'khoa', entityDisplayName: 'Khoa',
            columns: [{ key: 'makhoa', label: 'Mã Khoa' }, { key: 'ten_khoa', label: 'Tên Khoa' }],
            formFields: [{ name: 'makhoa', label: 'Mã Khoa', type: 'text', required: true, editable: false }, { name: 'ten_khoa', label: 'Tên Khoa', type: 'text', required: true }]
        },
        lop: {
            entityName: 'lop', entityDisplayName: 'Lớp',
            columns: [{ key: 'malop', label: 'Mã Lớp' }, { key: 'ten_lop', label: 'Tên Lớp' }],
            formFields: [{ name: 'malop', label: 'Mã Lớp', type: 'text', required: true, editable: false }, { name: 'ten_lop', label: 'Tên Lớp', type: 'text', required: true }, { name: 'makhoa', label: 'Khoa', type: 'select', required: true, optionsApi: 'all-khoa', optionValue: 'makhoa', optionText: 'ten_khoa' }]
        },
        giaovien: {
            entityName: 'giaovien', entityDisplayName: 'Giáo viên',
            columns: [{key:'magv',label:'Mã GV'}, {key:'ho',label:'Họ'}, {key:'ten',label:'Tên'}, {key:'email',label:'Email'}],
            formFields: [
                { name: 'magv', label: 'Mã GV', type: 'text', required: true, editable: false }, { name: 'ho', label: 'Họ', type: 'text', required: true }, { name: 'ten', label: 'Tên', type: 'text', required: true },
                { name: 'ngay_sinh', label: 'Ngày Sinh', type: 'date' }, { name: 'gioi_tinh', label: 'Giới Tính', type: 'select', options: [{value:'nam', text:'Nam'},{value:'nu', text:'Nữ'}] },
                { name: 'diachi', label: 'Địa Chỉ', type: 'text' }, { name: 'email', label: 'Email', type: 'email' }, { name: 'sdt', label: 'SĐT', type: 'tel' },
                { name: 'makhoa', label: 'Khoa', type: 'select', required: true, optionsApi: 'all-khoa', optionValue: 'makhoa', optionText: 'ten_khoa' },
                { name: 'trang_thai', label: 'Trạng Thái', type: 'select', required: true, options: [{value:'dang_day', text:'Đang dạy'},{value:'nghi_viec', text:'Nghỉ việc'}] }
            ]
        },
        hocsinh: {
            entityName: 'hocsinh', entityDisplayName: 'Học sinh',
            columns: [{key:'mahs',label:'Mã HS'}, {key:'ho',label:'Họ'}, {key:'ten',label:'Tên'}, {key:'trang_thai',label:'Trạng Thái'}],
            formFields: [
                { name: 'mahs', label: 'Mã HS', type: 'text', required: true, editable: false }, { name: 'ho', label: 'Họ', type: 'text', required: true }, { name: 'ten', label: 'Tên', type: 'text', required: true },
                { name: 'ngay_sinh', label: 'Ngày Sinh', type: 'date' }, { name: 'gioi_tinh', label: 'Giới Tính', type: 'select', options: [{value:'nam', text:'Nam'},{value:'nu', text:'Nữ'}] },
                { name: 'diachi', label: 'Địa Chỉ', type: 'text' }, { name: 'email', label: 'Email', type: 'email' },
                { name: 'trang_thai', label: 'Trạng Thái', type: 'select', required: true, options: [{value:'dang_hoc', text:'Đang học'},{value:'bao_luu', text:'Bảo lưu'},{value:'thoi_hoc', text:'Thôi học'},{value:'tot_nghiep', text:'Tốt nghiệp'}] }
            ]
        },
        lophoc: {
            entityName: 'lophoc', entityDisplayName: 'Phân lớp',
            columns: [{key:'ten_hs', label:'Học Sinh'}, {key:'ten_lop', label:'Lớp'}, {key:'trang_thai', label:'Trạng Thái'}],
            formFields: [
                { name: 'mahs', label: 'Học Sinh', type: 'select', required: true, optionsApi: 'all-students', optionValue: 'mahs', optionFormatter: (item) => `${item.ho} ${item.ten} (${item.mahs})` },
                { name: 'malop', label: 'Lớp', type: 'select', required: true, optionsApi: 'all-classes', optionValue: 'malop', optionText: 'ten_lop' },
                { name: 'trang_thai', label: 'Trạng Thái', type: 'select', required: true, options: [{ value: 'chua_bat_dau', text: 'Chưa bắt đầu' }, { value: 'dang_hoc', text: 'Đang học' }, { value: 'da_ket_thuc', text: 'Đã kết thúc' }] },
                { name: 'ngay_bat_dau', label: 'Ngày Bắt Đầu', type: 'date' }, { name: 'ngay_ket_thuc', label: 'Ngày Kết Thúc', type: 'date' }
            ]
        },
        dayhoc: {
            entityName: 'dayhoc', entityDisplayName: 'Dạy học',
            columns: [{key:'ten_mon', label:'Môn'}, {key:'ten_lop', label:'Lớp'}, {key:'nam_hoc', label:'Năm học'}, {key:'hoc_ky', label:'Học kỳ'}],
            formFields: [{ name: 'mamon', label: 'Môn học', type: 'select', required: true, optionsApi: 'all-subjects', optionValue: 'mamon', optionText: 'ten_mon' }, { name: 'malop', label: 'Lớp', type: 'select', required: true, optionsApi: 'all-classes', optionValue: 'malop', optionText: 'ten_lop' }, { name: 'nam_hoc', label: 'Năm học', type: 'number', required: true, default: new Date().getFullYear() }, { name: 'hoc_ky', label: 'Học kỳ', type: 'select', required: true, options: [{ value: '1', text: '1' }, { value: '2', text: '2' }] }, { name: 'ngay_bat_dau', label: 'Ngày Bắt Đầu', type: 'date' }, { name: 'ngay_ket_thuc', label: 'Ngày Kết Thúc', type: 'date' }]
        },
        phancong: {
            entityName: 'phancong', entityDisplayName: 'Phân công',
            columns: [{key:'ten_gv', label:'Giáo viên'}, {key:'ten_mon', label:'Môn'}, {key:'ten_lop', label:'Lớp'}],
            formFields: [{ name: 'magv', label: 'Giáo viên', type: 'select', required: true, optionsApi: 'all-teachers', optionValue: 'magv', optionFormatter: (item) => `${item.ho} ${item.ten} (${item.magv})` }, { name: 'day_hoc_id', label: 'Lịch dạy', type: 'select', required: true, optionsApi: 'all-dayhoc', optionFormatter: (item) => `${item.ten_mon} - ${item.ten_lop}` }]
        },
        diem: { render: initDiemView }
    };

    const switchPanel = async (entityName) => {
        navLinks.forEach(link => link.classList.remove('active'));
        const activeLink = document.querySelector(`.nav-link[data-target="${entityName}"]`);
        if(activeLink) activeLink.classList.add('active');

        setHTML(`<p>Đang tải...</p>`);
        const config = entityConfigs[entityName];
        if (config) {
            if(config.render) {
                config.render();
            } else {
                const data = await apiFetch(config.entityName);
                renderList(config, data);
            }
        } else {
            setHTML('<h3>Chức năng đang được xây dựng</h3>');
        }
    };

    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            switchPanel(e.target.dataset.target);
        });
    });

    switchPanel('monhoc'); // Initial view
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>
