<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        .admin-page {
            display: grid;
            grid-template-columns: 220px 1fr; /* Adjusted for wider sidebar */
            grid-template-rows: auto 1fr;
            height: 100vh;
        }

        .admin-header {
            grid-column: 1 / -1;
            background-color: #333;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            z-index: 10;
        }

        .admin-header h1 {
            margin: 0;
            font-size: 24px;
        }

        .user-info {
            font-size: 14px;
        }

        .sidebar {
            grid-row: 2;
            grid-column: 1;
            background-color: #444;
            color: white;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
        }

        .sidebar .nav-link {
            display: block;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #555;
        }

        .sidebar-group-header {
            background-color: #3a3a3a;
            border: none;
            color: white;
            cursor: pointer;
            display: block;
            font-size: 16px;
            padding: 15px 20px;
            text-align: left;
            width: 100%;
            transition: background-color 0.3s;
            position: relative;
        }
        .sidebar-group-header::after {
            content: '\25B8'; /* Right pointing triangle */
            position: absolute;
            right: 15px;
            transition: transform 0.2s;
        }
        .sidebar-group-header.active::after {
             transform: rotate(90deg);
        }


        .sidebar-group-header:hover {
            background-color: #555;
        }

        .sidebar-group-content {
            display: none;
            padding-left: 15px;
            background-color: #4a4a4a;
        }

        .sidebar-group-content .nav-link {
            padding: 10px 20px 10px 30px;
            font-size: 14px;
        }

        .admin-content {
            grid-row: 2;
            grid-column: 2;
            padding: 20px;
            overflow-y: auto;
        }

        .admin-content table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .admin-content th,
        .admin-content td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .admin-content th {
            background-color: #f2f2f2;
        }

        .admin-content .btn {
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            display: inline-block;
            cursor: pointer;
            border: none;
        }

        .admin-content .btn-primary {
            background-color: #007bff;
        }

        .admin-content .btn-warning {
            background-color: #ffc107;
            color: #212529;
        }

        .admin-content .btn-danger {
            background-color: #dc3545;
        }

        .admin-content .actions a,
        .admin-content .actions button {
            margin-right: 5px;
        }
    </style>
</head>

<body>
    <div class="admin-page">
        <div class="admin-header">
            <h1>Admin Dashboard</h1>
            <?php $session = session(); ?>
            <div class="user-info">
                Xin chào, <?= esc($session->get('username')) ?> (<?= esc($session->get('role')) ?>)
                <a href="<?= site_url('logout') ?>" style="color: white; margin-left: 15px;">Đăng xuất</a>
            </div>
        </div>

        <div class="sidebar">
            <a href="#" class="nav-link" data-page="dashboard">Trang chủ</a>

            <div class="sidebar-group">
                <button class="sidebar-group-header">Quản lý người dùng</button>
                <div class="sidebar-group-content">
                    <a href="#" class="nav-link" data-page="hocsinh">Quản lý Học Sinh</a>
                    <a href="#" class="nav-link" data-page="giaovien">Quản lý Giáo Viên</a>
                    <a href="#" class="nav-link" data-page="phuhuynh">Quản lý Phụ Huynh</a>
                    <a href="#" class="nav-link" data-page="nguoidung">Quản lý User</a>
                </div>
            </div>

            <div class="sidebar-group">
                <button class="sidebar-group-header">Tổ chức học tập</button>
                <div class="sidebar-group-content">
                    <a href="#" class="nav-link" data-page="truong">Quản lý Trường</a>
                    <a href="#" class="nav-link" data-page="khoa">Quản lý Khoa</a>
                    <a href="#" class="nav-link" data-page="lop">Quản lý Lớp</a>
                    <a href="#" class="nav-link" data-page="lophoc">Quản lý Ghi danh</a>
                    <a href="#" class="nav-link" data-page="monhoc">Quản lý Môn Học</a>
                </div>
            </div>

            <div class="sidebar-group">
                <button class="sidebar-group-header">Phân công</button>
                <div class="sidebar-group-content">
                    <a href="#" class="nav-link" data-page="dayhoc">Phân công Dạy Học</a>
                </div>
            </div>

            <div class="sidebar-group">
                <button class="sidebar-group-header">Điểm</button>
                <div class="sidebar-group-content">
                    <a href="#" class="nav-link" data-page="diem">Quản lý Điểm</a>
                </div>
            </div>
        </div>

        <div class="admin-content" id="admin-content">
            <!-- Content will be loaded here dynamically -->
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const adminContentDiv = document.getElementById('admin-content');
            const navLinks = document.querySelectorAll('.sidebar .nav-link');
            const groupHeaders = document.querySelectorAll('.sidebar-group-header');

            groupHeaders.forEach(header => {
                header.addEventListener('click', function() {
                    const content = this.nextElementSibling;
                    const isActive = this.classList.contains('active');

                     groupHeaders.forEach(h => {
                        if(h !== this) {
                            h.classList.remove('active');
                            h.nextElementSibling.style.display = 'none';
                        }
                    });

                    if (!isActive) {
                        this.classList.add('active');
                        content.style.display = "block";
                    } else {
                        this.classList.remove('active');
                        content.style.display = "none";
                    }
                });
            });

            const ADMIN_URL = '<?= site_url('admin/') ?>';

            window.loadContent = function (page, id = null) {
                navLinks.forEach(link => link.classList.remove('active'));
                const activeLink = document.querySelector(`.sidebar .nav-link[data-page="${page}"]`);
                if (activeLink) {
                    activeLink.classList.add('active');
                    const parentGroup = activeLink.closest('.sidebar-group-content');
                    if (parentGroup && parentGroup.style.display !== 'block') {
                        const header = parentGroup.previousElementSibling;
                        header.classList.add('active');
                        parentGroup.style.display = 'block';
                    }
                }

                const isForm = page.includes('/form');
                const routePath = page; // Use page directly for route path

                adminContentDiv.innerHTML = '<p>Đang tải...</p>';

                fetch(`${ADMIN_URL}${routePath}`)
                    .then(response => {
                        if (!response.ok) {
                            if (response.status === 403) {
                                adminContentDiv.innerHTML = '<p>Bạn không có quyền truy cập trang này.</p>';
                            } else {
                                adminContentDiv.innerHTML = `<p>Không thể tải nội dung. Lỗi ${response.status}: ${response.statusText}</p><p>URL: ${ADMIN_URL}${routePath}</p>`;
                            }
                            throw new Error(`Network response was not ok: ${response.statusText}`);
                        }
                        // Check if the response is JSON or HTML
                        const contentType = response.headers.get("content-type");
                        if (contentType && contentType.indexOf("application/json") !== -1) {
                            return response.json();
                        } else {
                            return response.text().then(html => {
                                // If it's HTML, assume it's a form view or dashboard content
                                adminContentDiv.innerHTML = html;
                                const scripts = adminContentDiv.querySelectorAll('script');
                                scripts.forEach(script => {
                                    const newScript = document.createElement('script');
                                    Array.from(script.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
                                    newScript.appendChild(document.createTextNode(script.innerHTML));
                                    script.parentNode.replaceChild(newScript, script);
                                });
                                // Execute initialization function for form views
                                if (isForm) {
                                    let basePage = page.split('/')[0];
                                    let pascalPage = basePage.replace(/_(\w)/g, (match, p1) => p1.toUpperCase());
                                    pascalPage = pascalPage.charAt(0).toUpperCase() + pascalPage.slice(1);
                                    if (basePage === 'hocsinh') { pascalPage = 'Sinhvien'; } // Special case for v_hocsinh_form
                                    const initFunctionName = 'init' + pascalPage + 'FormPage';
                                    if (typeof window[initFunctionName] === 'function') {
                                        window[initFunctionName](id);
                                    } else {
                                        console.warn(`Initialization function ${initFunctionName} not found for page ${page}.`);
                                    }
                                }
                                return null; // Indicate that content was handled as HTML
                            });
                        }
                    })
                    .then(data => {
                        if (data === null) return; // HTML content already handled

                        // Handle dashboard view
                        if (data.content) {
                            adminContentDiv.innerHTML = `<h2>${data.title}</h2><div>${data.content}</div>`;
                            return;
                        }

                        // Dynamic rendering for list views (JSON response)
                        adminContentDiv.innerHTML = `
                            <h2>${data.title}</h2>
                            <a href="#" class="btn btn-primary mb-3" data-page="${data.form_page}" data-id="new">Thêm Mới</a>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        ${data.columns.map(col => `<th>${col.label}</th>`).join('')}
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody id="dynamic-table-tbody">
                                    <!-- Data will be loaded here -->
                                </tbody>
                            </table>
                        `;
                        const tbody = document.getElementById('dynamic-table-tbody');

                        fetch(data.api_endpoint)
                            .then(res => res.json())
                            .then(apiData => {
                                if (!apiData || apiData.length === 0) {
                                    tbody.innerHTML = `<tr><td colspan="${data.columns.length + 1}">Không có dữ liệu.</td></tr>`;
                                    return;
                                }

                                apiData.forEach(item => {
                                    const row = document.createElement('tr');
                                    row.setAttribute('data-id', item.id);
                                    const cells = data.columns.map(col => {
                                        let value = item[col.field] || '';
                                        if (typeof value === 'object' && value !== null) {
                                            value = JSON.stringify(value);
                                        }
                                        return `<td>${value}</td>`;
                                    }).join('');

                                    row.innerHTML = `
                                        ${cells}
                                        <td class="actions">
                                            <a href="#" class="btn btn-warning edit-btn" data-page="${data.form_page}" data-id="${item.id}">Sửa</a>
                                            <button class="btn btn-danger delete-btn" data-api-endpoint="${data.api_endpoint}" data-id="${item.id}">Xóa</button>
                                        </td>
                                    `;
                                    tbody.appendChild(row);
                                });

                                // Add event listeners for delete buttons
                                tbody.querySelectorAll('.delete-btn').forEach(button => {
                                    button.addEventListener('click', function(e) {
                                        const itemId = this.dataset.id;
                                        const apiEndpoint = this.dataset.apiEndpoint;
                                        if (confirm(`Bạn có chắc chắn muốn xóa mục này (ID: ${itemId})?`)) {
                                            fetch(`${apiEndpoint}/${itemId}`, {
                                                method: 'DELETE',
                                            })
                                            .then(response => {
                                                if (!response.ok) {
                                                    return response.json().then(err => { throw err; });
                                                }
                                                return response.json();
                                            })
                                            .then(() => {
                                                this.closest('tr').remove();
                                            })
                                            .catch(error => {
                                                console.error('Delete error:', error);
                                                alert('Xóa thất bại: ' + (error.messages ? Object.values(error.messages).join(', ') : error.message));
                                            });
                                        }
                                    });
                                });
                            })
                            .catch(error => {
                                console.error('API Data Fetch error:', error);
                                tbody.innerHTML = `<tr><td colspan="${data.columns.length + 1}">Lỗi khi tải dữ liệu từ API. Vui lòng thử lại.</td></tr>`;
                            });
                    })
                    .catch(error => {
                        console.error('Error loading content:', error);
                    });
            };

            adminContentDiv.addEventListener('click', function(e) {
                const target = e.target.closest('[data-page]');
                if (target && !target.matches('.sidebar .nav-link')) {
                    e.preventDefault();
                    const page = target.getAttribute('data-page');
                    const id = target.getAttribute('data-id');
                    if (page) {
                        window.loadContent(page, id);
                    }
                }
            });

            navLinks.forEach(link => {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const page = this.getAttribute('data-page');
                    if (page) {
                        window.loadContent(page);
                    }
                });
            });

            if (navLinks.length > 0) {
                loadContent('dashboard');
            }
        });
    </script>
</body>

</html>