<div class="container">
    <h2 id="form-title">Thêm Lớp</h2>
    <div id="error-message"></div>
    <form id="lop-form">
        <label for="malop">Mã Lớp:</label>
        <input type="text" id="malop" name="malop" required>

        <label for="ten_lop">Tên Lớp:</label>
        <input type="text" id="ten_lop" name="ten_lop" required>

        <label for="magv">GVCN:</label>
        <select id="magv" name="magv">
            <option value="">Chọn GVCN</option>
        </select>

        <label for="makhoa">Khoa:</label>
        <select id="makhoa" name="makhoa">
            <option value="">Chọn khoa</option>
        </select>
        
        <label for="ngay_bat_dau">Ngày Bắt Đầu:</label>
        <input type="date" id="ngay_bat_dau" name="ngay_bat_dau" required>

        <label for="ngay_ket_thuc">Ngày Kết Thúc:</label>
        <input type="date" id="ngay_ket_thuc" name="ngay_ket_thuc" required>

        <label for="trang_thai">Trạng Thái:</label>
        <select id="trang_thai" name="trang_thai" required>
            <option value="chua_bat_dau">Chưa bắt đầu</option>
            <option value="dang_hoc">Đang học</option>
            <option value="da_ket_thuc">Đã kết thúc</option>
        </select>

        <label for="ma_truong">Mã Trường:</label>
        <input type="text" id="ma_truong" name="ma_truong" readonly>

        <div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="#" class="btn btn-info" data-page="lop">Quay lại</a>
        </div>
    </form>
</div>

<script>
window.initLopFormPage = function (lopId = null) {
    const form = document.getElementById('lop-form');
    const formTitle = document.getElementById('form-title');
    const errorMessage = document.getElementById('error-message');
    const gvcnSelect = document.getElementById('magv');
    const khoaSelect = document.getElementById('makhoa');
    
    const isEditMode = lopId !== null && lopId !== 'new';

    // Fetch dropdown data
    const fetchGiaoVien = fetch('<?= site_url('admin/api/v1/giaovien') ?>').then(response => response.json());
    const fetchKhoa = fetch('<?= site_url('admin/api/v1/khoa') ?>').then(response => response.json());

    Promise.all([fetchGiaoVien, fetchKhoa])
        .then(([giaoviens, khoas]) => {
            if (giaoviens) {
                giaoviens.forEach(gv => {
                    const option = new Option(`${gv.ho} ${gv.ten} (${gv.magv})`, gv.magv); // Use magv as value
                    gvcnSelect.add(option);
                });
            }
            if (khoas) {
                khoas.forEach(khoa => {
                    const option = new Option(`${khoa.ten_khoa} (${khoa.makhoa})`, khoa.makhoa); // Use makhoa as value
                    khoaSelect.add(option);
                });
            }
        })
        .finally(() => {
            // If in edit mode, fetch lop data
            if (isEditMode) {
                formTitle.textContent = 'Cập nhật Lớp';
                document.getElementById('malop').readOnly = true;

                fetch(`<?= site_url('admin/api/v1/lop/') ?>${lopId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Could not fetch lop data');
                        return response.json();
                    })
                    .then(data => {
                        document.getElementById('malop').value = data.malop || '';
                        document.getElementById('ten_lop').value = data.ten_lop || '';
                        gvcnSelect.value = data.magv || ''; // Use magv
                        khoaSelect.value = data.makhoa || ''; // Use makhoa
                        document.getElementById('ngay_bat_dau').value = data.ngay_bat_dau || '';
                        document.getElementById('ngay_ket_thuc').value = data.ngay_ket_thuc || '';
                        document.getElementById('trang_thai').value = data.trang_thai || 'chua_bat_dau';
                        document.getElementById('ma_truong').value = data.ma_truong || '';
                    })
                    .catch(err => errorMessage.textContent = err.message);
            }
        });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        errorMessage.textContent = '';

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        const url = isEditMode 
            ? `<?= site_url('admin/api/v1/lop/') ?>${lopId}` 
            : '<?= site_url('admin/api/v1/lop') ?>';
        
        const method = isEditMode ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (!response.ok) {
                 return response.json().then(err => { throw err; });
            }
            return response.json();
        })
        .then(result => {
            window.loadContent('lop'); // Redirect to lop list view after successful submission
        })
        .catch(err => {
            const messages = (err && err.messages) 
                ? Object.values(err.messages).join(', ') 
                : (err.message || 'Đã có lỗi xảy ra.');
            errorMessage.textContent = messages;
        });
    });
};
</script>