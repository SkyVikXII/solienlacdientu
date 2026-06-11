<div class="container">
    <h2 id="form-title">Thêm Phân Công Giảng Dạy</h2>
    <div id="error-message"></div>
    <form id="phan-cong-form">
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
        <input type="text" id="nam_hoc" name="nam_hoc" required>

        <label for="hoc_ky">Học Kỳ:</label>
        <select id="hoc_ky" name="hoc_ky" required>
            <option value="">Chọn Học Kỳ</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">Hè</option>
        </select>

        <div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="#" class="btn btn-info" data-page="phan_cong">Quay lại</a>
        </div>
    </form>
</div>

<script>
window.initPhanCongFormPage = function (dayHocId = null) {
    const form = document.getElementById('phan-cong-form');
    const formTitle = document.getElementById('form-title');
    const errorMessage = document.getElementById('error-message');
    const giaoVienSelect = document.getElementById('magv');
    const monHocSelect = document.getElementById('mamon');
    const lopSelect = document.getElementById('malop');
    const namHocInput = document.getElementById('nam_hoc');
    const hocKySelect = document.getElementById('hoc_ky');
    
    const isEditMode = dayHocId !== null && dayHocId !== 'new';

    const fetches = [
        fetch('<?= site_url('admin/api/v1/giaovien') ?>').then(res => res.json()),
        fetch('<?= site_url('admin/api/v1/monhoc') ?>').then(res => res.json()),
        fetch('<?= site_url('admin/api/v1/lop') ?>').then(res => res.json())
    ];

    Promise.all(fetches)
        .then(([giaoviens, monhocs, lops]) => {
            if (giaoviens) giaoviens.forEach(gv => giaoVienSelect.add(new Option(`${gv.ho} ${gv.ten} (${gv.magv})`, gv.magv)));
            if (monhocs) monhocs.forEach(mh => monHocSelect.add(new Option(`${mh.ten_mon} (${mh.mamon})`, mh.mamon)));
            if (lops) lops.forEach(lop => lopSelect.add(new Option(`${lop.ten_lop} (${lop.malop})`, lop.malop)));
        })
        .finally(() => {
            if (isEditMode) {
                formTitle.textContent = 'Cập nhật Phân Công Giảng Dạy';
                fetch(`<?= site_url('admin/api/v1/dayhoc/') ?>${dayHocId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Could not fetch phan cong data');
                        return response.json();
                    })
                    .then(data => {
                        giaoVienSelect.value = data.magv || '';
                        monHocSelect.value = data.mamon || '';
                        lopSelect.value = data.malop || '';
                        namHocInput.value = data.nam_hoc || '';
                        hocKySelect.value = data.hoc_ky || '';
                    })
                    .catch(err => errorMessage.textContent = err.message);
            }
        });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        errorMessage.textContent = '';

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        const url = isEditMode ? `<?= site_url('admin/api/v1/dayhoc/') ?>${dayHocId}` : '<?= site_url('admin/api/v1/dayhoc') ?>';
        const method = isEditMode ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (!response.ok) return response.json().then(err => { throw err; });
            return response.json();
        })
        .then(result => {
            window.loadContent('phancong');
        })
        .catch(err => {
            errorMessage.textContent = (err && err.messages) ? Object.values(err.messages).join(', ') : (err.message || 'Đã có lỗi xảy ra.');
        });
    });
};
</script>