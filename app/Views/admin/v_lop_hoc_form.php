<div class="container">
    <h2 id="form-title">Ghi danh Học sinh vào Lớp</h2>
    <div id="error-message"></div>
    <form id="lophoc-form">

        <label for="mahs">Học Sinh:</label>
        <select id="mahs" name="mahs" required>
            <option value="">Chọn Học Sinh</option>
        </select>

        <label for="malop">Lớp:</label>
        <select id="malop" name="malop" required>
            <option value="">Chọn Lớp</option>
        </select>
        
        <label for="ngay_bat_dau">Ngày Bắt Đầu:</label>
        <input type="date" id="ngay_bat_dau" name="ngay_bat_dau">

        <label for="ngay_ket_thuc">Ngày Kết Thúc:</label>
        <input type="date" id="ngay_ket_thuc" name="ngay_ket_thuc">

        <label for="trang_thai">Trạng Thái:</label>
        <select id="trang_thai" name="trang_thai" required>
            <option value="chua_bat_dau">Chưa bắt đầu</option>
            <option value="dang_hoc">Đang học</option>
            <option value="da_ket_thuc">Đã kết thúc</option>
        </select>

        <div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="#" class="btn btn-info" data-page="lophoc">Quay lại</a>
        </div>
    </form>
</div>

<script>
window.initLophocFormPage = function (itemId = null) {
    const form = document.getElementById('lophoc-form');
    const formTitle = document.getElementById('form-title');
    const errorMessage = document.getElementById('error-message');
    const hocSinhSelect = document.getElementById('mahs');
    const lopSelect = document.getElementById('malop');
    
    const isEditMode = itemId !== null && itemId !== 'new';

    // Fetch dropdown data
    const fetchHocSinh = fetch('<?= site_url('admin/api/v1/hocsinh') ?>').then(response => response.json());
    const fetchLop = fetch('<?= site_url('admin/api/v1/lop') ?>').then(response => response.json());

    Promise.all([fetchHocSinh, fetchLop])
        .then(([hocsinhs, lops]) => {
            if (hocsinhs) {
                hocsinhs.forEach(hs => {
                    const option = new Option(`${hs.ho} ${hs.ten} (${hs.mahs})`, hs.mahs); // Use mahs as value
                    hocSinhSelect.add(option);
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
                formTitle.textContent = 'Cập nhật Ghi danh';
                fetch(`<?= site_url('admin/api/v1/lophoc/') ?>${itemId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Could not fetch enrollment data');
                        return response.json();
                    })
                    .then(data => {
                        hocSinhSelect.value = data.mahs || ''; // Use mahs
                        lopSelect.value = data.malop || ''; // Use malop
                        document.getElementById('ngay_bat_dau').value = data.ngay_bat_dau || '';
                        document.getElementById('ngay_ket_thuc').value = data.ngay_ket_thuc || '';
                        document.getElementById('trang_thai').value = data.trang_thai || 'chua_bat_dau';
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
            ? `<?= site_url('admin/api/v1/lophoc/') ?>${itemId}` 
            : '<?= site_url('admin/api/v1/lophoc') ?>';
        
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
            window.loadContent('lophoc');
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
