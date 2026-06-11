# CodeIgniter 4 Framework

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds the distributable version of the framework.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Contributing

We welcome contributions from the community.

Please read the [*Contributing to CodeIgniter*](https://github.com/codeigniter4/CodeIgniter4/blob/develop/CONTRIBUTING.md) section in the development repository.

## Server Requirements

PHP version 8.1 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - If you are still using PHP 7.4 or 8.0, you should upgrade immediately.
> - The end of life date for PHP 8.1 will be December 31, 2025.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library


# Project Information

# Student API Documentation

This document outlines the API endpoints available for student functionalities, primarily for fetching their grades.

---

## 1. Get Student's Grades

Retrieve a comprehensive list of grades for the authenticated student, along with their personal information.

-   **URL:** `/hocsinh/api/v1/diem/byhocsinh`
-   **Method:** `GET`
-   **Description:** Returns the student's personal details and an array of their grades. Each grade entry includes subject information, class details, teacher's name, detailed score components, and a calculated final grade for the subject.
-   **Authentication:** Requires authentication as a `hocsinh` (student) role.
-   **Parameters:** None

### Success Response: `200 OK`

```json
{
    "sinhvien": {
        "id": "1",
        "mahs": "HS001",
        "ho": "Le",
        "ten": "Van C",
        "ho_ten": "Le Van C",
        "ngay_sinh": "2008-03-10",
        "gioi_tinh": "nam",
        "diachi": "789 Đường DEF, Quận 3, TP.HCM",
        "email": "levanc@student.edu.vn",
        "trang_thai": "dang_hoc",
        "created_at": "2025-12-11 06:30:00",
        "updated_at": "2025-12-12 06:10:09"
    },
    "diem": [
        {
            "id": "1",
            "mahs": "HS001",
            "day_hoc_id": "1",
            "diem_chi_tiet": [
                { "id": "6x4i5zo", "diem": 8.5 },
                { "id": "7a804c4", "diem": 7.5 },
                { "id": "0sweg6t", "diem": 8 },
                { "id": "2w4imp2", "diem": 9 },
                { "id": "dv6r60m", "diem": 7.5 },
                { "id": "0kvezz4", "diem": 8.5 }
            ],
            "created_at": "2025-12-12 02:45:00",
            "updated_at": "2025-12-18 17:41:42",
            "ten_mon": "Văn",
            "diem_cau_truc": [
                { "id": "6x4i5zo", "name": "tx1", "loai": "tx", "heso": 1 },
                { "id": "7a804c4", "name": "tx2", "loai": "tx", "heso": 1 },
                { "id": "0sweg6t", "name": "dk1", "loai": "dk", "heso": 2 },
                { "id": "2w4imp2", "name": "dk2", "loai": "dk", "heso": 2 },
                { "id": "dv6r60m", "name": "dk3", "loai": "dk", "heso": 2 },
                { "id": "0kvezz4", "name": "thi", "loai": "thi", "heso": 3 }
            ],
            "malop": "L10A1",
            "ten_lop": "Lớp 10A1",
            "nam_hoc": "2025",
            "hoc_ky": "1",
            "gv_ho": "Nguyen",
            "gv_ten": "Van A",
            "diem_tong_hop": 8.25
        }
    ]
}
```

### Error Responses:

-   `401 Unauthorized`: If the user is not authenticated as a student.
    ```json
    {
        "status": 401,
        "error": 401,
        "messages": {
            "error": "Vui lòng đăng nhập với tư cách học sinh để xem điểm."
        }
    }
    ```
-   `404 Not Found`: If the student's information cannot be found.
    ```json
    {
        "status": 404,
        "error": 404,
        "messages": {
            "error": "Không tìm thấy thông tin học sinh được liên kết với tài khoản của bạn."
        }
    }
    ```
# Teacher API Documentation

This document outlines the API endpoints available for teacher functionalities, including fetching teaching assignments and managing student grades.

---

## 1. Get Teaching Assignments

Retrieve a list of all teaching assignments for the authenticated teacher.

-   **URL:** `/giaovien/api/v1/teaching-assignments`
-   **Method:** `GET`
-   **Description:** Returns an array of teaching assignments, including details about the subject (mon_hoc) and class (lop) for each assignment.
-   **Authentication:** Requires authentication as a `giaovien` (teacher) role.
-   **Parameters:** None

### Success Response: `200 OK`

```json
[
    {
        "phan_cong_id": "1",
        "id": "1",
        "mamon": "M002",
        "malop": "L10A1",
        "nam_hoc": "2025",
        "hoc_ky": "1",
        "ngay_bat_dau": "2025-09-01",
        "ngay_ket_thuc": "2025-12-31",
        "created_at": "2025-12-11 06:30:00",
        "updated_at": "2025-12-12 02:45:00",
        "ten_mon": "Văn",
        "ten_lop": "Lớp 10A1"
    },
    {
        "phan_cong_id": "2",
        "id": "2",
        "mamon": "M001",
        "malop": "L10A1",
        "nam_hoc": "2025",
        "hoc_ky": "1",
        "ngay_bat_dau": "2025-09-01",
        "ngay_ket_thuc": "2025-12-31",
        "created_at": "2025-12-12 02:45:00",
        "updated_at": "2025-12-12 02:45:00",
        "ten_mon": "Toán",
        "ten_lop": "Lớp 10A1"
    }
]
```

### Error Responses:

-   `401 Unauthorized`: If the user is not authenticated or not a teacher.
    ```json
    {
        "status": 401,
        "error": "Unauthorized",
        "messages": "Vui lòng đăng nhập với tư cách giáo viên."
    }
    ```
-   `404 Not Found`: If the teacher's information cannot be found.
    ```json
    {
        "status": 404,
        "error": "Not Found",
        "messages": "Không tìm thấy thông tin giáo viên."
    }
    ```

---

## 2. Get Grades for an Assignment

Retrieve a list of all students enrolled in a specific teaching assignment, along with their detailed grades if available.

-   **URL:** `/giaovien/api/v1/grades-by-assignment/{day_hoc_id}`
-   **Method:** `GET`
-   **Description:** Returns comprehensive details about a specific teaching assignment, including the subject's grading structure and a list of all students in the associated class, with their existing grades (or `null` if no grades are recorded).
-   **Authentication:** Requires authentication as a `giaovien` (teacher) role.
-   **URL Parameters:**
    -   `day_hoc_id` (required, integer): The ID of the `day_hoc` (teaching schedule) record.

### Success Response: `200 OK`

```json
{
    "assignment_info": {
        "id": "1",
        "mamon": "M002",
        "malop": "L10A1",
        "nam_hoc": "2025",
        "hoc_ky": "1",
        "ngay_bat_dau": "2025-09-01",
        "ngay_ket_thuc": "2025-12-31",
        "created_at": "2025-12-11 06:30:00",
        "updated_at": "2025-12-12 02:45:00",
        "ten_mon": "Văn",
        "diem_cau_truc": [
            { "id": "6x4i5zo", "name": "tx1", "loai": "tx", "heso": 1 },
            { "id": "7a804c4", "name": "tx2", "loai": "tx", "heso": 1 },
            { "id": "0sweg6t", "name": "dk1", "loai": "dk", "heso": 2 },
            { "id": "2w4imp2", "name": "dk2", "loai": "dk", "heso": 2 },
            { "id": "dv6r60m", "name": "dk3", "loai": "dk", "heso": 2 },
            { "id": "0kvezz4", "name": "thi", "loai": "thi", "heso": 3 }
        ],
        "ten_lop": "Lớp 10A1"
    },
    "students": [
        {
            "hoc_sinh": {
                "id": "1",
                "mahs": "HS001",
                "ho": "Le",
                "ten": "Van C",
                "ho_ten": "Le Van C",
                "ngay_sinh": "2008-03-10",
                "gioi_tinh": "nam",
                "diachi": "789 Đường DEF, Quận 3, TP.HCM",
                "email": "levanc@student.edu.vn",
                "trang_thai": "dang_hoc",
                "created_at": "2025-12-11 06:30:00",
                "updated_at": "2025-12-12 06:10:09"
            },
            "diem": {
                "id": "1",
                "diem_chi_tiet": [
                    { "id": "6x4i5zo", "diem": 8.5 },
                    { "id": "7a804c4", "diem": 7.5 },
                    { "id": "0sweg6t", "diem": 8 },
                    { "id": "2w4imp2", "diem": 9 },
                    { "id": "dv6r60m", "diem": 7.5 },
                    { "id": "0kvezz4", "diem": 8.5 }
                ]
            }
        },
        {
            "hoc_sinh": {
                "id": "2",
                "mahs": "HS002",
                "ho": "Pham",
                "ten": "Thi D",
                "ho_ten": "Pham Thi D",
                "ngay_sinh": "2008-06-25",
                "gioi_tinh": "nu",
                "diachi": "321 Đường GHI, Quận 4, TP.HCM",
                "email": "phamthid@student.edu.vn",
                "trang_thai": "dang_hoc",
                "created_at": "2025-12-11 06:30:00",
                "updated_at": "2025-12-11 06:30:00"
            },
            "diem": {
                "id": "3",
                "diem_chi_tiet": [
                    { "id": "6x4i5zo", "diem": 7 },
                    { "id": "7a804c4", "diem": 8 },
                    { "id": "0sweg6t", "diem": 7.5 },
                    { "id": "2w4imp2", "diem": 8.5 },
                    { "id": "dv6r60m", "diem": 8 },
                    { "id": "0kvezz4", "diem": 7.5 }
                ]
            }
        }
    ]
}
```

### Error Responses:

-   `401 Unauthorized`: If the user is not authenticated or not a teacher.
    ```json
    {
        "status": 401,
        "error": "Unauthorized",
        "messages": "Vui lòng đăng nhập với tư cách giáo viên."
    }
    ```
-   `400 Bad Request`: If `day_hoc_id` is missing.
    ```json
    {
        "status": 400,
        "error": "Bad Request",
        "messages": {
            "dayHocId": "Cần có ID của lịch dạy (dayHocId)."
        }
    }
    ```
-   `404 Not Found`: If the `day_hoc_id` does not correspond to an existing assignment or no students are found in the class.
    ```json
    {
        "status": 404,
        "error": "Not Found",
        "messages": "Không tìm thấy lịch dạy."
    }
    ```

---

## 3. Batch Update Grades for an Assignment

Update or create grade records for multiple students in a specific teaching assignment.

-   **URL:** `/giaovien/api/v1/grades-by-assignment`
-   **Method:** `PUT`
-   **Description:** Receives an array of student grade data. For each entry, it either updates an existing `diem` record (if `diem_id` is provided) or creates a new one (if `diem_id` is null/missing). The operation is wrapped in a database transaction.
-   **Authentication:** Requires authentication as a `giaovien` (teacher) role.

### Request Body: `application/json`

```json
{
    "day_hoc_id": 1,
    "grades": [
        {
            "mahs": "HS001",
            "diem_id": 5,
            "diem_chi_tiet": [
                { "id": "tx1", "diem": 8.5 },
                { "id": "dk1", "diem": 9.0 }
            ]
        },
        {
            "mahs": "HS002",
            "diem_id": null,
            "diem_chi_tiet": [
                { "id": "tx1", "diem": 7.0 },
                { "id": "dk1", "diem": 8.0 }
            ]
        }
    ]
}
```
-   `day_hoc_id` (required, integer): The ID of the `day_hoc` record to which these grades belong.
-   `grades` (required, array): An array of grade objects.
    -   `mahs` (required, string): The student's code.
    -   `diem_id` (optional, integer): The ID of the existing `diem` record. If provided, the record will be updated. If `null` or omitted, a new record will be created.
    -   `diem_chi_tiet` (required, array): An array of detailed score objects for the student. Each object must have an `id` (matching `diem_cau_truc` component ID) and a `diem` value.

### Success Response: `200 OK`

```json
{
    "status": "success",
    "message": "Bảng điểm đã được cập nhật thành công."
}
```

### Error Responses:

-   `401 Unauthorized`: If the user is not authenticated or not a teacher.
    ```json
    {
        "status": 401,
        "error": "Unauthorized",
        "messages": "Vui lòng đăng nhập với tư cách giáo viên."
    }
    ```
-   `400 Bad Request`: If the request body is invalid or missing required fields (`day_hoc_id`, `grades`).
    ```json
    {
        "status": 400,
        "error": "Bad Request",
        "messages": "Dữ liệu không hợp lệ."
    }
    ```
-   `500 Internal Server Error`: If the database transaction fails.
    ```json
    {
        "status": 500,
        "error": "Internal Server Error",
        "messages": "Giao dịch thất bại, không thể lưu điểm."
    }
    ```
# Admin API Documentation

This document outlines the API endpoints available for administrator functionalities. These endpoints provide full Create, Read, Update, and Delete (CRUD) capabilities for all major data entities in the system. An `admin` has super-user privileges and can manage data across all schools.

-   **Authentication:** All admin endpoints require authentication as an `admin` role. The API routes are protected by the `admin_auth` filter.
-   **API Prefix:** `/admin/api/v1`

---

## 1. Data Management Endpoints

The admin API provides a consistent set of CRUD endpoints for various data models. The general structure is as follows:

| Method   | Endpoint                          | Description                               |
| :------- | :-------------------------------- | :---------------------------------------- |
| `GET`    | `/{entity}`                       | List all records for the entity.          |
| `GET`    | `/{entity}/(:num)`                | Get a single record by its numeric ID.    |
| `POST`   | `/{entity}`                       | Create a new record.                      |
| `PUT`    | `/{entity}/(:num)`                | Update an existing record by its ID.      |
| `DELETE` | `/{entity}/(:num)`                | Delete a record by its ID.                |

### Supported Entities (`{entity}`):

-   `hocsinh`: Student records.
-   `giaovien`: Teacher records.
-   `lop`: Class records.
-   `lophoc`: Class enrollment records (linking students to classes).
-   `khoa`: Faculty/Department records.
-   `monhoc`: Subject records.
-   `phuhuynh`: Parent records.
-   `truong`: School records.
-   `nguoidung`: User account records.
-   `diem`: Grade records.
-   `dayhoc`: Teaching assignment records (linking teachers to subjects and classes).

### Example: Student Management (`/hocsinh`)

-   **`POST /hocsinh`**: Creates a new student.
    -   **Request Body**:
        ```json
        {
            "mahs": "HS003",
            "ho": "Nguyen",
            "ten": "Van A",
            "ngay_sinh": "2007-05-15",
            "gioi_tinh": "nam",
            "diachi": "123 Duong ABC, Quan 1, TP.HCM",
            "email": "nguyenvana@student.edu.vn",
            "trang_thai": "dang_hoc",
            "ma_truong": "THPT_ABC"
        }
        ```
-   **`PUT /hocsinh/3`**: Updates student with ID `3`.
    -   **Request Body**:
        ```json
        {
            "diachi": "456 Duong XYZ, Quan 2, TP.HCM",
            "trang_thai": "thoi_hoc"
        }
        ```

---

# BGH API Documentation

This document outlines the API endpoints available for BGH (Ban Giám Hiệu - School Board) functionalities. All operations are automatically scoped to the school (`ma_truong`) associated with the authenticated BGH user account.

-   **Authentication:** All BGH endpoints require authentication as a `bgh` role. The API routes are protected by the `bgh_auth` filter. The user must have a `ma_truong` set in their session.
-   **API Prefix:** `/bgh/api/v1`

---

## 1. Data Management Endpoints

Similar to the admin API, the BGH API provides CRUD endpoints for managing data, but strictly limited to the BGH's own school.

| Method   | Endpoint                          | Description                               |
| :------- | :-------------------------------- | :---------------------------------------- |
| `GET`    | `/{entity}`                       | List all records for the entity within the school. |
| `GET`    | `/{entity}/(:num)`                | Get a single record by ID, checking school ownership. |
| `POST`   | `/{entity}`                       | Create a new record within the school.    |
| `PUT`    | `/{entity}/(:num)`                | Update a record by ID, checking school ownership. |
| `DELETE` | `/{entity}/(:num)`                | Delete a record by ID, checking school ownership. |

### Supported Entities (`{entity}`):

-   `monhoc`: Subject records.
-   `khoa`: Faculty/Department records.
-   `lop`: Class records.
-   `giaovien`: Teacher records.
-   `hocsinh`: Student records.
-   `lophoc`: Class enrollment records.
-   `dayhoc`: Teaching schedule records.
-   `phancong`: Teacher assignment records.
-   `diem`: View grade records (filtered by school).

---

## 2. Helper & Data Retrieval Endpoints

These endpoints are designed to populate dropdowns or retrieve specific datasets for the UI.

-   **URL:** `/bgh/api/v1/all-teachers`
-   **Method:** `GET`
-   **Description:** Retrieves a list of all teachers (`magv`, `ho`, `ten`) in the BGH's school.

-   **URL:** `/bgh/api/v1/all-classes`
-   **Method:** `GET`
-   **Description:** Retrieves a list of all classes (`malop`, `ten_lop`) in the BGH's school.

-   **URL:** `/bgh/api/v1/all-subjects`
-   **Method:** `GET`
-   **Description:** Retrieves a list of all subjects (`mamon`, `ten_mon`) in the BGH's school.

-   **URL:** `/bgh/api/v1/all-students`
-   **Method:** `GET`
-   **Description:** Retrieves a list of all students (`mahs`, `ho`, `ten`) in the BGH's school.

-   **URL:** `/bgh/api/v1/all-khoa`
-   **Method:** `GET`
-   **Description:** Retrieves a list of all faculties (`makhoa`, `ten_khoa`) in the BGH's school.

-   **URL:** `/bgh/api/v1/all-dayhoc`
-   **Method:** `GET`
-   **Description:** Retrieves a list of all teaching schedules in the BGH's school.

-   **URL:** `/bgh/api/v1/classes-in-khoa/{makhoa}`
-   **Method:** `GET`
-   **Description:** Retrieves all classes within a specific faculty (`makhoa`), ensuring the faculty belongs to the BGH's school.

-   **URL:** `/bgh/api/v1/grades-by-assignment/{day_hoc_id}`
-   **Method:** `GET`
-   **Description:** Retrieves the grade sheet for a specific teaching assignment, including student list and their detailed scores.

-   **URL:** `/bgh/api/v1/assignments-for-class/{malop}`
-   **Method:** `GET`
-   **Description:** Retrieves all teaching assignments (subjects, teachers) for a specific class.