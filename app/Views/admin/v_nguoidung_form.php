<div class="container">
    <h2 id="form-title">Thêm Người Dùng</h2>
    <div id="error-message"></div>
    <form id="nguoi-dung-form">
        <label for="ten_dang_nhap">Tên Đăng Nhập:</label>
        <input type="text" id="ten_dang_nhap" name="ten_dang_nhap" required>

        <label for="mat_khau_hash">Mật Khẩu:</label>
        <input type="password" id="mat_khau_hash" name="mat_khau_hash">

        <label for="vai_tro">Vai Trò:</label>
        <select id="vai_tro" name="vai_tro" required>
            <option value="user">User</option>
            <option value="hocsinh">Học Sinh</option>
            <option value="phuhuynh">Phụ Huynh</option>
            <option value="giaovien">Giáo Viên</option>
            <option value="bgh">BGH</option>
            <option value="admin">Admin</option>
        </select>

        <label for="loai_chu_so_huu">Loại Chủ Sở Hữu:</label>
        <select id="loai_chu_so_huu" name="loai_chu_so_huu" required>
            <option value="none">None</option>
            <option value="hoc_sinh">Học Sinh</option>
            <option value="phu_huynh">Phụ Huynh</option>
            <option value="giao_vien">Giáo Viên</option>
        </select>

        <label for="chu_so_huu_id">Chủ Sở Hữu ID:</label>
        <input type="number" id="chu_so_huu_id" name="chu_so_huu_id">

        <label for="trang_thai">Trạng Thái:</label>
        <select id="trang_thai" name="trang_thai" required>
            <option value="active">Active</option>
            <option value="locked">Locked</option>
            <option value="inactive">Inactive</option>
        </select>

        <div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="#" class="btn btn-info" data-page="nguoidung">Quay lại</a>
        </div>
    </form>
</div>

<script>
window.initNguoidungFormPage = function (itemId = null) {
    const form = document.getElementById('nguoi-dung-form');
    const formTitle = document.getElementById('form-title');
    const errorMessage = document.getElementById('error-message');
    
    const isEditMode = itemId !== null && itemId !== 'new';

    if (isEditMode) {
        formTitle.textContent = 'Cập nhật Người Dùng';
        document.getElementById('ten_dang_nhap').readOnly = true;

        fetch(`<?= site_url('admin/api/v1/nguoidung/') ?>${itemId}`)
            .then(response => {
                if (!response.ok) throw new Error('Could not fetch user data');
                return response.json();
            })
            .then(data => {
                document.getElementById('ten_dang_nhap').value = data.ten_dang_nhap || '';
                // Do not pre-fill password for security reasons
                document.getElementById('vai_tro').value = data.vai_tro || 'user';
                document.getElementById('loai_chu_so_huu').value = data.loai_chu_so_huu || 'none';
                document.getElementById('chu_so_huu_id').value = data.chu_so_huu_id || '';
                document.getElementById('trang_thai').value = data.trang_thai || 'active';
            })
            .catch(err => errorMessage.textContent = err.message);
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        errorMessage.textContent = '';

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        const url = isEditMode 
            ? `<?= site_url('admin/api/v1/nguoidung/') ?>${itemId}` 
            : '<?= site_url('admin/api/v1/nguoidung') ?>';
        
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
            window.loadContent('nguoidung'); // Redirect to nguoidung list view after successful submission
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