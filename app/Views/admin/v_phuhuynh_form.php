<div class="container">
    <h2 id="form-title">Thêm Phụ Huynh</h2>
    <div id="error-message"></div>
    <form id="phu-huynh-form">
        <label for="maphuhuynh">Mã Phụ Huynh:</label>
        <input type="text" id="maphuhuynh" name="maphuhuynh" required>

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
        
        <label for="sdt">SĐT:</label>
        <input type="text" id="sdt" name="sdt">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email">

        <label for="mahs">Học Sinh:</label>
        <select id="mahs" name="mahs" required>
            <option value="">Chọn Học Sinh</option>
        </select>

        <label for="quan_he">Quan Hệ với HS:</label>
        <input type="text" id="quan_he" name="quan_he">

        <div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="#" class="btn btn-info" data-page="phuhuynh">Quay lại</a>
        </div>
    </form>
</div>

<script>
window.initPhuhuynhFormPage = function (itemId = null) {
    const form = document.getElementById('phu-huynh-form');
    const formTitle = document.getElementById('form-title');
    const errorMessage = document.getElementById('error-message');
    const hocSinhSelect = document.getElementById('mahs');
    
    const isEditMode = itemId !== null && itemId !== 'new';

    // Fetch HocSinh for dropdown
    fetch('<?= site_url('admin/api/v1/hocsinh') ?>')
        .then(response => response.json())
        .then(hocsinhs => {
            if (hocsinhs) {
                hocsinhs.forEach(hs => {
                    const option = new Option(`${hs.ho} ${hs.ten} (${hs.mahs})`, hs.mahs); // Use mahs as value
                    hocSinhSelect.add(option);
                });
            }
        })
        .finally(() => {
            if (isEditMode) {
                formTitle.textContent = 'Cập nhật Phụ Huynh';

                fetch(`<?= site_url('admin/api/v1/phuhuynh/') ?>${itemId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Could not fetch phu huynh data');
                        return response.json();
                    })
                    .then(data => {
                        document.getElementById('maphuhuynh').value = data.maphuhuynh || '';
                        document.getElementById('ho').value = data.ho || '';
                        document.getElementById('ten').value = data.ten || '';
                        document.getElementById('ngay_sinh').value = data.ngay_sinh || '';
                        document.getElementById('gioi_tinh').value = data.gioi_tinh || '';
                        document.getElementById('sdt').value = data.sdt || '';
                        document.getElementById('email').value = data.email || '';
                        hocSinhSelect.value = data.mahs || ''; // Use mahs
                        document.getElementById('quan_he').value = data.quan_he || '';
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
            ? `<?= site_url('admin/api/v1/phuhuynh/') ?>${itemId}` 
            : '<?= site_url('admin/api/v1/phuhuynh') ?>';
        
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
            window.loadContent('phuhuynh'); // Redirect to phuhuynh list view after successful submission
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