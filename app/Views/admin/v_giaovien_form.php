<div class="container">
    <h2 id="form-title">Thêm Giáo Viên</h2>
    <div id="error-message"></div>
    <form id="giaovien-form">
        <label for="magv">Mã GV:</label>
        <input type="text" id="magv" name="magv" required>

        <label for="ho">Họ:</label>
        <input type="text" id="ho" name="ho" required>

        <label for="ten">Tên:</label>
        <input type="text" id="ten" name="ten" required>

        <label for="ngay_sinh">Ngày Sinh:</label>
        <input type="date" id="ngay_sinh" name="ngay_sinh">

        <label for="gioi_tinh">Giới Tính:</label>
        <select id="gioi_tinh" name="gioi_tinh">
            <option value="">Chọn giới tính</option>
            <option value="nam">Nam</option>
            <option value="nu">Nữ</option>
            <option value="khac">Khác</option>
        </select>
        
        <label for="diachi">Địa Chỉ:</label>
        <input type="text" id="diachi" name="diachi">

        <label for="sdt">SĐT:</label>
        <input type="text" id="sdt" name="sdt">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email">

        <label for="makhoa">Khoa:</label>
        <select id="makhoa" name="makhoa">
            <option value="">Chọn khoa</option>
        </select>
        
        <label for="trang_thai">Trạng Thái:</label>
        <select id="trang_thai" name="trang_thai" required>
            <option value="dang_day">Đang dạy</option>
            <option value="nghi_viec">Nghỉ việc</option>
        </select>

        <div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="#" class="btn btn-info" data-page="giaovien">Quay lại</a>
        </div>
    </form>
</div>

<script>
window.initGiaovienFormPage = function (giaovienId = null) {
    const form = document.getElementById('giaovien-form');
    const formTitle = document.getElementById('form-title');
    const errorMessage = document.getElementById('error-message');
    const khoaSelect = document.getElementById('makhoa');
    
    const isEditMode = giaovienId !== null && giaovienId !== 'new';

    // Fetch Khoa for dropdown
    fetch('<?= site_url('admin/api/v1/khoa') ?>')
        .then(response => response.json())
        .then(khoas => {
            if (khoas) {
                khoas.forEach(k => {
                    const option = new Option(`${k.ten_khoa} (${k.makhoa})`, k.makhoa);
                    khoaSelect.add(option);
                });
            }
        })
        .finally(() => {
            if (isEditMode) {
                formTitle.textContent = 'Cập nhật Giáo Viên';
                document.getElementById('magv').readOnly = true;

                fetch(`<?= site_url('admin/api/v1/giaovien/') ?>${giaovienId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Could not fetch teacher data');
                        return response.json();
                    })
                    .then(data => {
                        document.getElementById('magv').value = data.magv || '';
                        document.getElementById('ho').value = data.ho || '';
                        document.getElementById('ten').value = data.ten || '';
                        document.getElementById('ngay_sinh').value = data.ngay_sinh || '';
                        document.getElementById('gioi_tinh').value = data.gioi_tinh || '';
                        document.getElementById('diachi').value = data.diachi || '';
                        document.getElementById('sdt').value = data.sdt || '';
                        document.getElementById('email').value = data.email || '';
                        khoaSelect.value = data.makhoa || '';
                        document.getElementById('trang_thai').value = data.trang_thai || 'dang_day';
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
            ? `<?= site_url('admin/api/v1/giaovien/') ?>${giaovienId}` 
            : '<?= site_url('admin/api/v1/giaovien') ?>';
        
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
            window.loadContent('giaovien'); // Redirect to giaovien list view after successful submission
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