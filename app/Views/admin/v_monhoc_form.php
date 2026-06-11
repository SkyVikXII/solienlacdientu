<div class="container">
    <h2 id="form-title">Thêm Môn Học</h2>
    <div id="error-message"></div>
    <form id="monhoc-form">
        <label for="mamon">Mã Môn:</label>
        <input type="text" id="mamon" name="mamon" required>

        <label for="ten_mon">Tên Môn:</label>
        <input type="text" id="ten_mon" name="ten_mon" required>


        
        <label for="so_tin_chi">Số Tín Chỉ:</label>
        <input type="number" id="so_tin_chi" name="so_tin_chi" value="0" required>

        <hr>
        <h4>Cấu Trúc Điểm Môn Học</h4>
        <div id="diem-cau-truc-fields">
            <!-- Dynamic fields will be added here -->
        </div>
        <button type="button" class="btn btn-secondary mb-3" id="add-diem-cau-truc-field">Thêm Trường Điểm</button>

        <div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="#" class="btn btn-info" data-page="monhoc">Quay lại</a>
        </div>
    </form>
</div>

<script>
window.initMonhocFormPage = function (monhocId = null) {
    const form = document.getElementById('monhoc-form');
    const formTitle = document.getElementById('form-title');
    const errorMessage = document.getElementById('error-message');
    const diemCauTrucFields = document.getElementById('diem-cau-truc-fields');
    const addDiemCauTrucFieldBtn = document.getElementById('add-diem-cau-truc-field');
    
    const isEditMode = monhocId !== null && monhocId !== 'new';
    
    // Helper to generate a short unique ID
    function generateUniqueId() {
        return Math.random().toString(36).substring(2, 9);
    }

    function addDiemCauTrucInput(id = '', name = '', loai = '', heso = '') {
        const uniqueId = id || generateUniqueId(); // Use existing ID or generate new one
        const wrapper = document.createElement('div');
        wrapper.classList.add('diem-cau-truc-item', 'mb-2');
        wrapper.innerHTML = `
            <input type="hidden" class="diem-cau-truc-id" value="${uniqueId}">
            <input type="text" class="diem-cau-truc-name" placeholder="Tên Điểm (vd: Miệng 1)" value="${name}" required>
            <input type="text" class="diem-cau-truc-loai" placeholder="Loại (vd: thuongxuyen, dinhky, thi)" value="${loai}" required>
            <input type="number" step="0.01" class="diem-cau-truc-heso" placeholder="Hệ số (vd: 1, 2)" value="${heso}" required>
            <button type="button" class="btn btn-danger btn-sm remove-diem-cau-truc-field">Xóa</button>
        `;
        diemCauTrucFields.appendChild(wrapper);

        wrapper.querySelector('.remove-diem-cau-truc-field').addEventListener('click', function() {
            wrapper.remove();
        });
    }

    addDiemCauTrucFieldBtn.addEventListener('click', () => addDiemCauTrucInput());

            if (isEditMode) {
                formTitle.textContent = 'Cập nhật Môn Học';
                document.getElementById('mamon').readOnly = true;

                fetch(`<?= site_url('admin/api/v1/monhoc/') ?>${monhocId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Could not fetch monhoc data');
                        return response.json();
                    })
                    .then(data => {
                        document.getElementById('mamon').value = data.mamon || '';
                        document.getElementById('ten_mon').value = data.ten_mon || '';
                        document.getElementById('so_tin_chi').value = data.so_tin_chi || 0;
                        
                        if (data.diem_cau_truc) {
                            try {
                                const diemCauTruc = data.diem_cau_truc;
                                diemCauTruc.forEach(item => addDiemCauTrucInput(item.id, item.name, item.loai, item.heso));
                            } catch (e) {
                                console.error("Error parsing diem_cau_truc from fetched data:", e);
                                errorMessage.textContent = 'Lỗi khi tải cấu trúc điểm.';
                            }
                        }
                    })
                    .catch(err => errorMessage.textContent = err.message);
            }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        errorMessage.textContent = '';

        const diemCauTrucData = [];
        diemCauTrucFields.querySelectorAll('.diem-cau-truc-item').forEach(item => {
            const id = item.querySelector('.diem-cau-truc-id').value;
            const name = item.querySelector('.diem-cau-truc-name').value;
            const loai = item.querySelector('.diem-cau-truc-loai').value;
            const heso = item.querySelector('.diem-cau-truc-heso').value;
            if (name && loai && heso) {
                diemCauTrucData.push({ 
                    id: id, 
                    name: name, 
                    loai: loai,
                    heso: parseFloat(heso) 
                });
            }
        });
        
        const data = {
            mamon: document.getElementById('mamon').value,
            ten_mon: document.getElementById('ten_mon').value,
            so_tin_chi: document.getElementById('so_tin_chi').value,
            diem_cau_truc: diemCauTrucData,
        };

        const url = isEditMode 
            ? `<?= site_url('admin/api/v1/monhoc/') ?>${monhocId}` 
            : '<?= site_url('admin/api/v1/monhoc') ?>';
        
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
            window.loadContent('monhoc'); // Redirect to monhoc list view after successful submission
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