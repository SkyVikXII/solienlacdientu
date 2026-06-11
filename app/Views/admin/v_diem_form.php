<div class="container">
    <h2 id="form-title">Thêm Điểm</h2>
    <div id="error-message"></div>
    <form id="diem-form">
        <label for="mahs">Học Sinh:</label>
        <select id="mahs" name="mahs" required>
            <option value="">Chọn Học Sinh</option>
        </select>

        <label for="day_hoc_id">Lịch Dạy (Môn - Lớp - Năm - Kỳ):</label>
        <select id="day_hoc_id" name="day_hoc_id" required>
            <option value="">Chọn Lịch Dạy</option>
        </select>

        <hr>
        <h4>Chi Tiết Điểm</h4>
        <div id="diem-chi-tiet-dynamic-fields">
            <!-- Dynamic score fields will be rendered here based on mon_hoc selection from selected day_hoc -->
            <p>Chọn Lịch Dạy để hiển thị cấu trúc điểm.</p>
        </div>
        <div id="no-diem-cau-truc-message" style="display: none;">
            <p>Không có cấu trúc điểm được định nghĩa cho môn học này. Vui lòng nhập JSON thủ công (không khuyến nghị).</p>
            <label for="diem_chi_tiet_manual">Điểm Chi Tiết (JSON thủ công):</label>
            <textarea id="diem_chi_tiet_manual" name="diem_chi_tiet_manual" rows="5">{}</textarea>
            <small>Ví dụ: {"mieng":"8","15p":"7","1_tiet":"7.5","giua_ky":"8","cuoi_ky":"9"}</small>
        </div>


        <label for="diem_tong_hop">Điểm Tổng Hợp:</label>
        <input type="number" step="0.01" min="0" max="10" id="diem_tong_hop" name="diem_tong_hop" readonly>
        <input type="checkbox" id="override_diem_tong_hop"> <label for="override_diem_tong_hop">Ghi đè</label>

        <div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="#" class="btn btn-info" data-page="diem">Quay lại</a>
        </div>
    </form>
</div>

<script>
window.initDiemFormPage = function (diemId = null) {
    const form = document.getElementById('diem-form');
    const formTitle = document.getElementById('form-title');
    const errorMessage = document.getElementById('error-message');
    const hocSinhSelect = document.getElementById('mahs');
    const dayHocSelect = document.getElementById('day_hoc_id'); // New select element
    const diemChiTietDynamicFields = document.getElementById('diem-chi-tiet-dynamic-fields');
    const noDiemCauTrucMessage = document.getElementById('no-diem-cau-truc-message');
    const diemChiTietManual = document.getElementById('diem_chi_tiet_manual');
    const diemTongHopInput = document.getElementById('diem_tong_hop');
    const overrideDiemTongHopCheckbox = document.getElementById('override_diem_tong_hop');
    
    const isEditMode = diemId !== null && diemId !== 'new';
    let hocsinhsData = [];
    let dayhocsData = []; // Store day_hoc records
    let monhocsData = []; // Still need monhocs for diem_cau_truc
    let lopsData = []; // Still need lops for display

    let initialDiemChiTiet = []; // Will be in the format [{id, diem}, ...]

    // Helper to calculate total score based on the new formula
    function calculateDiemTongHop() {
        if (overrideDiemTongHopCheckbox.checked) return;

        const scores = {
            thuongxuyen: [],
            dinhky: [],
            thi: []
        };

        diemChiTietDynamicFields.querySelectorAll('.score-input').forEach(input => {
            const scoreLoai = input.dataset.loai;
            const scoreValue = parseFloat(input.value);
            if (!isNaN(scoreValue) && scoreValue >= 0 && scoreValue <= 10 && scores.hasOwnProperty(scoreLoai)) {
                scores[scoreLoai].push(scoreValue);
            }
        });
        
        // Assume 'thuongxuyen' -> 'tx', 'dinhky' -> 'dk'
        if (scores.thuongxuyen.length === 0 || scores.dinhky.length === 0 || scores.thi.length === 0) {
            diemTongHopInput.value = '';
            return;
        }

        const avg = arr => arr.length ? arr.reduce((a, b) => a + b, 0) / arr.length : 0;

        const avg_tx = avg(scores.thuongxuyen);
        const avg_dk = avg(scores.dinhky);
        const thi_score = scores.thi[0]; // Assuming there's only one 'thi' score

        // Formula: [(avg(tx)+avg(dk)*2)/3]*0.4 + thi*0.6
        const diem_tong_hop = ((avg_tx + avg_dk * 2) / 3) * 0.4 + thi_score * 0.6;

        diemTongHopInput.value = isNaN(diem_tong_hop) ? '' : diem_tong_hop.toFixed(2);
    }

    function renderDiemChiTietFields(diemCauTruc, existingScores = []) {
        diemChiTietDynamicFields.innerHTML = '';
        noDiemCauTrucMessage.style.display = 'none';

        if (!diemCauTruc || diemCauTruc.length === 0) {
            noDiemCauTrucMessage.style.display = 'block';
            diemTongHopInput.readOnly = false;
            overrideDiemTongHopCheckbox.checked = true;
            overrideDiemTongHopCheckbox.disabled = true;
            return;
        }

        diemTongHopInput.readOnly = true;
        overrideDiemTongHopCheckbox.disabled = false;
        overrideDiemTongHopCheckbox.checked = false;

        diemCauTruc.forEach(item => {
            // Find existing score by the component's unique ID
            let existingDiem = '';
            if (Array.isArray(existingScores)) {
                // New format: array of {id, diem}
                const existingScoreItem = existingScores.find(s => String(s.id) === String(item.id));
                if (existingScoreItem) {
                    existingDiem = existingScoreItem.diem;
                }
            } else if (typeof existingScores === 'object' && existingScores !== null) {
                // Old format: object with keys like {tx1: 8.5}, so match by name
                if (Object.prototype.hasOwnProperty.call(existingScores, item.name)) {
                    existingDiem = existingScores[item.name];
                }
            }

            const wrapper = document.createElement('div');
            wrapper.classList.add('form-group');
            const label = document.createElement('label');
            label.textContent = `${item.name} (Loại: ${item.loai}, Hệ số: ${item.heso}):`;
            label.setAttribute('for', `diem-${item.id}`);

            const input = document.createElement('input');
            input.type = 'number';
            input.id = `diem-${item.id}`;
            input.classList.add('score-input');
            input.min = '0';
            input.max = '10';
            input.step = '0.1';
            input.dataset.scoreId = item.id; // Use the unique ID from diem_cau_truc
            input.dataset.loai = item.loai;
            input.value = existingDiem;
            input.addEventListener('input', calculateDiemTongHop);
            
            wrapper.appendChild(label);
            wrapper.appendChild(input);
            diemChiTietDynamicFields.appendChild(wrapper);
        });
        calculateDiemTongHop();
    }

    function handleDayHocSelection(existingScores = []) {
        const selectedDayHoc = dayhocsData.find(dh => String(dh.id) === String(dayHocSelect.value));
        let diemCauTrucFromMonHoc = [];
        if (selectedDayHoc) {
            // Find the corresponding monHoc to get its diem_cau_truc
            const selectedMonHoc = monhocsData.find(mh => String(mh.mamon) === String(selectedDayHoc.mamon));
            if (selectedMonHoc && Array.isArray(selectedMonHoc.diem_cau_truc)) {
                diemCauTrucFromMonHoc = selectedMonHoc.diem_cau_truc;
            }
        }
        renderDiemChiTietFields(diemCauTrucFromMonHoc, existingScores);
    }

    // Event listener for dayHocSelect changes
    dayHocSelect.addEventListener('change', () => handleDayHocSelection(initialDiemChiTiet));
    // No specific action needed for hocSinhSelect change for now, dayHocSelect is independent.

    overrideDiemTongHopCheckbox.addEventListener('change', function() {
        diemTongHopInput.readOnly = !this.checked;
        if (!this.checked) calculateDiemTongHop();
    });

    const fetches = [
        fetch('<?= site_url('admin/api/v1/hocsinh') ?>').then(res => res.json()),
        fetch('<?= site_url('admin/api/v1/dayhoc') ?>').then(res => res.json()), // Fetch day_hoc
        fetch('<?= site_url('admin/api/v1/monhoc') ?>').then(res => res.json()), // Still need monhoc for diem_cau_truc
        fetch('<?= site_url('admin/api/v1/lop') ?>').then(res => res.json())     // Still need lop for display
    ];

    Promise.all(fetches)
        .then(([hocsinhs, dayhocs, monhocs, lops]) => {
            hocsinhsData = hocsinhs || [];
            dayhocsData = dayhocs || [];
            monhocsData = monhocs || [];
            lopsData = lops || [];

            const lopMap = new Map(lopsData.map(lop => [lop.malop, lop.ten_lop]));
            const monHocMap = new Map(monhocsData.map(mh => [mh.mamon, mh.ten_mon]));

            if (hocsinhs) hocsinhs.forEach(hs => hocSinhSelect.add(new Option(`${hs.ho} ${hs.ten} (${hs.mahs})`, hs.mahs)));
            
            if (dayhocs) {
                dayhocs.forEach(dh => {
                    const monTen = monHocMap.get(dh.mamon) || dh.mamon;
                    const lopTen = lopMap.get(dh.malop) || dh.malop;
                    const optionText = `${monTen} - ${lopTen} (Năm: ${dh.nam_hoc}, Kỳ: ${dh.hoc_ky})`;
                    dayHocSelect.add(new Option(optionText, dh.id));
                });
            }
        })
        .finally(() => {
            if (isEditMode) {
                formTitle.textContent = 'Cập nhật Điểm';
                hocSinhSelect.disabled = true;
                dayHocSelect.disabled = true; // Disable dayHocSelect in edit mode

                fetch(`<?= site_url('admin/api/v1/diem/') ?>${diemId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Could not fetch diem data');
                        return response.json();
                    })
                    .then(data => {
                        hocSinhSelect.value = data.mahs || '';
                        dayHocSelect.value = data.day_hoc_id || ''; // Populate dayHocSelect
                        diemTongHopInput.value = data.diem_tong_hop || ''; // Assuming this is still present in data

                        initialDiemChiTiet = data.diem_chi_tiet || [];
                        handleDayHocSelection(initialDiemChiTiet); // Call with day_hoc_id
                    })
                    .catch(err => errorMessage.textContent = err.message);
            }
        });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        errorMessage.textContent = '';

        const formData = new FormData(form);
        let data = Object.fromEntries(formData.entries());

        if (isEditMode) {
            data.mahs = hocSinhSelect.value;
            data.day_hoc_id = dayHocSelect.value; // Use day_hoc_id
        }

        const diemChiTietCollected = [];
        diemChiTietDynamicFields.querySelectorAll('.score-input').forEach(input => {
            const scoreValue = parseFloat(input.value);
            if (!isNaN(scoreValue)) {
                diemChiTietCollected.push({
                    id: input.dataset.scoreId,
                    diem: scoreValue
                });
            }
        });
        
        data.diem_chi_tiet = diemChiTietCollected;

        // diem_tong_hop is calculated server-side or on retrieve, not stored directly
        delete data.diem_tong_hop;
        delete data.override_diem_tong_hop;
        
        delete data.diem_chi_tiet_manual;

        const url = isEditMode ? `<?= site_url('admin/api/v1/diem/') ?>${diemId}` : '<?= site_url('admin/api/v1/diem') ?>';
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
            window.loadContent('diem');
        })
        .catch(err => {
            errorMessage.textContent = (err && err.messages) ? Object.values(err.messages).join(', ') : (err.message || 'Đã có lỗi xảy ra.');
        });
    });
};
</script>
