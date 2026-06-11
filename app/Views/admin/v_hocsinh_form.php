<div class="container">
    <h2 id="form-title">Thêm Học Sinh</h2>
    <div id="error-message"></div>
    <form id="hocsinh-form">
        <label for="mahs">Mã HS:</label>
        <input type="text" id="mahs" name="mahs" required>

        <label for="ho">Họ:</label>
        <input type="text" id="ho" name="ho" required>

        <label for="ten">Tên:</label>
        <input type="text" id="ten" name="ten" required>

        <label for="ngay_sinh">Ngày Sinh:</label>
        <input type="date" id="ngay_sinh" name="ngay_sinh" required>

        <label for="gioi_tinh">Giới Tính:</label>
        <select id="gioi_tinh" name="gioi_tinh" required>
            <option value="nam">Nam</option>
            <option value="nu">Nữ</option>
            <option value="khac">Khác</option>
        </select>

        <label for="diachi">Địa Chỉ:</label>
        <input type="text" id="diachi" name="diachi">
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email">

        <label for="trang_thai">Trạng Thái:</label>
        <select id="trang_thai" name="trang_thai" required>
            <option value="dang_hoc">Đang học</option>
            <option value="bao_luu">Bảo lưu</option>
            <option value="thoi_hoc">Thôi học</option>
            <option value="tot_nghiep">Tốt nghiệp</option>
        </select>

        <label for="ma_truong">Mã Trường:</label>
        <input type="text" id="ma_truong" name="ma_truong" readonly>

        <div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="#" class="btn btn-info" data-page="hocsinh">Quay lại</a>
        </div>
    </form>
</div>

<script>
window.initSinhvienFormPage = function (studentId = null) {
    const form = document.getElementById('hocsinh-form');
    const formTitle = document.getElementById('form-title');
    const errorMessage = document.getElementById('error-message');
    
    const isEditMode = studentId !== null && studentId !== 'new';

    if (isEditMode) {
        formTitle.textContent = 'Cập nhật Học Sinh';
        document.getElementById('mahs').readOnly = true;

        fetch(`<?= site_url('admin/api/v1/hocsinh/') ?>${studentId}`)
            .then(response => {
                if (!response.ok) throw new Error('Could not fetch student data');
                return response.json();
            })
            .then(data => {
                document.getElementById('mahs').value = data.mahs || '';
                document.getElementById('ho').value = data.ho || '';
                document.getElementById('ten').value = data.ten || '';
                document.getElementById('ngay_sinh').value = data.ngay_sinh || '';
                document.getElementById('gioi_tinh').value = data.gioi_tinh || 'nam';
                document.getElementById('diachi').value = data.diachi || '';
                document.getElementById('email').value = data.email || '';
                document.getElementById('trang_thai').value = data.trang_thai || 'dang_hoc';
                document.getElementById('ma_truong').value = data.ma_truong || '';
            })
            .catch(err => errorMessage.textContent = err.message);
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        errorMessage.textContent = '';

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        const url = isEditMode 
            ? `<?= site_url('admin/api/v1/hocsinh/') ?>${studentId}` 
            : '<?= site_url('admin/api/v1/hocsinh') ?>';
        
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
            window.loadContent('hocsinh'); // Redirect to hocsinh list view after successful submission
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