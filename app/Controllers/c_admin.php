<?php

namespace App\Controllers;

class c_admin extends BaseController
{
    public function v_index(): string
    {
        return view('admin/v_index');
    }
    public function v_dashboard()
    {
        return $this->response->setJSON([
            'title' => 'Trang chủ Admin',
            'content' => '<h3>Chào mừng đến với Dashboard Admin!</h3><p>Sử dụng menu bên trái để quản lý dữ liệu.</p>'
        ]);
    }

    public function v_hocsinh()
    {
        return $this->response->setJSON([
            'title' => 'Quản lý Học Sinh',
            'api_endpoint' => site_url('admin/api/v1/hocsinh'),
            'form_page' => 'hocsinh/form',
            'columns' => [
                ['label' => 'Mã HS', 'field' => 'mahs'],
                ['label' => 'Họ', 'field' => 'ho'],
                ['label' => 'Tên', 'field' => 'ten'],
                ['label' => 'Ngày Sinh', 'field' => 'ngay_sinh'],
                ['label' => 'Giới Tính', 'field' => 'gioi_tinh'],
                ['label' => 'Địa Chỉ', 'field' => 'diachi'],
                ['label' => 'Email', 'field' => 'email'],
                ['label' => 'Trạng Thái', 'field' => 'trang_thai'],
            ]
        ]);
    }

    public function v_giaovien()
    {
        return $this->response->setJSON([
            'title' => 'Quản lý Giáo Viên',
            'api_endpoint' => site_url('admin/api/v1/giaovien'),
            'form_page' => 'giaovien/form',
            'columns' => [
                ['label' => 'Mã GV', 'field' => 'magv'],
                ['label' => 'Họ', 'field' => 'ho'],
                ['label' => 'Tên', 'field' => 'ten'],
                ['label' => 'Ngày Sinh', 'field' => 'ngay_sinh'],
                ['label' => 'Giới Tính', 'field' => 'gioi_tinh'],
                ['label' => 'Địa Chỉ', 'field' => 'diachi'],
                ['label' => 'SĐT', 'field' => 'sdt'],
                ['label' => 'Email', 'field' => 'email'],
                ['label' => 'Khoa', 'field' => 'makhoa'],
                ['label' => 'Trạng Thái', 'field' => 'trang_thai'],
            ]
        ]);
    }

    public function v_lop()
    {
        return $this->response->setJSON([
            'title' => 'Quản lý Lớp',
            'api_endpoint' => site_url('admin/api/v1/lop'),
            'form_page' => 'lop/form',
            'columns' => [
                ['label' => 'Mã Lớp', 'field' => 'malop'],
                ['label' => 'Tên Lớp', 'field' => 'ten_lop'],
                ['label' => 'GVCN', 'field' => 'magv'],
                ['label' => 'Khoa', 'field' => 'makhoa'],
                ['label' => 'Mã Trường', 'field' => 'ma_truong'],
                ['label' => 'Ngày Bắt Đầu', 'field' => 'ngay_bat_dau'],
                ['label' => 'Ngày Kết Thúc', 'field' => 'ngay_ket_thuc'],
                ['label' => 'Trạng Thái', 'field' => 'trang_thai'],
            ]
        ]);
    }

    public function v_lophoc()
    {
        return $this->response->setJSON([
            'title' => 'Quản lý Ghi danh Lớp',
            'api_endpoint' => site_url('admin/api/v1/lophoc'),
            'form_page' => 'lophoc/form',
            'columns' => [
                ['label' => 'ID', 'field' => 'id'],
                ['label' => 'Mã HS', 'field' => 'mahs'],
                ['label' => 'Mã Lớp', 'field' => 'malop'],
                ['label' => 'Ngày Bắt Đầu', 'field' => 'ngay_bat_dau'],
                ['label' => 'Ngày Kết Thúc', 'field' => 'ngay_ket_thuc'],
                ['label' => 'Trạng Thái', 'field' => 'trang_thai'],
            ]
        ]);
    }

    public function v_monhoc()
    {
        return $this->response->setJSON([
            'title' => 'Quản lý Môn Học',
            'api_endpoint' => site_url('admin/api/v1/monhoc'),
            'form_page' => 'monhoc/form',
            'columns' => [
                ['label' => 'Mã Môn', 'field' => 'mamon'],
                ['label' => 'Tên Môn', 'field' => 'ten_mon'],
                ['label' => 'Số Tín Chỉ', 'field' => 'so_tin_chi'],
                ['label' => 'Mã Trường', 'field' => 'matruong'], // Added matruong
                ['label' => 'Cấu Trúc Điểm (JSON)', 'field' => 'diem_cau_truc'],
            ]
        ]);
    }

    public function v_khoa()
    {
        return $this->response->setJSON([
            'title' => 'Quản lý Khoa',
            'api_endpoint' => site_url('admin/api/v1/khoa'),
            'form_page' => 'khoa/form',
            'columns' => [
                ['label' => 'Mã Khoa', 'field' => 'makhoa'],
                ['label' => 'Tên Khoa', 'field' => 'ten_khoa'],
                ['label' => 'Trưởng Khoa', 'field' => 'magv'],
                ['label' => 'Mã Trường', 'field' => 'matruong'], // Added matruong
            ]
        ]);
    }

    public function v_diem()
    {
        return $this->response->setJSON([
            'title' => 'Quản lý Điểm',
            'api_endpoint' => site_url('admin/api/v1/diem'),
            'form_page' => 'diem/form',
            'columns' => [
                ['label' => 'ID', 'field' => 'id'],
                ['label' => 'Mã HS', 'field' => 'mahs'],
                ['label' => 'ID Lịch Dạy', 'field' => 'day_hoc_id'],
                ['label' => 'Điểm Chi Tiết (JSON)', 'field' => 'diem_chi_tiet'],
            ]
        ]);
    }

    public function v_dayhoc()
    {
        return $this->response->setJSON([
            'title' => 'Quản lý Lịch Dạy',
            'api_endpoint' => site_url('admin/api/v1/dayhoc'),
            'form_page' => 'dayhoc/form',
            'columns' => [
                ['label' => 'ID', 'field' => 'id'],
                ['label' => 'Mã GV', 'field' => 'magv'],
                ['label' => 'Mã Môn', 'field' => 'mamon'],
                ['label' => 'Mã Lớp', 'field' => 'malop'],
                ['label' => 'Năm Học', 'field' => 'nam_hoc'],
                ['label' => 'Học Kỳ', 'field' => 'hoc_ky'],
                ['label' => 'Ngày Bắt Đầu', 'field' => 'ngay_bat_dau'],
                ['label' => 'Ngày Kết Thúc', 'field' => 'ngay_ket_thuc'],
            ]
        ]);
    }
    
    public function v_phanCong()
    {
        return $this->response->setJSON([
            'title' => 'Quản lý Phân Công',
            'api_endpoint' => site_url('admin/api/v1/dayhoc'), // dayhoc endpoint also serves phan_cong
            'form_page' => 'phancong/form',
            'columns' => [
                ['label' => 'ID', 'field' => 'id'],
                ['label' => 'Mã GV', 'field' => 'magv'],
                ['label' => 'ID Lịch Dạy', 'field' => 'day_hoc_id'],
                ['label' => 'Trạng Thái', 'field' => 'trang_thai'],
            ]
        ]);
    }
        
    public function v_nguoidung()
    {
        return $this->response->setJSON([
            'title' => 'Quản lý Người Dùng',
            'api_endpoint' => site_url('admin/api/v1/nguoidung'),
            'form_page' => 'nguoidung/form',
            'columns' => [
                ['label' => 'ID', 'field' => 'id'],
                ['label' => 'Tên Đăng Nhập', 'field' => 'ten_dang_nhap'],
                ['label' => 'Vai Trò', 'field' => 'vai_tro'],
                ['label' => 'Loại Chủ Sở Hữu', 'field' => 'loai_chu_so_huu'],
                ['label' => 'ID Chủ Sở Hữu', 'field' => 'chu_so_huu_id'],
                ['label' => 'Trạng Thái', 'field' => 'trang_thai'],
            ]
        ]);
    }
    
    public function v_phuhuynh()
    {
        return $this->response->setJSON([
            'title' => 'Quản lý Phụ Huynh',
            'api_endpoint' => site_url('admin/api/v1/phuhuynh'),
            'form_page' => 'phuhuynh/form',
            'columns' => [
                ['label' => 'ID', 'field' => 'id'],
                ['label' => 'Mã Phụ Huynh', 'field' => 'maphuhuynh'],
                ['label' => 'Họ', 'field' => 'ho'],
                ['label' => 'Tên', 'field' => 'ten'],
                ['label' => 'Ngày Sinh', 'field' => 'ngay_sinh'],
                ['label' => 'Giới Tính', 'field' => 'gioi_tinh'],
                ['label' => 'SĐT', 'field' => 'sdt'],
                ['label' => 'Email', 'field' => 'email'],
                ['label' => 'Mã HS', 'field' => 'mahs'],
                ['label' => 'Quan Hệ', 'field' => 'quan_he'],
            ]
        ]);
    }
        
    public function v_truong()
    {
        return $this->response->setJSON([
            'title' => 'Quản lý Trường Học',
            'api_endpoint' => site_url('admin/api/v1/truong'),
            'form_page' => 'truong/form',
            'columns' => [
                ['label' => 'ID', 'field' => 'id'],
                ['label' => 'Mã Trường', 'field' => 'ma'],
                ['label' => 'Tên Trường', 'field' => 'ten'],
            ]
        ]);
    }
        
    // Form views
    public function v_hocsinh_form($id = null)
    {    
        return view('admin/v_hocsinh_form', ['id' => $id]);
    }
            
    public function v_giaovien_form($id = null)
    {
        return view('admin/v_giaovien_form', ['id' => $id]);
    }
    
    public function v_lop_form($id = null)
    {
        return view('admin/v_lop_form', ['id' => $id]);
    }
        
    public function v_lophoc_form($id = null)
    {
        return view('admin/v_lop_hoc_form', ['id' => $id]);
    }
        
    public function v_monhoc_form($id = null)
    {
        return view('admin/v_monhoc_form', ['id' => $id]);
    }
        
    public function v_khoa_form($id = null)
    {
        return view('admin/v_khoa_form', ['id' => $id]);
    }
        
    public function v_diem_form($id = null)
    {
        return view('admin/v_diem_form', ['id' => $id]);
    }
        
    public function v_dayhoc_form($id = null)
    {
        return view('admin/v_dayhoc_form', ['id' => $id]);
    }
        
    public function v_phanCong_form($id = null)
    {
        return view('admin/v_phan_cong_form', ['id' => $id]);
    }
        
    public function v_nguoidung_form($id = null)
    {
        return view('admin/v_nguoidung_form', ['id' => $id]);
    }
        
    public function v_phuhuynh_form($id = null)
    {
        return view('admin/v_phuhuynh_form', ['id' => $id]);
    }
        
    public function v_truong_form($id = null)
    {
        return view('admin/v_truong_form', ['id' => $id]);
    }
}