<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// General Public Routes
$routes->get('/', 'c_index::index');
$routes->get('/user', 'c_user::v_user');
$routes->get('/login', 'c_user::v_login');
$routes->post('/login', 'c_user::login');
$routes->get('/logout', 'c_user::logout');
$routes->get('/register', 'c_user::v_register');
$routes->post('/register', 'c_user::register');
$routes->get('/tinhnang', 'c_index::v_tinhnang');
$routes->get('/gioithieu', 'c_index::v_gioithieu');
$routes->get('/dieu-khoan', 'c_index::v_dieukhoan');
$routes->get('/huong-dan', 'c_index::v_huongdan');
$routes->get('/lien-he', 'c_index::v_lienhe');

// Student and Teacher facing pages
$routes->get('/hocsinh', 'c_hocsinh::v_index');
$routes->get('/giaovien', 'c_giaovien::v_index');


$routes->group('bgh', ['filter' => 'bgh_auth'], function ($routes) {
    $routes->get('/', 'c_bgh::index'); // Corrected from v_index to index

    $routes->group('api/v1', ['namespace' => 'App\Controllers'], function ($routes) {
        // Mon Hoc (Subject)
        $routes->get('monhoc', 'c_bgh_api_v1::listMonHoc');
        $routes->get('monhoc/(:num)', 'c_bgh_api_v1::getMonHoc/$1');
        $routes->post('monhoc', 'c_bgh_api_v1::createMonHoc');
        $routes->put('monhoc/(:num)', 'c_bgh_api_v1::updateMonHoc/$1');
        $routes->delete('monhoc/(:num)', 'c_bgh_api_v1::deleteMonHoc/$1');

        // Khoa (Faculty)
        $routes->get('khoa', 'c_bgh_api_v1::listKhoa');
        $routes->get('khoa/(:num)', 'c_bgh_api_v1::getKhoa/$1');
        $routes->post('khoa', 'c_bgh_api_v1::createKhoa');
        $routes->put('khoa/(:num)', 'c_bgh_api_v1::updateKhoa/$1');
        $routes->delete('khoa/(:num)', 'c_bgh_api_v1::deleteKhoa/$1');

        // Lop (Class)
        $routes->get('lop', 'c_bgh_api_v1::listLop');
        $routes->get('lop/(:num)', 'c_bgh_api_v1::getLop/$1');
        $routes->post('lop', 'c_bgh_api_v1::createLop');
        $routes->put('lop/(:num)', 'c_bgh_api_v1::updateLop/$1');
        $routes->delete('lop/(:num)', 'c_bgh_api_v1::deleteLop/$1');

        // Giao Vien (Teacher)
        $routes->get('giaovien', 'c_bgh_api_v1::listGiaoVien');
        $routes->get('giaovien/(:num)', 'c_bgh_api_v1::getGiaoVien/$1');
        $routes->post('giaovien', 'c_bgh_api_v1::createGiaoVien');
        $routes->put('giaovien/(:num)', 'c_bgh_api_v1::updateGiaoVien/$1');
        $routes->delete('giaovien/(:num)', 'c_bgh_api_v1::deleteGiaoVien/$1');
        
        // Hoc Sinh (Student)
        $routes->get('hocsinh', 'c_bgh_api_v1::listHocSinh');
        $routes->get('hocsinh/(:num)', 'c_bgh_api_v1::getHocSinh/$1');
        $routes->post('hocsinh', 'c_bgh_api_v1::createHocSinh');
        $routes->put('hocsinh/(:num)', 'c_bgh_api_v1::updateHocSinh/$1');
        $routes->delete('hocsinh/(:num)', 'c_bgh_api_v1::deleteHocSinh/$1');

        // LopHoc (Class Enrollment)
        $routes->get('lophoc', 'c_bgh_api_v1::listLopHoc');
        $routes->get('lophoc/(:num)', 'c_bgh_api_v1::getLopHoc/$1');
        $routes->post('lophoc', 'c_bgh_api_v1::createLopHoc');
        $routes->put('lophoc/(:num)', 'c_bgh_api_v1::updateLopHoc/$1');
        $routes->delete('lophoc/(:num)', 'c_bgh_api_v1::deleteLopHoc/$1');

        // DayHoc (Teaching Assignment)
        $routes->get('dayhoc', 'c_bgh_api_v1::listDayHoc');
        $routes->get('dayhoc/(:num)', 'c_bgh_api_v1::getDayHoc/$1');
        $routes->post('dayhoc', 'c_bgh_api_v1::createDayHoc');
        $routes->put('dayhoc/(:num)', 'c_bgh_api_v1::updateDayHoc/$1');
        $routes->delete('dayhoc/(:num)', 'c_bgh_api_v1::deleteDayHoc/$1');

        // PhanCong (Teacher Assignment to DayHoc)
        $routes->get('phancong', 'c_bgh_api_v1::listPhanCong');
        $routes->get('phancong/(:num)', 'c_bgh_api_v1::getPhanCong/$1');
        $routes->post('phancong', 'c_bgh_api_v1::createPhanCong');
        $routes->put('phancong/(:num)', 'c_bgh_api_v1::updatePhanCong/$1');
        $routes->delete('phancong/(:num)', 'c_bgh_api_v1::deletePhanCong/$1');

        // Diem (Grades)
        $routes->get('diem', 'c_bgh_api_v1::listDiem');

        // Extra routes for dependencies in forms
        $routes->get('all-teachers', 'c_bgh_api_v1::getAllTeachers');
        $routes->get('all-classes', 'c_bgh_api_v1::getAllClasses');
        $routes->get('all-subjects', 'c_bgh_api_v1::getAllSubjects');
        $routes->get('all-students', 'c_bgh_api_v1::getAllStudents');
        $routes->get('all-khoa', 'c_bgh_api_v1::getAllKhoa');
        $routes->get('all-dayhoc', 'c_bgh_api_v1::getAllDayHoc');
        $routes->get('classes-in-khoa/(:segment)', 'c_bgh_api_v1::getClassesInKhoa/$1');
        $routes->get('subjects-in-class/(:segment)', 'c_bgh_api_v1::getSubjectsInClass/$1');
        $routes->get('grades-by-assignment/(:num)', 'c_bgh_api_v1::getGradesForAssignment/$1');
        $routes->get('assignments-for-class/(:segment)', 'c_bgh_api_v1::getAssignmentsForClass/$1');
    });
});

// Student API
$routes->group('hocsinh/api/v1', ['namespace' => 'App\Controllers'], function ($routes) {
    $routes->get('diem/byhocsinh', 'c_hocsinh_api_v1::get_diem_by_hocsinh');
    $routes->get('dayhoc', 'c_hocsinh_api_v1::listAllDayHoc');
    $routes->get('monhoc', 'c_hocsinh_api_v1::listAllMonHoc');
    $routes->get('lop', 'c_hocsinh_api_v1::listAllLop');
    $routes->get('giaovien', 'c_hocsinh_api_v1::listAllGiaoVien');
});

// Teacher API
$routes->group('giaovien/api/v1', ['namespace' => 'App\Controllers'], function ($routes) {
    // Get the list of teaching assignments for the logged-in teacher
    $routes->get('teaching-assignments', 'c_giaovien_api_v1::getTeachingAssignments');

    // Get all students and their grades for a specific assignment (day_hoc_id)
    $routes->get('grades-by-assignment/(:num)', 'c_giaovien_api_v1::getGradesForAssignment/$1');

    // Batch create/update grades for a specific assignment
    $routes->put('grades-by-assignment', 'c_giaovien_api_v1::batchUpdateGrades');

    // Get all subjects
    $routes->get('monhoc', 'c_giaovien_api_v1::listAllMonHoc');

    // Get homeroom classes for the logged-in teacher
    $routes->get('homeroom-classes', 'c_giaovien_api_v1::getHomeroomClasses');

    // Get students in a specific class
    $routes->get('students-in-class/(:segment)', 'c_giaovien_api_v1::getStudentsInClass/$1');

    // Get classes in a specific khoa
    $routes->get('classes-in-khoa/(:segment)', 'c_giaovien_api_v1::getClassesInKhoa/$1');
    
    // Get teaching assignments (day_hoc) for a specific class
    $routes->get('dayhoc-in-class/(:segment)', 'c_giaovien_api_v1::getDayHocInClass/$1');

    // Manage DayHoc records
    $routes->post('dayhoc', 'c_giaovien_api_v1::createDayHoc');
    $routes->put('dayhoc', 'c_giaovien_api_v1::batchUpdateDayHoc');

    // Assignment Management
    $routes->get('all-classes', 'c_giaovien_api_v1::getAllClasses');
    $routes->get('all-teachers', 'c_giaovien_api_v1::getAllTeachers');
    $routes->get('assignments-for-class/(:segment)', 'c_giaovien_api_v1::getAssignmentsForClass/$1');
    $routes->put('assignments', 'c_giaovien_api_v1::batchUpdateAssignments');
});

// Admin Pages (Views) - Protected by Admin Auth Filter
$routes->group('admin', ['filter' => 'admin_auth'], function ($routes) {
    $routes->get('/', 'c_admin::v_index');
    $routes->get('dashboard', 'c_admin::v_dashboard');
    $routes->get('hocsinh', 'c_admin::v_hocsinh');
    $routes->get('giaovien', 'c_admin::v_giaovien');
    $routes->get('lop', 'c_admin::v_lop');
    $routes->get('lophoc', 'c_admin::v_lopHoc');
    $routes->get('monhoc', 'c_admin::v_monhoc');
    $routes->get('khoa', 'c_admin::v_khoa');
    $routes->get('phuhuynh', 'c_admin::v_phuHuynh');
    $routes->get('truong', 'c_admin::v_truong');
    // Removed Hocky routes
    $routes->get('nguoidung', 'c_admin::v_nguoiDung');
    $routes->get('diem', 'c_admin::v_diem');
    $routes->get('dayhoc', 'c_admin::v_dayhoc');
    $routes->get('phancong', 'c_admin::v_phanCong'); // New phancong route
    
    // Form pages for various entities
    $routes->get('hocsinh/form', 'c_admin::v_hocsinh_form');
    $routes->get('hocsinh/form/(:num)', 'c_admin::v_hocsinh_form/$1');
    $routes->get('giaovien/form', 'c_admin::v_giaovien_form');
    $routes->get('giaovien/form/(:num)', 'c_admin::v_giaovien_form/$1');
    $routes->get('lop/form', 'c_admin::v_lop_form');
    $routes->get('lop/form/(:num)', 'c_admin::v_lop_form/$1');
    $routes->get('lophoc/form', 'c_admin::v_lopHoc_form');
    $routes->get('lophoc/form/(:num)', 'c_admin::v_lopHoc_form/$1');
    $routes->get('monhoc/form', 'c_admin::v_monhoc_form');
    $routes->get('monhoc/form/(:num)', 'c_admin::v_monhoc_form/$1');
    $routes->get('khoa/form', 'c_admin::v_khoa_form');
    $routes->get('khoa/form/(:num)', 'c_admin::v_khoa_form/$1');
    // Removed Hocky form routes
    $routes->get('phuhuynh/form', 'c_admin::v_phuhuynh_form');
    $routes->get('phuhuynh/form/(:num)', 'c_admin::v_phuhuynh_form/$1');
    $routes->get('truong/form', 'c_admin::v_truong_form');
    $routes->get('truong/form/(:num)', 'c_admin::v_truong_form/$1');
    $routes->get('nguoidung/form', 'c_admin::v_nguoidung_form');
    $routes->get('nguoidung/form/(:num)', 'c_admin::v_nguoidung_form/$1');
    $routes->get('diem/form', 'c_admin::v_diem_form');
    $routes->get('diem/form/(:num)', 'c_admin::v_diem_form/$1');
    $routes->get('dayhoc/form', 'c_admin::v_dayhoc_form');
    $routes->get('dayhoc/form/(:num)', 'c_admin::v_dayhoc_form/$1');
    $routes->get('phancong/form', 'c_admin::v_phanCong_form'); // New phancong form route
    $routes->get('phancong/form/(:num)', 'c_admin::v_phanCong_form/$1'); // New phancong form route

    $routes->group('api/v1', ['namespace' => 'App\Controllers', 'filter' => 'admin_auth'], function ($routes) {
        log_message('debug', 'Entering admin/api/v1 route group.');
        // Hoc Sinh (Student)
        $routes->get('hocsinh', 'c_admin_api_v1::listHocSinh');
        $routes->get('hocsinh/(:num)', 'c_admin_api_v1::getHocSinh/$1');
        $routes->post('hocsinh', 'c_admin_api_v1::createHocSinh');
        $routes->put('hocsinh/(:num)', 'c_admin_api_v1::updateHocSinh/$1');
        $routes->delete('hocsinh/(:num)', 'c_admin_api_v1::deleteHocSinh/$1');

        // Giao Vien (Teacher)
        $routes->get('giaovien', 'c_admin_api_v1::listGiaoVien');
        $routes->get('giaovien/(:num)', 'c_admin_api_v1::getGiaoVien/$1');
        $routes->post('giaovien', 'c_admin_api_v1::createGiaoVien');
        $routes->put('giaovien/(:num)', 'c_admin_api_v1::updateGiaoVien/$1');
        $routes->delete('giaovien/(:num)', 'c_admin_api_v1::deleteGiaoVien/$1');

        // Lop (Class)
        $routes->get('lop', 'c_admin_api_v1::listLop');
        $routes->get('lop/(:num)', 'c_admin_api_v1::getLop/$1');
        $routes->post('lop', 'c_admin_api_v1::createLop');
        $routes->put('lop/(:num)', 'c_admin_api_v1::updateLop/$1');
        $routes->delete('lop/(:num)', 'c_admin_api_v1::deleteLop/$1');

        // LopHoc (Class Enrollment)
        $routes->get('lophoc', 'c_admin_api_v1::listLopHoc');
        $routes->get('lophoc/(:num)', 'c_admin_api_v1::getLopHoc/$1');
        $routes->post('lophoc', 'c_admin_api_v1::createLopHoc');
        $routes->put('lophoc/(:num)', 'c_admin_api_v1::updateLopHoc/$1');
        $routes->delete('lophoc/(:num)', 'c_admin_api_v1::deleteLopHoc/$1');

        // Khoa (Faculty)
        $routes->get('khoa', 'c_admin_api_v1::listKhoa');
        $routes->post('khoa', 'c_admin_api_v1::createKhoa');
        $routes->put('khoa/(:num)', 'c_admin_api_v1::updateKhoa/$1');
        $routes->delete('khoa/(:num)', 'c_admin_api_v1::deleteKhoa/$1');

        // Mon Hoc (Subject)
        $routes->get('monhoc', 'c_admin_api_v1::listMonHoc');
        $routes->get('monhoc/(:num)', 'c_admin_api_v1::getMonHoc/$1');
        $routes->post('monhoc', 'c_admin_api_v1::createMonHoc');
        $routes->put('monhoc/(:num)', 'c_admin_api_v1::updateMonHoc/$1');
        $routes->delete('monhoc/(:num)', 'c_admin_api_v1::deleteMonHoc/$1');

        // Phu Huynh (Parent)
        $routes->get('phuhuynh', 'c_admin_api_v1::listPhuHuynh');
        $routes->get('phuhuynh/(:num)', 'c_admin_api_v1::getPhuHuynh/$1');
        $routes->post('phuhuynh', 'c_admin_api_v1::createPhuHuynh');
        $routes->put('phuhuynh/(:num)', 'c_admin_api_v1::updatePhuHuynh/$1');
        $routes->delete('phuhuynh/(:num)', 'c_admin_api_v1::deletePhuHuynh/$1');

        // Truong (School)
        $routes->get('truong', 'c_admin_api_v1::listTruong');
        $routes->get('truong/(:num)', 'c_admin_api_v1::getTruong/$1');
        $routes->post('truong', 'c_admin_api_v1::createTruong');
        $routes->put('truong/(:num)', 'c_admin_api_v1::updateTruong/$1');
        $routes->delete('truong/(:num)', 'c_admin_api_v1::deleteTruong/$1');

        // Nguoi Dung (User)
        $routes->get('nguoidung', 'c_admin_api_v1::listNguoiDung');
        $routes->get('nguoidung/(:num)', 'c_admin_api_v1::getNguoiDung/$1');
        $routes->post('nguoidung', 'c_admin_api_v1::createNguoiDung');
        $routes->put('nguoidung/(:num)', 'c_admin_api_v1::updateNguoiDung/$1');
        $routes->delete('nguoidung/(:num)', 'c_admin_api_v1::deleteNguoiDung/$1');

        // Diem (Grades)
        $routes->get('diem', 'c_admin_api_v1::listDiem');
        $routes->get('diem/(:num)', 'c_admin_api_v1::getDiem/$1');
        $routes->post('diem', 'c_admin_api_v1::createDiem');
        $routes->put('diem/(:num)', 'c_admin_api_v1::updateDiem/$1');
        $routes->delete('diem/(:num)', 'c_admin_api_v1::deleteDiem/$1');
        
        // DayHoc (Teaching Assignment) - Now represents Phan Cong
        $routes->get('dayhoc', 'c_admin_api_v1::listDayHoc');
        $routes->get('dayhoc/(:num)', 'c_admin_api_v1::getDayHoc/$1');
        $routes->post('dayhoc', 'c_admin_api_v1::createDayHoc');
        $routes->put('dayhoc/(:num)', 'c_admin_api_v1::updateDayHoc/$1');
        $routes->delete('dayhoc/(:num)', 'c_admin_api_v1::deleteDayHoc/$1');
    });
});