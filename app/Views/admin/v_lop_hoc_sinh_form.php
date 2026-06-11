<div class="container">
    <h2 id="form-title">Thêm vào Lớp</h2>
    <div id="error-message"></div>
    <form id="lop-hoc-sinh-form">
        <label for="lop_id">Lớp:</label>
        <select id="lop_id" name="lop_id" required>
            <option value="">Chọn Lớp</option>
        </select>

        <label for="hoc_sinh_id">Học Sinh:</label>
        <select id="hoc_sinh_id" name="hoc_sinh_id" required>
            <option value="">Chọn Học Sinh</option>
        </select>

        <label for="ngay_vao">Ngày Vào:</label>
        <input type="date" id="ngay_vao" name="ngay_vao" required>

        <label for="ngay_ra">Ngày Ra:</label>
        <input type="date" id="ngay_ra" name="ngay_ra">

        <label for="ly_do_ra">Lý Do Ra:</label>
        <input type="text" id="ly_do_ra" name="ly_do_ra">

        <div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="#" class="btn btn-info" data-page="lophocsinh">Quay lại</a>
        </div>
    </form>
</div>

<script>
window.initLophocsinhFormPage = function (itemId = null) {
    const form = document.getElementById('lop-hoc-sinh-form');
    const formTitle = document.getElementById('form-title');
    const errorMessage = document.getElementById('error-message');
    const lopSelect = document.getElementById('lop_id');
    const hocSinhSelect = document.getElementById('hoc_sinh_id');
    
    const isEditMode = itemId !== null;

    // Fetch dropdown data
    const fetchLop = fetch('<?= site_url('admin/api/v1/lop') ?>').then(response => response.json());
    const fetchHocSinh = fetch('<?= site_url('admin/api/v1/hocsinh') ?>').then(response => response.json());

    Promise.all([fetchLop, fetchHocSinh])
        .then(([lops, hocsinhs]) => {
            if (lops) {
                lops.forEach(lop => {
                    const option = new Option(`${lop.ten_lop} (${lop.ma_lop})`, lop.id);
                    lopSelect.add(option);
                });
            }
            if (hocsinhs) {
                hocsinhs.forEach(hs => {
                    const option = new Option(`${hs.ho} ${hs.ten} (${hs.ma_hoc_sinh})`, hs.id);
                    hocSinhSelect.add(option);
                });
            }
        })
        .finally(() => {
            if (isEditMode) {
                formTitle.textContent = 'Cập nhật Lớp - Học Sinh';
                fetch(`<?= site_url('admin/api/v1/lophocsinh/') ?>${itemId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Could not fetch data');
                        return response.json();
                    })
                    .then(data => {
                        lopSelect.value = data.lop_id || '';
                        hocSinhSelect.value = data.hoc_sinh_id || '';
                        document.getElementById('ngay_vao').value = data.ngay_vao || '';
                        document.getElementById('ngay_ra').value = data.ngay_ra || '';
                        document.getElementById('ly_do_ra').value = data.ly_do_ra || '';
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
            ? `<?= site_url('admin/api/v1/lophocsinh/') ?>${itemId}` 
            : '<?= site_url('admin/api/v1/lophocsinh') ?>';
        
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
            window.loadContent('lophocsinh');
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