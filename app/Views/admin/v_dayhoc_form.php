<div class="container">
    <h2 id="form-title">Thêm Lịch Dạy</h2>
    <div id="error-message"></div>
    <form id="dayhoc-form">
        <label for="magv">Giáo Viên:</label>
        <select id="magv" name="magv" required>
            <option value="">Chọn Giáo Viên</option>
        </select>

        <label for="mamon">Môn Học:</label>
        <select id="mamon" name="mamon" required>
            <option value="">Chọn Môn Học</option>
        </select>

        <label for="malop">Lớp:</label>
        <select id="malop" name="malop" required>
            <option value="">Chọn Lớp</option>
        </select>

        <label for="nam_hoc">Năm Học:</label>
        <input type="number" id="nam_hoc" name="nam_hoc" required value="<?= date('Y') ?>">
        
        <label for="hoc_ky">Học Kỳ (1, 2, 3):</label>
        <input type="number" id="hoc_ky" name="hoc_ky" required min="1" max="3" value="1">

        <label for="ngay_bat_dau">Ngày Bắt Đầu:</label>
        <input type="date" id="ngay_bat_dau" name="ngay_bat_dau" required>

        <label for="ngay_ket_thuc">Ngày Kết Thúc:</label>
        <input type="date" id="ngay_ket_thuc" name="ngay_ket_thuc" required>

        <div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="#" class="btn btn-info" data-page="phan_cong">Quay lại</a>
        </div>
    </form>
</div>

<script>
window.initDayhocFormPage = function (itemId = null) { // Renamed function
    const form = document.getElementById('dayhoc-form');
    const formTitle = document.getElementById('form-title');
    const errorMessage = document.getElementById('error-message');
    const giaoVienSelect = document.getElementById('magv'); // New select element
    const monHocSelect = document.getElementById('mamon');
    const lopSelect = document.getElementById('malop');
    const namHocInput = document.getElementById('nam_hoc');
    const hocKySelect = document.getElementById('hoc_ky');
    const ngayBatDauInput = document.getElementById('ngay_bat_dau');
    const ngayKetThucInput = document.getElementById('ngay_ket_thuc');
    
    const isEditMode = itemId !== null && itemId !== 'new';

    // Fetch dropdown data
    const fetchGiaoVien = fetch('<?= site_url('admin/api/v1/giaovien') ?>').then(response => response.json());
    const fetchMonHoc = fetch('<?= site_url('admin/api/v1/monhoc') ?>').then(response => response.json());
    const fetchLop = fetch('<?= site_url('admin/api/v1/lop') ?>').then(response => response.json());

    Promise.all([fetchGiaoVien, fetchMonHoc, fetchLop])
        .then(([giaoviens, monhocs, lops]) => {
            if (giaoviens) {
                giaoviens.forEach(gv => {
                    const option = new Option(`${gv.ho} ${gv.ten} (${gv.magv})`, gv.magv);
                    giaoVienSelect.add(option);
                });
            }
            if (monhocs) {
                monhocs.forEach(mh => {
                    const option = new Option(`${mh.ten_mon} (${mh.mamon})`, mh.mamon); // Use mamon as value
                    monHocSelect.add(option);
                });
            }
            if (lops) {
                lops.forEach(lop => {
                    const option = new Option(`${lop.ten_lop} (${lop.malop})`, lop.malop); // Use malop as value
                    lopSelect.add(option);
                });
            }
        })
        .finally(() => {
            if (isEditMode) {
                formTitle.textContent = 'Cập nhật Lịch Dạy'; // Updated title
                
                fetch(`<?= site_url('admin/api/v1/dayhoc/') ?>${itemId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Could not fetch day hoc data');
                        return response.json();
                    })
                    .then(data => {
                        giaoVienSelect.value = data.magv || ''; // Populate teacher
                        monHocSelect.value = data.mamon || ''; // Use mamon
                        lopSelect.value = data.malop || ''; // Use malop
                        namHocInput.value = data.nam_hoc || '';
                        hocKySelect.value = data.hoc_ky || '';
                        ngayBatDauInput.value = data.ngay_bat_dau || '';
                        ngayKetThucInput.value = data.ngay_ket_thuc || '';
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
            ? `<?= site_url('admin/api/v1/dayhoc/') ?>${itemId}` 
            : '<?= site_url('admin/api/v1/dayhoc') ?>';
        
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
            window.loadContent('dayhoc'); // Redirect to dayhoc list view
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