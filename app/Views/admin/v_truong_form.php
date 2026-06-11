<div class="container">
    <h2 id="form-title">Thêm Trường</h2>
    <div id="error-message"></div>
    <form id="truong-form">
        <label for="ma">Mã Trường:</label>
        <input type="text" id="ma" name="ma" required>

        <label for="ten">Tên Trường:</label>
        <input type="text" id="ten" name="ten" required>

        <div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="#" class="btn btn-info" data-page="truong">Quay lại</a>
        </div>
    </form>
</div>

<script>
window.initTruongFormPage = function (truongId = null) {
    const form = document.getElementById('truong-form');
    const formTitle = document.getElementById('form-title');
    const errorMessage = document.getElementById('error-message');
    
    const isEditMode = truongId !== null && truongId !== 'new';

    if (isEditMode) {
        formTitle.textContent = 'Cập nhật Trường';
        document.getElementById('ma').readOnly = true;

        fetch(`<?= site_url('admin/api/v1/truong/') ?>${truongId}`)
            .then(response => {
                if (!response.ok) throw new Error('Could not fetch truong data');
                return response.json();
            })
            .then(data => {
                document.getElementById('ma').value = data.ma || '';
                document.getElementById('ten').value = data.ten || '';
            })
            .catch(err => errorMessage.textContent = err.message);
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        errorMessage.textContent = '';

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        const url = isEditMode 
            ? `<?= site_url('admin/api/v1/truong/') ?>${truongId}` 
            : '<?= site_url('admin/api/v1/truong') ?>';
        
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
            window.loadContent('truong');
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
