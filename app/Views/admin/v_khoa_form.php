<div class="container">
    <h2 id="form-title">Thêm Khoa</h2>
    <div id="error-message"></div>
    <form id="khoa-form">
        <label for="makhoa">Mã Khoa:</label>
        <input type="text" id="makhoa" name="makhoa" required>

        <label for="ten_khoa">Tên Khoa:</label>
        <input type="text" id="ten_khoa" name="ten_khoa" required>

        <label for="matruong">Trường:</label>
        <select id="matruong" name="matruong" required>
            <option value="">Chọn trường</option>
        </select>

        <label for="magv">Trưởng Khoa:</label>
        <select id="magv" name="magv">
            <option value="">Chọn trưởng khoa</option>
        </select>

        <div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="#" class="btn btn-info" data-page="khoa">Quay lại</a>
        </div>
    </form>
</div>

<script>
window.initKhoaFormPage = function (khoaId = null) {
    const form = document.getElementById('khoa-form');
    const formTitle = document.getElementById('form-title');
    const errorMessage = document.getElementById('error-message');
    const truongKhoaSelect = document.getElementById('magv');
    const truongSelect = document.getElementById('matruong');
    
    const isEditMode = khoaId !== null && khoaId !== 'new';

    // Fetch GiaoVien and Truong for dropdowns
    const fetchGiaoVien = fetch('<?= site_url('admin/api/v1/giaovien') ?>').then(response => response.json());
    const fetchTruong = fetch('<?= site_url('admin/api/v1/truong') ?>').then(response => response.json());

    Promise.all([fetchGiaoVien, fetchTruong])
        .then(([giaoviens, truongs]) => {
            if (giaoviens) {
                giaoviens.forEach(gv => {
                    const option = new Option(`${gv.ho} ${gv.ten} (${gv.magv})`, gv.magv);
                    truongKhoaSelect.add(option);
                });
            }
            if (truongs) {
                truongs.forEach(t => {
                    const option = new Option(`${t.ten} (${t.ma})`, t.ma);
                    truongSelect.add(option);
                });
            }
        })
        .finally(() => {
            // If in edit mode, fetch khoa data
            if (isEditMode) {
                formTitle.textContent = 'Cập nhật Khoa';
                document.getElementById('makhoa').readOnly = true;

                fetch(`<?= site_url('admin/api/v1/khoa/') ?>${khoaId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Could not fetch khoa data');
                        return response.json();
                    })
                    .then(data => {
                        document.getElementById('makhoa').value = data.makhoa || '';
                        document.getElementById('ten_khoa').value = data.ten_khoa || '';
                        truongSelect.value = data.matruong || '';
                        truongKhoaSelect.value = data.magv || '';
                    })
                    .catch(err => errorMessage.textContent = err.message);
            }
        });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        errorMessage.textContent = '';

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        data['makhoa'] = document.getElementById('makhoa').value;

        const url = isEditMode 
            ? `<?= site_url('admin/api/v1/khoa/') ?>${khoaId}` 
            : '<?= site_url('admin/api/v1/khoa') ?>';
        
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
            window.loadContent('khoa'); // Redirect to khoa list view after successful submission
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