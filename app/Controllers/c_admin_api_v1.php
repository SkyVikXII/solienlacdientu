<?php

namespace App\Controllers;

use App\Models\m_HocSinhModel;
use App\Models\m_GiaoVienModel;
use App\Models\m_LopModel;
use App\Models\m_KhoaModel;
use App\Models\m_MonHocModel;
use App\Models\m_PhuHuynhModel;
use App\Models\m_NguoiDungModel;
use App\Models\m_DiemModel;
use App\Models\m_DayHocModel;
use App\Models\m_PhanCongModel;
use App\Models\m_LopHocModel;
use App\Models\m_TruongModel;
use CodeIgniter\RESTful\ResourceController;

class c_admin_api_v1 extends ResourceController
{
    protected $format = 'json';

    //** HocSinh (Student) CRUD **//
    public function listHocSinh()
    {
        $model = new m_HocSinhModel();
        $session = session();
        $ma_truong = $session->get('ma_truong');
        
        if ($ma_truong) {
            $data = $model->where('ma_truong', $ma_truong)
                          ->findAll();
        } else {
            $data = $model->findAll();
        }
        return $this->respond($data);
    }

    public function getHocSinh($id = null)
    {
        $model = new m_HocSinhModel();
        $session = session();
        $ma_truong = $session->get('ma_truong');
        
        if ($ma_truong) {
            $data = $model->where('ma_truong', $ma_truong)
                          ->find($id);
        } else {
            $data = $model->find($id);
        }

        if (!$data) {
            return $this->failNotFound('Không tìm thấy học sinh với ID ' . $id);
        }
        return $this->respond($data);
    }

    public function createHocSinh()
    {
        $model = new m_HocSinhModel();
        $data = $this->request->getJSON(true);
        $session = session();
        $ma_truong = $session->get('ma_truong');

        if (isset($data['email']) && $data['email'] === '') {
            $data['email'] = null;
        }

        $rules = [
            'mahs' => 'required|is_unique[hoc_sinh.mahs]',
            'ho' => 'required',
            'ten' => 'required',
            'email' => 'permit_empty|valid_email|is_unique[hoc_sinh.email]',
            'trang_thai' => 'required|in_list[dang_hoc,bao_luu,thoi_hoc,tot_nghiep]',
        ];

        if ($ma_truong) {
            if (isset($data['ma_truong']) && $data['ma_truong'] !== $ma_truong) {
                return $this->failForbidden('Mã trường của học sinh không khớp với trường của bạn.');
            }
            $data['ma_truong'] = $ma_truong;
            // Add a rule to check ma_truong uniqueness if needed, but mahs should be unique overall
        } else {
            // If no ma_truong in session, then ma_truong must be provided in data
            $rules['ma_truong'] = 'required';
        }

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $id = $model->insert($data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        $data['id'] = $id;
        return $this->respondCreated($data, 'Học sinh đã được tạo.');
    }

    public function updateHocSinh($id = null)
    {
        $model = new m_HocSinhModel();
        $data = $this->request->getJSON(true);

        if (isset($data['email']) && $data['email'] === '') {
            $data['email'] = null;
        }

        $rules = [
            'ho' => 'required', 
            'ten' => 'required',
            'email' => "permit_empty|valid_email|is_unique[hoc_sinh.email,id,{$id}]",
            'trang_thai' => 'required|in_list[dang_hoc,bao_luu,thoi_hoc,tot_nghiep]',
        ];
        if (!empty($data['mahs'])) {
            $rules['mahs'] = "is_unique[hoc_sinh.mahs,id,{$id}]";
        }
        
        $session = session();
        $ma_truong = $session->get('ma_truong');

        // Fetch the existing student to check school ownership
        $existingStudent = $model->find($id);
        if (!$existingStudent) {
            return $this->failNotFound('Không tìm thấy học sinh với ID ' . $id);
        }

        if ($ma_truong) {
            if ($existingStudent['ma_truong'] !== $ma_truong) {
                return $this->failForbidden('Bạn không có quyền cập nhật học sinh này vì học sinh không thuộc trường của bạn.');
            }
            // Prevent changing ma_truong if the user is scoped to a school
            if (isset($data['ma_truong']) && $data['ma_truong'] !== $ma_truong) {
                return $this->failForbidden('Mã trường mới không khớp với trường của bạn.');
            }
            $data['ma_truong'] = $ma_truong; // Ensure it remains consistent
        } else {
            // If no school context, validate ma_truong if provided
            $rules['ma_truong'] = 'permit_empty';
        }

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $model->update($id, $data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }

        return $this->respond($data, 200, 'Học sinh đã được cập nhật.');
    }

    public function deleteHocSinh($id = null)
    {
        $model = new m_HocSinhModel();
        
        $session = session();
        $ma_truong = $session->get('ma_truong');
        $studentToDelete = null;

        if ($ma_truong) {
            $studentToDelete = $model->where('id', $id)
                                     ->where('ma_truong', $ma_truong)
                                     ->first();
        } else {
            $studentToDelete = $model->find($id);
        }

        if (!$studentToDelete) {
            return $this->failNotFound('Không tìm thấy học sinh với ID ' . $id);
        }

        $model->delete($id);
        return $this->respondDeleted(['id' => $id], 'Học sinh đã được xóa.');
    }


    //** GiaoVien (Teacher) CRUD **//
    public function listGiaoVien()
    {
        $model = new m_GiaoVienModel();
        $session = session();
        $ma_truong = $session->get('ma_truong');

        if ($ma_truong) {
            $data = $model->select('giao_vien.*')
                          ->join('khoa', 'khoa.makhoa = giao_vien.makhoa', 'left')
                          ->where('khoa.matruong', $ma_truong)
                          ->findAll();
        } else {
            $data = $model->findAll();
        }
        return $this->respond($data);
    }

    public function getGiaoVien($id = null)
    {
        $model = new m_GiaoVienModel();
        $session = session();
        $ma_truong = $session->get('ma_truong');

        if ($ma_truong) {
            $data = $model->select('giao_vien.*')
                          ->join('khoa', 'khoa.makhoa = giao_vien.makhoa', 'left')
                          ->where('khoa.matruong', $ma_truong)
                          ->where('giao_vien.id', $id)
                          ->first();
        } else {
            $data = $model->find($id);
        }

        if (!$data) {
            return $this->failNotFound('Không tìm thấy giáo viên với ID ' . $id);
        }
        return $this->respond($data);
    }
    
    public function createGiaoVien()
    {
        $model = new m_GiaoVienModel();
        $data = $this->request->getJSON(true);

        $rules = [
            'magv' => 'required|is_unique[giao_vien.magv]',
            'ho' => 'required',
            'ten' => 'required',
            'ngay_sinh' => 'permit_empty|valid_date',
            'gioi_tinh' => 'permit_empty|in_list[nam,nu,khac]',
            'diachi' => 'permit_empty',
            'sdt' => 'permit_empty',
            'email' => "permit_empty|valid_email|is_unique[giao_vien.email,id,{$id}]",
            'makhoa' => 'permit_empty',
            'trang_thai' => 'required|in_list[dang_day,nghi_viec]',
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $session = session();
        $ma_truong = $session->get('ma_truong');
        if ($ma_truong && !empty($data['makhoa'])) {
            $khoaModel = new m_KhoaModel();
            $khoa = $khoaModel->where('makhoa', $data['makhoa'])
                             ->where('matruong', $ma_truong)
                             ->first();
            if (!$khoa) {
                return $this->failForbidden('Mã khoa không thuộc trường của bạn.');
            }
        }

        $id = $model->insert($data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        $data['id'] = $id;
        return $this->respondCreated($data, 'Giáo viên đã được tạo.');
    }

    public function updateGiaoVien($id = null)
    {
        $model = new m_GiaoVienModel();
        $data = $this->request->getJSON(true);

        $rules = [
            'ho' => 'required', 
            'ten' => 'required',
            'ngay_sinh' => 'permit_empty|valid_date',
            'gioi_tinh' => 'permit_empty|in_list[nam,nu,khac]',
            'diachi' => 'permit_empty',
            'sdt' => 'permit_empty',
            'email' => "permit_empty|valid_email|is_unique[giao_vien.email,id,{$id}]",
            'makhoa' => 'permit_empty',
            'trang_thai' => 'required|in_list[dang_day,nghi_viec]',
        ];
        if (!empty($data['magv'])) {
            $rules['magv'] = "is_unique[giao_vien.magv,id,{$id}]";
        }
        
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $session = session();
        $ma_truong = $session->get('ma_truong');
        if ($ma_truong) {
            $teacherInSchool = $model->select('giao_vien.id')
                                     ->join('khoa', 'khoa.makhoa = giao_vien.makhoa', 'left')
                                     ->where('khoa.matruong', $ma_truong)
                                     ->where('giao_vien.id', $id)
                                     ->first();
            if (!$teacherInSchool) {
                return $this->failForbidden('Bạn không có quyền cập nhật giáo viên này vì giáo viên không thuộc trường của bạn.');
            }
            if (!empty($data['makhoa'])) {
                $khoaModel = new m_KhoaModel();
                $khoa = $khoaModel->where('makhoa', $data['makhoa'])
                                 ->where('matruong', $ma_truong)
                                 ->first();
                if (!$khoa) {
                    return $this->failForbidden('Mã khoa mới không thuộc trường của bạn.');
                }
            }
        }

        $model->update($id, $data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        return $this->respond($data, 200, 'Giáo viên đã được cập nhật.');
    }

    public function deleteGiaoVien($id = null)
    {
        $model = new m_GiaoVienModel();
        
        $session = session();
        $ma_truong = $session->get('ma_truong');
        $teacherToDelete = null;

        if ($ma_truong) {
            $teacherToDelete = $model->select('giao_vien.id')
                                     ->join('khoa', 'khoa.makhoa = giao_vien.makhoa', 'left')
                                     ->where('khoa.matruong', $ma_truong)
                                     ->where('giao_vien.id', $id)
                                     ->first();
        } else {
            $teacherToDelete = $model->find($id);
        }

        if (!$teacherToDelete) {
            return $this->failNotFound('Không tìm thấy giáo viên với ID ' . $id);
        }

        $model->delete($id);
        return $this->respondDeleted(['id' => $id], 'Giáo viên đã được xóa.');
    }

    //** Khoa (Faculty) CRUD **//
    public function listKhoa()
    {
        $model = new m_KhoaModel();
        $session = session();
        $ma_truong = $session->get('ma_truong');

        if ($ma_truong) {
            $data = $model->where('matruong', $ma_truong)->findAll();
        } else {
            $data = $model->findAll();
        }
        return $this->respond($data);
    }
    
    public function getKhoa($id = null)
    {
        log_message('debug', 'Entering getKhoa. Received ID: ' . var_export($id, true));
        $model = new m_KhoaModel();
        $session = session();
        $ma_truong = $session->get('ma_truong');
        log_message('debug', 'getKhoa: Session ma_truong: ' . var_export($ma_truong, true));

        if ($ma_truong) {
            $data = $model->where('matruong', $ma_truong)
                          ->where('id', $id)
                          ->first();
        } else {
            $data = $model->find($id);
        }
        log_message('debug', 'getKhoa: Query result: ' . var_export($data, true));

        if (!$data) {
            log_message('debug', 'getKhoa: Returning 404 Not Found for ID ' . var_export($id, true));
            return $this->failNotFound('Không tìm thấy khoa với ID ' . $id);
        }
        return $this->respond($data);
    }

    public function createKhoa()
    {
        $model = new m_KhoaModel();
        $data = $this->request->getJSON(true);
        $session = session();
        $ma_truong = $session->get('ma_truong');

        $rules = [
            'makhoa' => 'required|is_unique[khoa.makhoa]',
            'ten_khoa' => 'required',
            'magv' => 'permit_empty|is_unique[khoa.magv]', 
        ];

        if ($ma_truong) {
            if (isset($data['matruong']) && $data['matruong'] !== $ma_truong) {
                return $this->failForbidden('Mã trường của khoa không khớp với trường của bạn.');
            }
            $data['matruong'] = $ma_truong; 
        } else {
            $rules['matruong'] = 'required';
        }

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        $id = $model->insert($data);
        $data['id'] = $id;
        return $this->respondCreated($data);
    }

    public function updateKhoa($id = null)
    {
        $model = new m_KhoaModel();
        $data = $this->request->getJSON(true);
        $session = session();
        $ma_truong = $session->get('ma_truong');

        $rules = [
            'ten_khoa' => 'required',
            'magv' => "permit_empty|is_unique[khoa.magv,id,{$id}]",
        ];
        if (!empty($data['makhoa'])) {
            $rules['makhoa'] = "is_unique[khoa.makhoa,id,{$id}]";
        }
        if ($ma_truong) {
            $rules['matruong'] = 'required';
        } else {
            $rules['matruong'] = 'permit_empty';
        }

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $existingKhoa = $model->find($id);
        if (!$existingKhoa) {
            return $this->failNotFound('Không tìm thấy khoa với ID ' . $id);
        }

        if ($ma_truong) {
            if ($existingKhoa['matruong'] !== $ma_truong) {
                return $this->failForbidden('Bạn không có quyền cập nhật khoa này vì khoa không thuộc trường của bạn.');
            }
            if (isset($data['matruong']) && $data['matruong'] !== $ma_truong) {
                return $this->failForbidden('Mã trường mới không khớp với trường của bạn.');
            }
            $data['matruong'] = $ma_truong;
        }

        $model->update($id, $data);
        return $this->respond($data);
    }

    public function deleteKhoa($id = null)
    {
        $model = new m_KhoaModel();
        
        $session = session();
        $ma_truong = $session->get('ma_truong');
        $khoaToDelete = null;

        if ($ma_truong) {
            $khoaToDelete = $model->where('id', $id)
                                  ->where('matruong', $ma_truong)
                                  ->first();
        } else {
            $khoaToDelete = $model->find($id);
        }

        if (!$khoaToDelete) {
            return $this->failNotFound('Không tìm thấy khoa với ID ' . $id);
        }

        $model->delete($id);
        return $this->respondDeleted(['id' => $id]);
    }

    //** Lop (Class) CRUD **//
    public function listLop()
    {
        $model = new m_LopModel();
        $session = session();
        $ma_truong = $session->get('ma_truong');

        if ($ma_truong) {
            $data = $model->where('ma_truong', $ma_truong)
                          ->findAll();
        } else {
            $data = $model->findAll();
        }
        return $this->respond($data);
    }
    
    public function getLop($id = null)
    {
        log_message('debug', 'Entering getLop. Received ID: ' . var_export($id, true));
        $model = new m_LopModel();
        $session = session();
        $ma_truong = $session->get('ma_truong');
        log_message('debug', 'getLop: Session ma_truong: ' . var_export($ma_truong, true));

        if ($ma_truong) {
            $data = $model->where('ma_truong', $ma_truong)
                          ->find($id);
        } else {
            $data = $model->find($id);
        }
        log_message('debug', 'getLop: Query result: ' . var_export($data, true));

        if (!$data) {
            log_message('debug', 'getLop: Returning 404 Not Found for ID ' . var_export($id, true));
            return $this->failNotFound('Không tìm thấy lớp với ID ' . $id);
        }
        return $this->respond($data);
    }

    public function createLop()
    {
        $model = new m_LopModel();
        $data = $this->request->getJSON(true);
        $rules = [
            'malop' => 'required|is_unique[lop.malop]',
            'ten_lop' => 'required',
            'magv' => 'permit_empty',
            'makhoa' => 'required', // makhoa is now required and validated below
            'ngay_bat_dau' => 'permit_empty|valid_date',
            'ngay_ket_thuc' => 'permit_empty|valid_date',
            'trang_thai' => 'required|in_list[chua_bat_dau,dang_hoc,da_ket_thuc]',
        ];
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        if (isset($data['ngay_bat_dau']) && isset($data['ngay_ket_thuc']) && strtotime($data['ngay_ket_thuc']) < strtotime($data['ngay_bat_dau'])) {
            return $this->failValidationErrors(['ngay_ket_thuc' => 'Ngày kết thúc phải lớn hơn hoặc bằng Ngày bắt đầu.']);
        }

        // Only admin can reach here due to AdminAuthFilter.
        // Admins manage all schools, so no school-based authorization check needed here.
        // We only enforce data consistency.

        $khoaModel = new m_KhoaModel();
        $khoa = $khoaModel->where('makhoa', $data['makhoa'])->first();

        if (!$khoa) {
            return $this->failNotFound('Mã khoa không tồn tại.');
        }

        // For admins, set ma_truong from the selected khoa
        $data['ma_truong'] = $khoa['matruong'];

        if (!empty($data['magv'])) {
            $giaoVienModel = new m_GiaoVienModel();
            $giaovien = $giaoVienModel->join('khoa', 'khoa.makhoa = giao_vien.makhoa', 'left')->where('giao_vien.magv', $data['magv'])->select('giao_vien.*, khoa.matruong as gv_matruong')->first();
            if(!$giaovien) { return $this->failNotFound('Không tìm thấy giáo viên.'); }
            
            // Teacher must belong to the same school as the class
            if (!isset($giaovien['gv_matruong']) || $giaovien['gv_matruong'] !== $data['ma_truong']) {
                 return $this->failForbidden('Giáo viên chủ nhiệm phải thuộc cùng trường với lớp học.');
            }
        }
        

        $id = $model->insert($data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        $data['id'] = $id;
        return $this->respondCreated($data);
    }
    
        public function updateLop($id = null)
        {
            $model = new m_LopModel();
            $data = $this->request->getJSON(true);
            $rules = [
                'ten_lop' => 'required',
                'magv' => 'permit_empty',
                'makhoa' => 'required', 
                'ngay_bat_dau' => 'permit_empty|valid_date',
                'ngay_ket_thuc' => 'permit_empty|valid_date',
                'trang_thai' => 'required|in_list[chua_bat_dau,dang_hoc,da_ket_thuc]',
            ];
            if (!empty($data['malop'])) {
                $rules['malop'] = "is_unique[lop.malop,id,{$id}]";
            }
            if (!$this->validate($rules)) {
                return $this->fail($this->validator->getErrors());
            }
            if (isset($data['ngay_bat_dau']) && isset($data['ngay_ket_thuc']) && strtotime($data['ngay_ket_thuc']) < strtotime($data['ngay_bat_dau'])) {
                return $this->failValidationErrors(['ngay_ket_thuc' => 'Ngày kết thúc phải lớn hơn hoặc bằng Ngày bắt đầu.']);
            }
    
            // Only admin can reach here due to AdminAuthFilter.
            // Admins manage all schools, so no school-based authorization check needed here.
            // We only enforce data consistency.
    
            $existingLop = $model->find($id);
            if (!$existingLop) {
                return $this->failNotFound('Không tìm thấy lớp với ID ' . $id);
            }
    
            $khoaModel = new m_KhoaModel();
            $khoa = $khoaModel->where('makhoa', $data['makhoa'])->first();
            if (!$khoa) {
                return $this->failNotFound('Mã khoa không tồn tại.');
            }
    
            // Ensure the lop's school is updated according to the new faculty
            $data['ma_truong'] = $khoa['matruong'];
    
            // Check teacher consistency
            if (!empty($data['magv'])) {
                $giaoVienModel = new m_GiaoVienModel();
                $giaoVien = $giaoVienModel->select('giao_vien.id, khoa.matruong')
                                         ->join('khoa', 'khoa.makhoa = giao_vien.makhoa', 'left')
                                         ->where('giao_vien.magv', $data['magv'])
                                         ->first();
                if (!$giaoVien) {
                    return $this->failNotFound('Giáo viên chủ nhiệm không tồn tại.');
                }
                // Teacher must belong to the same school as the class
                if (!isset($giaoVien['matruong']) || $giaoVien['matruong'] !== $data['ma_truong']) {
                    return $this->failForbidden('Giáo viên chủ nhiệm phải thuộc cùng trường với khoa của lớp.');
                }
            }
            
            $model->update($id, $data);
            if ($model->errors()) {
                return $this->fail($model->errors());
            }
            return $this->respond($data);
        }
    public function deleteLop($id = null)
    {
        $model = new m_LopModel();
        
        $session = session();
        $ma_truong = $session->get('ma_truong');
        $lopToDelete = null;

        if ($ma_truong) {
            $lopToDelete = $model->where('id', $id)
                                 ->where('ma_truong', $ma_truong)
                                 ->first();
        } else {
            $lopToDelete = $model->find($id);
        }

        if (!$lopToDelete) {
            return $this->failNotFound('Không tìm thấy lớp với ID ' . $id);
        }

        $model->delete($id);
        return $this->respondDeleted(['id' => $id]);
    }

    //** LopHoc (Class Enrollment) CRUD **//
    public function listLopHoc()
    {
        $model = new m_LopHocModel();
        $session = session();
        $ma_truong = $session->get('ma_truong');

        if ($ma_truong) {
            $data = $model->select('lop_hoc.*')
                          ->join('lop', 'lop.malop = lop_hoc.malop', 'left')
                          ->join('khoa', 'khoa.makhoa = lop.makhoa', 'left')
                          ->where('khoa.matruong', $ma_truong)
                          ->findAll();
        } else {
            $data = $model->findAll();
        }
        return $this->respond($data);
    }

    public function getLopHoc($id = null)
    {
        $model = new m_LopHocModel();
        $session = session();
        $ma_truong = $session->get('ma_truong');

        if ($ma_truong) {
            $data = $model->select('lop_hoc.*')
                          ->join('lop', 'lop.malop = lop_hoc.malop')
                          ->join('khoa', 'khoa.makhoa = lop.makhoa')
                          ->where('khoa.matruong', $ma_truong)
                          ->where('lop_hoc.id', $id)
                          ->first();
        } else {
            $data = $model->find($id);
        }

        if (!$data) {
            return $this->failNotFound('Không tìm thấy bản ghi tuyển sinh với ID ' . $id);
        }
        return $this->respond($data);
    }

    public function createLopHoc()
    {
        $model = new m_LopHocModel();
        $data = $this->request->getJSON(true);
        $rules = [
            'mahs' => 'required',
            'malop' => 'required',
            'trang_thai' => 'required|in_list[chua_bat_dau,dang_hoc,da_ket_thuc]',
            'ngay_bat_dau' => 'permit_empty|valid_date',
            'ngay_ket_thuc' => 'permit_empty|valid_date',
        ];
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        if (isset($data['ngay_bat_dau']) && isset($data['ngay_ket_thuc']) && strtotime($data['ngay_ket_thuc']) < strtotime($data['ngay_bat_dau'])) {
            return $this->failValidationErrors(['ngay_ket_thuc' => 'Ngày kết thúc phải lớn hơn hoặc bằng Ngày bắt đầu.']);
        }

        $session = session();
        $ma_truong = $session->get('ma_truong');

        $hocSinhModel = new m_HocSinhModel();
        $student = $hocSinhModel->where('mahs', $data['mahs'])->first();
        if (!$student) {
            return $this->failNotFound('Không tìm thấy học sinh với mã ' . $data['mahs']);
        }

        $lopModel = new m_LopModel();
        $lop = $lopModel->where('malop', $data['malop'])->first();
        if (!$lop) {
            return $this->failNotFound('Không tìm thấy lớp với mã ' . $data['malop']);
        }

        if ($ma_truong) { // BGH user check
            if ($student['ma_truong'] !== $ma_truong) {
                return $this->failForbidden('Học sinh không thuộc trường của bạn.');
            }
            if ($lop['ma_truong'] !== $ma_truong) {
                return $this->failForbidden('Lớp không thuộc trường của bạn.');
            }
        } else { // Admin user check
            if ($student['ma_truong'] !== $lop['ma_truong']) {
                return $this->failForbidden('Học sinh và lớp phải thuộc cùng một trường.');
            }
        }

        $id = $model->insert($data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        $data['id'] = $id;
        return $this->respondCreated($data);
    }

    public function updateLopHoc($id = null)
    {
        $model = new m_LopHocModel();
        $data = $this->request->getJSON(true);
        $rules = [
            'mahs' => 'required',
            'malop' => 'required',
            'trang_thai' => 'required|in_list[chua_bat_dau,dang_hoc,da_ket_thuc]',
            'ngay_bat_dau' => 'permit_empty|valid_date',
            'ngay_ket_thuc' => 'permit_empty|valid_date',
        ];
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        if (isset($data['ngay_bat_dau']) && isset($data['ngay_ket_thuc']) && strtotime($data['ngay_ket_thuc']) < strtotime($data['ngay_bat_dau'])) {
            return $this->failValidationErrors(['ngay_ket_thuc' => 'Ngày kết thúc phải lớn hơn hoặc bằng Ngày bắt đầu.']);
        }

        $session = session();
        $ma_truong = $session->get('ma_truong');

        $existingLopHoc = $model->find($id);
        if (!$existingLopHoc) {
            return $this->failNotFound('Không tìm thấy bản ghi tuyển sinh với ID ' . $id);
        }

        if ($ma_truong) {
            $lopHocInSchool = $model->select('lop_hoc.id')
                                   ->join('lop', 'lop.malop = lop_hoc.malop')
                                   ->join('khoa', 'khoa.makhoa = lop.makhoa')
                                   ->where('khoa.matruong', $ma_truong)
                                   ->where('lop_hoc.id', $id)
                                   ->first();
            if (!$lopHocInSchool) {
                return $this->failForbidden('Bạn không có quyền cập nhật bản ghi tuyển sinh này vì nó không thuộc trường của bạn.');
            }

            if (isset($data['mahs']) && $data['mahs'] !== $existingLopHoc['mahs']) {
                $hocSinhModel = new m_HocSinhModel();
                $student = $hocSinhModel->where('mahs', $data['mahs'])
                                       ->where('ma_truong', $ma_truong)
                                       ->first();
                if (!$student) {
                    return $this->failNotFound('Không tìm thấy học sinh với mã ' . $data['mahs'] . ' hoặc học sinh không thuộc trường của bạn.');
                }
            }
            if (isset($data['malop']) && $data['malop'] !== $existingLopHoc['malop']) {
                $lopModel = new m_LopModel();
                $lop = $lopModel->select('lop.id')
                                ->join('khoa', 'khoa.makhoa = lop.makhoa')
                                ->where('lop.malop', $data['malop'])
                                ->where('khoa.matruong', $ma_truong)
                                ->first();
                if (!$lop) {
                    return $this->failNotFound('Không tìm thấy lớp với mã ' . $data['malop'] . ' hoặc lớp không thuộc trường của bạn.');
                }
            }
        }

        $model->update($id, $data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        return $this->respond($data);
    }

    public function deleteLopHoc($id = null)
    {
        $model = new m_LopHocModel();
        
        $session = session();
        $ma_truong = $session->get('ma_truong');
        $lopHocToDelete = null;

        if ($ma_truong) {
            $lopHocToDelete = $model->select('lop_hoc.id')
                                   ->join('lop', 'lop.malop = lop_hoc.malop')
                                   ->join('khoa', 'khoa.makhoa = lop.makhoa')
                                   ->where('khoa.matruong', $ma_truong)
                                   ->where('lop_hoc.id', $id)
                                   ->first();
        } else {
            $lopHocToDelete = $model->find($id);
        }

        if (!$lopHocToDelete) {
            return $this->failNotFound('Không tìm thấy bản ghi tuyển sinh với ID ' . $id);
        }
        
        $model->delete($id);
        return $this->respondDeleted(['id' => $id]);
    }



    //** MonHoc (Subject) CRUD **//
    public function listMonHoc()
    {
        $model = new m_MonHocModel();
        $session = session();
        $ma_truong = $session->get('ma_truong');

        if ($ma_truong) {
            $data = $model->where('matruong', $ma_truong)->findAll();
        } else {
            $data = $model->findAll();
        }
        foreach ($data as &$item) {
            if (isset($item['diem_cau_truc']) && is_string($item['diem_cau_truc'])) {
                $decoded = json_decode($item['diem_cau_truc'], true);
                $item['diem_cau_truc'] = is_array($decoded) ? $decoded : $item['diem_cau_truc'];
            }
        }
        return $this->respond($data);
    }

    public function getMonHoc($id = null)
    {
        $model = new m_MonHocModel();
        $session = session();
        $ma_truong = $session->get('ma_truong');

        if ($ma_truong) {
            $data = $model->where('matruong', $ma_truong)
                          ->where('id', $id)
                          ->first();
        } else {
            $data = $model->find($id);
        }

        if (!$data) {
            return $this->failNotFound('Không tìm thấy môn học với ID ' . $id);
        }
        if (isset($data['diem_cau_truc']) && is_string($data['diem_cau_truc'])) {
            $decoded = json_decode($data['diem_cau_truc'], true);
            $data['diem_cau_truc'] = is_array($decoded) ? $decoded : $data['diem_cau_truc'];
        }
        return $this->respond($data);
    }
    
    public function createMonHoc()
    {
        $model = new m_MonHocModel();
        $data = $this->request->getJSON(true);
        $session = session();
        $ma_truong = $session->get('ma_truong');

        if (isset($data['diem_cau_truc']) && is_array($data['diem_cau_truuc'])) {
            $data['diem_cau_truc'] = json_encode($data['diem_cau_truuc']);
        }
        
        $rules = [
            'mamon' => 'required|is_unique[mon_hoc.mamon]',
            'ten_mon' => 'required',
            'so_tin_chi' => 'required|numeric',
        ];

        if ($ma_truong) {
            if (isset($data['matruong']) && $data['matruong'] !== $ma_truong) {
                return $this->failForbidden('Mã trường của môn học không khớp với trường của bạn.');
            }
            $data['matruong'] = $ma_truong;
        } else {
            $rules['matruong'] = 'required';
        }

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $id = $model->insert($data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        $data['id'] = $id;
        return $this->respondCreated($data);
    }

    public function updateMonHoc($id = null)
    {
        $model = new m_MonHocModel();
        $data = $this->request->getJSON(true);
        $session = session();
        $ma_truong = $session->get('ma_truong');

        if (isset($data['diem_cau_truc']) && is_array($data['diem_cau_truc'])) {
            $data['diem_cau_truc'] = json_encode($data['diem_cau_truc']);
        }

        $rules = [
            'mamon' => "is_unique[mon_hoc.mamon,id,{$id}]",
            'ten_mon' => 'required',
            'so_tin_chi' => 'required|numeric',
        ];

        if ($ma_truong) {
            $rules['matruong'] = 'required';
        } else {
            $rules['matruong'] = 'permit_empty';
        }
        
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $existingMonHoc = $model->find($id);
        if (!$existingMonHoc) {
            return $this->failNotFound('Không tìm thấy môn học với ID ' . $id);
        }

        if ($ma_truong) {
            if ($existingMonHoc['matruong'] !== $ma_truong) {
                return $this->failForbidden('Bạn không có quyền cập nhật môn học này vì môn học không thuộc trường của bạn.');
            }
            if (isset($data['matruong']) && $data['matruong'] !== $ma_truong) {
                return $this->failForbidden('Mã trường mới không khớp với trường của bạn.');
            }
            $data['matruong'] = $ma_truong;
        }

        $model->update($id, $data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        return $this->respond($data);
    }

    public function deleteMonHoc($id = null)
    {
        $model = new m_MonHocModel();
        
        $session = session();
        $ma_truong = $session->get('ma_truong');
        $monHocToDelete = null;

        if ($ma_truong) {
            $monHocToDelete = $model->where('id', $id)
                                    ->where('matruong', $ma_truong)
                                    ->first();
        } else {
            $monHocToDelete = $model->find($id);
        }

        if (!$monHocToDelete) {
            return $this->failNotFound('Không tìm thấy môn học với ID ' . $id);
        }

        $model->delete($id);
        return $this->respondDeleted(['id' => $id]);
    }

    //** DayHoc (Teaching Assignment) CRUD **//
    public function listDayHoc()
    {
        $model = new m_PhanCongModel();
        $builder = $model->select('phan_cong.id, phan_cong.magv, phan_cong.trang_thai, day_hoc.id as day_hoc_id, day_hoc.mamon, day_hoc.malop, day_hoc.nam_hoc, day_hoc.hoc_ky, day_hoc.ngay_bat_dau, day_hoc.ngay_ket_thuc')
            ->join('day_hoc', 'day_hoc.id = phan_cong.day_hoc_id')
            ->join('lop', 'lop.malop = day_hoc.malop');

        $session = session();
        $ma_truong = $session->get('ma_truong');
        if ($ma_truong) {
            $builder->where('lop.ma_truong', $ma_truong);
        }

        $data = $builder->findAll();
        return $this->respond($data);
    }

    public function getDayHoc($id = null)
    {
        $model = new m_PhanCongModel();

        $builder = $model->select('phan_cong.id, phan_cong.magv, phan_cong.day_hoc_id, day_hoc.mamon, day_hoc.malop, day_hoc.nam_hoc, day_hoc.hoc_ky, day_hoc.ngay_bat_dau, day_hoc.ngay_ket_thuc, lop.ma_truong')
            ->join('day_hoc', 'day_hoc.id = phan_cong.day_hoc_id')
            ->join('lop', 'lop.malop = day_hoc.malop')
            ->where('phan_cong.id', $id);
        
        $data = $builder->first();

        if (!$data) {
            return $this->failNotFound('Không tìm thấy phân công với ID ' . $id);
        }

        $session = session();
        $ma_truong = $session->get('ma_truong');
        if ($ma_truong && $data['ma_truong'] !== $ma_truong) {
            return $this->failForbidden('Bạn không có quyền xem phân công này.');
        }

        unset($data['ma_truong']);
        return $this->respond($data);
    }

    public function createDayHoc()
    {
        $db = \Config\Database::connect();
        $dayHocModel = new m_DayHocModel();
        $phanCongModel = new m_PhanCongModel();

        $data = $this->request->getJSON(true);

        $rules = [
            'magv' => 'required',
            'mamon' => 'required',
            'malop' => 'required',
            'nam_hoc' => 'required|numeric',
            'hoc_ky' => 'required|numeric',
            'ngay_bat_dau' => 'required|valid_date',
            'ngay_ket_thuc' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        if (strtotime($data['ngay_ket_thuc']) < strtotime($data['ngay_bat_dau'])) {
            return $this->failValidationErrors(['ngay_ket_thuc' => 'Ngày kết thúc phải lớn hơn hoặc bằng Ngày bắt đầu.']);
        }
        
        $session = session();
        $ma_truong_session = $session->get('ma_truong');

        $lopModel = new m_LopModel();
        $lop = $lopModel->where('malop', $data['malop'])->first();
        if(!$lop) { return $this->failNotFound('Không tìm thấy lớp.'); }

        $monHocModel = new m_MonHocModel();
        $monhoc = $monHocModel->where('mamon', $data['mamon'])->first();
        if(!$monhoc) { return $this->failNotFound('Không tìm thấy môn học.'); }

        $giaoVienModel = new m_GiaoVienModel();
        $giaovien = $giaoVienModel->join('khoa', 'khoa.makhoa = giao_vien.makhoa', 'left')->where('giao_vien.magv', $data['magv'])->select('giao_vien.*, khoa.matruong as gv_matruong')->first();
        if(!$giaovien) { return $this->failNotFound('Không tìm thấy giáo viên.'); }

        $lop_ma_truong = $lop['ma_truong'];
        $monhoc_ma_truong = $monhoc['matruong'];
        $gv_ma_truong = $giaovien['gv_matruong'];

        if ($ma_truong_session) { // BGH user
             if ($lop_ma_truong !== $ma_truong_session || $monhoc_ma_truong !== $ma_truong_session || $gv_ma_truong !== $ma_truong_session) {
                return $this->failForbidden('Lớp, môn học, và giáo viên phải thuộc trường của bạn.');
             }
        } else { // Admin user
             if (!($lop_ma_truong === $monhoc_ma_truong && $lop_ma_truong === $gv_ma_truong)) {
                 return $this->failForbidden('Lớp, môn học, và giáo viên phải thuộc cùng một trường.');
             }
        }

        $db->transStart();

        $dayHocData = [
            'mamon' => $data['mamon'],
            'malop' => $data['malop'],
            'nam_hoc' => $data['nam_hoc'],
            'hoc_ky' => $data['hoc_ky'],
            'ngay_bat_dau' => $data['ngay_bat_dau'],
            'ngay_ket_thuc' => $data['ngay_ket_thuc'],
        ];

        $dayHocId = $dayHocModel->insert($dayHocData);

        if ($dayHocModel->errors()) {
            $db->transRollback();
            return $this->fail($dayHocModel->errors());
        }

        $phanCongData = [
            'magv' => $data['magv'],
            'day_hoc_id' => $dayHocId,
            'trang_thai' => 'dangtienhanh',
        ];

        $phanCongId = $phanCongModel->insert($phanCongData);

        if ($phanCongModel->errors()) {
            $db->transRollback();
            return $this->fail($phanCongModel->errors());
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->fail('Transaction failed');
        }

        $data['id'] = $phanCongId;
        return $this->respondCreated($data, 'Phân công đã được tạo.');
    }

    public function updateDayHoc($id = null)
    {
        $db = \Config\Database::connect();
        $dayHocModel = new m_DayHocModel();
        $phanCongModel = new m_PhanCongModel();

        $data = $this->request->getJSON(true);

        $rules = [
            'magv' => 'required',
            'mamon' => 'required',
            'malop' => 'required',
            'nam_hoc' => 'required|numeric',
            'hoc_ky' => 'required|numeric',
            'ngay_bat_dau' => 'required|valid_date',
            'ngay_ket_thuc' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        if (strtotime($data['ngay_ket_thuc']) < strtotime($data['ngay_bat_dau'])) {
            return $this->failValidationErrors(['ngay_ket_thuc' => 'Ngày kết thúc phải lớn hơn hoặc bằng Ngày bắt đầu.']);
        }

        $phanCong = $phanCongModel->find($id);
        if (!$phanCong) {
            return $this->failNotFound('Không tìm thấy phân công với ID ' . $id);
        }

        $session = session();
        $ma_truong_session = $session->get('ma_truong');
        
        $originalDayHoc = $dayHocModel->find($phanCong['day_hoc_id']);
        if ($originalDayHoc) {
            $originalLop = (new m_LopModel())->where('malop', $originalDayHoc['malop'])->first();
            if ($ma_truong_session && (!$originalLop || $originalLop['ma_truong'] !== $ma_truong_session)) {
                return $this->failForbidden('Bạn không có quyền sửa phân công này.');
            }
        }

        $lopModel = new m_LopModel();
        $lop = $lopModel->where('malop', $data['malop'])->first();
        if(!$lop) { return $this->failNotFound('Không tìm thấy lớp.'); }

        $monHocModel = new m_MonHocModel();
        $monhoc = $monHocModel->where('mamon', $data['mamon'])->first();
        if(!$monhoc) { return $this->failNotFound('Không tìm thấy môn học.'); }

        $giaoVienModel = new m_GiaoVienModel();
        $giaovien = $giaoVienModel->join('khoa', 'khoa.makhoa = giao_vien.makhoa', 'left')->where('giao_vien.magv', $data['magv'])->select('giao_vien.*, khoa.matruong as gv_matruong')->first();
        if(!$giaovien) { return $this->failNotFound('Không tìm thấy giáo viên.'); }

        $lop_ma_truong = $lop['ma_truong'];
        $monhoc_ma_truong = $monhoc['matruong'];
        $gv_ma_truong = $giaovien['gv_matruong'];

        if ($ma_truong_session) { // BGH user
             if ($lop_ma_truong !== $ma_truong_session || $monhoc_ma_truong !== $ma_truong_session || $gv_ma_truong !== $ma_truong_session) {
                return $this->failForbidden('Lớp, môn học, và giáo viên phải thuộc trường của bạn.');
             }
        } else { // Admin user
             if (!($lop_ma_truong === $monhoc_ma_truong && $lop_ma_truong === $gv_ma_truong)) {
                 return $this->failForbidden('Lớp, môn học, và giáo viên phải thuộc cùng một trường.');
             }
        }

        $db->transStart();

        // Update day_hoc table
        $dayHocData = [
            'mamon' => $data['mamon'],
            'malop' => $data['malop'],
            'nam_hoc' => $data['nam_hoc'],
            'hoc_ky' => $data['hoc_ky'],
            'ngay_bat_dau' => $data['ngay_bat_dau'],
            'ngay_ket_thuc' => $data['ngay_ket_thuc'],
        ];
        $dayHocModel->update($phanCong['day_hoc_id'], $dayHocData);

        if ($dayHocModel->errors()) {
            $db->transRollback();
            return $this->fail($dayHocModel->errors());
        }

        // Update phan_cong table
        $phanCongData = [
            'magv' => $data['magv'],
        ];
        $phanCongModel->update($id, $phanCongData);

        if ($phanCongModel->errors()) {
            $db->transRollback();
            return $this->fail($phanCongModel->errors());
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->fail('Transaction failed');
        }

        return $this->respond($data, 200, 'Phân công đã được cập nhật.');
    }

    public function deleteDayHoc($id = null)
    {
        $db = \Config\Database::connect();
        $dayHocModel = new m_DayHocModel();
        $phanCongModel = new m_PhanCongModel();

        $phanCong = $phanCongModel->find($id);
        if (!$phanCong) {
            return $this->failNotFound('Không tìm thấy phân công với ID ' . $id);
        }

        $session = session();
        $ma_truong_session = $session->get('ma_truong');
        if ($ma_truong_session) {
            $dayHoc = $dayHocModel->find($phanCong['day_hoc_id']);
            if ($dayHoc) {
                $lop = (new m_LopModel())->where('malop', $dayHoc['malop'])->first();
                if (!$lop || $lop['ma_truong'] !== $ma_truong_session) {
                    return $this->failForbidden('Bạn không có quyền xóa phân công này.');
                }
            }
        }

        $db->transStart();

        $phanCongModel->delete($id);
        if ($phanCongModel->errors()) {
            $db->transRollback();
            return $this->fail($phanCongModel->errors());
        }
        
        $otherPhanCong = $phanCongModel->where('day_hoc_id', $phanCong['day_hoc_id'])->findAll();
        if (empty($otherPhanCong)) {
            $dayHocModel->delete($phanCong['day_hoc_id']);
            if ($dayHocModel->errors()) {
                $db->transRollback();
                return $this->fail($dayHocModel->errors());
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->fail('Transaction failed');
        }

        return $this->respondDeleted(['id' => $id], 'Phân công đã được xóa.');
    }

    //** PhuHuynh (Parent) CRUD **//
    public function listPhuHuynh()
    {
        $model = new m_PhuHuynhModel();
        $data = $model->findAll();
        return $this->respond($data);
    }

    public function getPhuHuynh($id = null)
    {
        $model = new m_PhuHuynhModel();
        $data = $model->find($id);
        if (!$data) {
            return $this->failNotFound('Không tìm thấy phụ huynh với ID ' . $id);
        }
        return $this->respond($data);
    }

    public function createPhuHuynh()
    {
        $model = new m_PhuHuynhModel();
        $data = $this->request->getJSON(true);
        $rules = [
            'maphuhuynh' => 'required|is_unique[phu_huynh.maphuhuynh]',
            'ho' => 'required',
            'ten' => 'required',
            'mahs' => 'required',
            'email' => 'permit_empty|valid_email|is_unique[phu_huynh.email]',
        ];
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        $id = $model->insert($data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        $data['id'] = $id;
        return $this->respondCreated($data);
    }

    public function updatePhuHuynh($id = null)
    {
        $model = new m_PhuHuynhModel();
        $data = $this->request->getJSON(true);
        $rules = [
            'ho' => 'required',
            'ten' => 'required',
            'mahs' => 'required',
            'email' => "permit_empty|valid_email|is_unique[phu_huynh.email,id,{$id}]",
        ];
        if (!empty($data['maphuhuynh'])) {
            $rules['maphuhuynh'] = "is_unique[phu_huynh.maphuhuynh,id,{$id}]";
        }
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        $model->update($id, $data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        return $this->respond($data);
    }

    public function deletePhuHuynh($id = null)
    {
        $model = new m_PhuHuynhModel();
        if (!$model->find($id)) {
            return $this->failNotFound('Không tìm thấy phụ huynh với ID ' . $id);
        }
        $model->delete($id);
        return $this->respondDeleted(['id' => $id]);
    }

    //** Truong (School) CRUD **//
    public function listTruong()
    {
        $model = new m_TruongModel();
        $data = $model->findAll();
        return $this->respond($data);
    }

    public function getTruong($id = null)
    {
        $model = new m_TruongModel();
        $data = $model->find($id);
        if (!$data) {
            return $this->failNotFound('Không tìm thấy trường với ID ' . $id);
        }
        return $this->respond($data);
    }

    public function createTruong()
    {
        $model = new m_TruongModel();
        $data = $this->request->getJSON(true);
        $rules = [
            'ma' => 'required|is_unique[truong.ma]',
            'ten' => 'required',
        ];
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        $id = $model->insert($data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        $data['id'] = $id;
        return $this->respondCreated($data);
    }

    public function updateTruong($id = null)
    {
        $model = new m_TruongModel();
        $data = $this->request->getJSON(true);
        $rules = [
            'ten' => 'required',
        ];
        if (!empty($data['ma'])) {
            $rules['ma'] = "is_unique[truong.ma,id,{$id}]";
        }
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        $model->update($id, $data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        return $this->respond($data);
    }

    public function deleteTruong($id = null)
    {
        $model = new m_TruongModel();
        if (!$model->find($id)) {
            return $this->failNotFound('Không tìm thấy trường với ID ' . $id);
        }
        $model->delete($id);
        return $this->respondDeleted(['id' => $id]);
    }

    //** NguoiDung (User) CRUD **//
    public function listNguoiDung()
    {
        $model = new m_NguoiDungModel();
        $data = $model->findAll();
        return $this->respond($data);
    }

    public function getNguoiDung($id = null)
    {
        $model = new m_NguoiDungModel();
        $data = $model->find($id);
        if (!$data) {
            return $this->failNotFound('Không tìm thấy người dùng với ID ' . $id);
        }
        return $this->respond($data);
    }

    public function createNguoiDung()
    {
        $model = new m_NguoiDungModel();
        $data = $this->request->getJSON(true);
        $rules = [
            'ten_dang_nhap' => 'required|is_unique[nguoi_dung.ten_dang_nhap]',
            'mat_khau_hash' => 'required',
            'vai_tro' => 'required',
        ];
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        $data['mat_khau_hash'] = password_hash($data['mat_khau_hash'], PASSWORD_DEFAULT);
        $id = $model->insert($data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        $data['id'] = $id;
        unset($data['mat_khau_hash']);
        return $this->respondCreated($data);
    }

    public function updateNguoiDung($id = null)
    {
        $model = new m_NguoiDungModel();
        $data = $this->request->getJSON(true);
        $rules = [
            'vai_tro' => 'required',
        ];
        if (!empty($data['ten_dang_nhap'])) {
            $rules['ten_dang_nhap'] = "is_unique[nguoi_dung.ten_dang_nhap,id,{$id}]";
        }
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        if (!empty($data['mat_khau_hash'])) {
            $data['mat_khau_hash'] = password_hash($data['mat_khau_hash'], PASSWORD_DEFAULT);
        } else {
            unset($data['mat_khau_hash']);
        }
        $model->update($id, $data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        unset($data['mat_khau_hash']);
        return $this->respond($data);
    }

    public function deleteNguoiDung($id = null)
    {
        $model = new m_NguoiDungModel();
        if (!$model->find($id)) {
            return $this->failNotFound('Không tìm thấy người dùng với ID ' . $id);
        }
        $model->delete($id);
        return $this->respondDeleted(['id' => $id]);
    }

    //** Diem (Grade) CRUD **//
    public function listDiem()
    {
        $model = new m_DiemModel();
        $data = $model->findAll();
        foreach ($data as &$item) {
            if (isset($item['diem_chi_tiet']) && is_string($item['diem_chi_tiet'])) {
                $item['diem_chi_tiet'] = json_decode($item['diem_chi_tiet'], true);
            }
        }
        return $this->respond($data);
    }

    public function getDiem($id = null)
    {
        $model = new m_DiemModel();
        $data = $model->find($id);
        if (!$data) {
            return $this->failNotFound('Không tìm thấy điểm với ID ' . $id);
        }
        if (isset($data['diem_chi_tiet']) && is_string($data['diem_chi_tiet'])) {
            $data['diem_chi_tiet'] = json_decode($data['diem_chi_tiet'], true);
        }
        return $this->respond($data);
    }

    public function createDiem()
    {
        $model = new m_DiemModel();
        $data = $this->request->getJSON(true);
        $rules = [
            'mahs' => 'required',
            'day_hoc_id' => 'required',
        ];
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        if (isset($data['diem_chi_tiet']) && is_array($data['diem_chi_tiet'])) {
            $data['diem_chi_tiet'] = json_encode($data['diem_chi_tiet']);
        }
        $id = $model->insert($data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        $data['id'] = $id;
        return $this->respondCreated($data);
    }

    public function updateDiem($id = null)
    {
        $model = new m_DiemModel();
        $data = $this->request->getJSON(true);
        $rules = [
            'mahs' => 'required',
            'day_hoc_id' => 'required',
        ];
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        if (isset($data['diem_chi_tiet']) && is_array($data['diem_chi_tiet'])) {
            $data['diem_chi_tiet'] = json_encode($data['diem_chi_tiet']);
        }
        $model->update($id, $data);
        if ($model->errors()) {
            return $this->fail($model->errors());
        }
        return $this->respond($data);
    }

    public function deleteDiem($id = null)
    {
        $model = new m_DiemModel();
        if (!$model->find($id)) {
            return $this->failNotFound('Không tìm thấy điểm với ID ' . $id);
        }
        $model->delete($id);
        return $this->respondDeleted(['id' => $id]);
    }
}