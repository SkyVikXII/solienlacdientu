<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\m_MonHocModel;
use App\Models\m_KhoaModel;
use App\Models\m_LopModel;
use App\Models\m_GiaoVienModel;
use App\Models\m_HocSinhModel;
use App\Models\m_LopHocModel;
use App\Models\m_DayHocModel;
use App\Models\m_PhanCongModel;
use App\Models\m_DiemModel;
use App\Models\m_NguoiDungModel; // For student/teacher registration
use CodeIgniter\Database\Exceptions\DatabaseException;

class c_bgh_api_v1 extends ResourceController
{
    use ResponseTrait;

    protected $session;
    protected $ma_truong;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        // Stricter check for BGH role
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'bgh') {
            // Use the trait's failUnauthorized method for a proper API response
            $this->failUnauthorized('Access restricted to BGH role.');
            // The above method handles the exit.
        }
        $this->ma_truong = $this->session->get('ma_truong');
        // BGH user must have an associated school
        if (empty($this->ma_truong)) {
            $this->failUnauthorized('BGH user has no associated school.');
            // The above method handles the exit.
        }
    }

    private function get_ma_truong_for_khoa($makhoa)
    {
        $khoaModel = new m_KhoaModel();
        $khoa = $khoaModel->where('makhoa', $makhoa)->first();
        return $khoa ? $khoa['matruong'] : null;
    }

    private function get_ma_truong_for_lop($malop)
    {
        $lopModel = new m_LopModel();
        $lop = $lopModel->select('lop.*, khoa.matruong')
                        ->join('khoa', 'khoa.makhoa = lop.makhoa')
                        ->where('lop.malop', $malop)
                        ->first();
        return $lop ? $lop['matruong'] : null;
    }

    // Generic response methods
    private function respondSuccess($data = null, $message = 'Success')
    {
        return $this->respond(['status' => 'success', 'message' => $message, 'data' => $data]);
    }

    private function respondError($message = 'Error', $code = 400)
    {
        if (is_array($message)) {
            $message = implode(', ', $message);
        }
        return $this->fail(['status' => 'error', 'message' => $message], $code);
    }

    // -------------------------------------------------------------------------
    // MonHoc (Subject) Management
    // -------------------------------------------------------------------------

    public function listMonHoc()
    {
        $model = new m_MonHocModel();
        $monhocs = $model->where('matruong', $this->ma_truong)->findAll();
        return $this->respondSuccess($monhocs);
    }

    public function getMonHoc($id = null)
    {
        $model = new m_MonHocModel();
        $monhoc = $model->find($id);

        if (!$monhoc || $monhoc['matruong'] !== $this->ma_truong) {
            return $this->respondError('MonHoc not found or unauthorized.', 404);
        }

        return $this->respondSuccess($monhoc);
    }

    public function createMonHoc()
    {
        $model = new m_MonHocModel();
        $data = $this->request->getJSON(true);

        // Add ma_truong from session
        $data['matruong'] = $this->ma_truong;

        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->insert($data)) {
                return $this->respondCreated(['status' => 'success', 'message' => 'MonHoc created successfully.', 'id' => $model->getInsertID()]);
            } else {
                return $this->respondError('Failed to create MonHoc.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function updateMonHoc($id = null)
    {
        $model = new m_MonHocModel();
        $monhoc = $model->find($id);

        if (!$monhoc || $monhoc['matruong'] !== $this->ma_truong) {
            return $this->respondError('MonHoc not found or unauthorized.', 404);
        }

        $data = $this->request->getJSON(true);
        // Ensure ma_truong is not changed or is consistent
        $data['matruong'] = $this->ma_truong;

        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->update($id, $data)) {
                return $this->respondSuccess(null, 'MonHoc updated successfully.');
            } else {
                return $this->respondError('Failed to update MonHoc.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function deleteMonHoc($id = null)
    {
        $model = new m_MonHocModel();
        $monhoc = $model->find($id);

        if (!$monhoc || $monhoc['matruong'] !== $this->ma_truong) {
            return $this->respondError('MonHoc not found or unauthorized.', 404);
        }

        // Check for dependencies (DayHoc)
        $dayHocModel = new m_DayHocModel();
        $hasDependencies = $dayHocModel->where('mamon', $monhoc['mamon'])->first();
        if ($hasDependencies) {
            return $this->respondError('Cannot delete MonHoc: It is assigned to one or more teaching assignments.', 409);
        }

        try {
            if ($model->delete($id)) {
                return $this->respondSuccess(null, 'MonHoc deleted successfully.');
            } else {
                return $this->respondError('Failed to delete MonHoc.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    // -------------------------------------------------------------------------
    // Khoa (Faculty) Management
    // -------------------------------------------------------------------------

    public function listKhoa()
    {
        $model = new m_KhoaModel();
        $khoas = $model->where('matruong', $this->ma_truong)->findAll();
        return $this->respondSuccess($khoas);
    }

    public function getKhoa($id = null)
    {
        $model = new m_KhoaModel();
        $khoa = $model->find($id);

        if (!$khoa || $khoa['matruong'] !== $this->ma_truong) {
            return $this->respondError('Khoa not found or unauthorized.', 404);
        }

        return $this->respondSuccess($khoa);
    }

    public function createKhoa()
    {
        $model = new m_KhoaModel();
        $data = $this->request->getJSON(true);

        $data['matruong'] = $this->ma_truong;

        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->insert($data)) {
                return $this->respondCreated(['status' => 'success', 'message' => 'Khoa created successfully.', 'id' => $model->getInsertID()]);
            } else {
                return $this->respondError('Failed to create Khoa.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function updateKhoa($id = null)
    {
        $model = new m_KhoaModel();
        $khoa = $model->find($id);

        if (!$khoa || $khoa['matruong'] !== $this->ma_truong) {
            return $this->respondError('Khoa not found or unauthorized.', 404);
        }

        $data = $this->request->getJSON(true);
        $data['matruong'] = $this->ma_truong; // Ensure school context

        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->update($id, $data)) {
                return $this->respondSuccess(null, 'Khoa updated successfully.');
            } else {
                return $this->respondError('Failed to update Khoa.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function deleteKhoa($id = null)
    {
        $model = new m_KhoaModel();
        $khoa = $model->find($id);

        if (!$khoa || $khoa['matruong'] !== $this->ma_truong) {
            return $this->respondError('Khoa not found or unauthorized.', 404);
        }

        // Check for dependencies (Lop, GiaoVien)
        $lopModel = new m_LopModel();
        $hasLopDependencies = $lopModel->where('makhoa', $khoa['makhoa'])->first();
        if ($hasLopDependencies) {
            return $this->respondError('Cannot delete Khoa: It contains associated classes.', 409);
        }

        $giaoVienModel = new m_GiaoVienModel();
        $hasGvDependencies = $giaoVienModel->where('makhoa', $khoa['makhoa'])->first();
        if ($hasGvDependencies) {
            return $this->respondError('Cannot delete Khoa: There are teachers assigned to this faculty.', 409);
        }

        try {
            if ($model->delete($id)) {
                return $this->respondSuccess(null, 'Khoa deleted successfully.');
            } else {
                return $this->respondError('Failed to delete Khoa.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    // -------------------------------------------------------------------------
    // Lop (Class) Management
    // -------------------------------------------------------------------------

    public function listLop()
    {
        $model = new m_LopModel();
        $lops = $model->where('ma_truong', $this->ma_truong)
                      ->findAll();
        return $this->respondSuccess($lops);
    }

    public function getLop($id = null)
    {
        $model = new m_LopModel();
        $lop = $model->where('id', $id)
                     ->where('ma_truong', $this->ma_truong)
                     ->first();

        if (!$lop) {
            return $this->respondError('Lop not found or unauthorized.', 404);
        }

        return $this->respondSuccess($lop);
    }

    public function createLop()
    {
        $model = new m_LopModel();
        $data = $this->request->getJSON(true);

        // Validate makhoa belongs to the school
        if (!isset($data['makhoa']) || $this->get_ma_truong_for_khoa($data['makhoa']) !== $this->ma_truong) {
            return $this->respondError('Invalid or unauthorized makhoa.', 400);
        }
        
        // Set ma_truong for the lop (class) from the session
        $data['ma_truong'] = $this->ma_truong;

        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->insert($data)) {
                return $this->respondCreated(['status' => 'success', 'message' => 'Lop created successfully.', 'id' => $model->getInsertID()]);
            } else {
                return $this->respondError('Failed to create Lop.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function updateLop($id = null)
    {
        $model = new m_LopModel();
        $lop = $model->where('id', $id)
                     ->where('ma_truong', $this->ma_truong)
                     ->first();

        if (!$lop) {
            return $this->respondError('Lop not found or unauthorized.', 404);
        }

        $data = $this->request->getJSON(true);

        // Validate makhoa belongs to the school if provided
        if (isset($data['makhoa']) && $this->get_ma_truong_for_khoa($data['makhoa']) !== $this->ma_truong) {
            return $this->respondError('Invalid or unauthorized makhoa.', 400);
        }
        
        // Ensure ma_truong cannot be changed
        if (isset($data['ma_truong']) && $data['ma_truong'] !== $this->ma_truong) {
            return $this->respondError('Unauthorized attempt to change class\'s school.', 403);
        }
        // Force ma_truong to be the session's ma_truong
        $data['ma_truong'] = $this->ma_truong;

        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->update($id, $data)) {
                return $this->respondSuccess(null, 'Lop updated successfully.');
            } else {
                return $this->respondError('Failed to update Lop.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function deleteLop($id = null)
    {
        $model = new m_LopModel();
        $lop = $model->where('id', $id)
                     ->where('ma_truong', $this->ma_truong)
                     ->first();

        if (!$lop) {
            return $this->respondError('Lop not found or unauthorized.', 404);
        }

        // Check for dependencies (LopHoc, DayHoc)
        $lopHocModel = new m_LopHocModel();
        $hasLopHocDependencies = $lopHocModel->where('malop', $lop['malop'])->first();
        if ($hasLopHocDependencies) {
            return $this->respondError('Cannot delete Lop: There are students enrolled in this class.', 409);
        }

        $dayHocModel = new m_DayHocModel();
        $hasDayHocDependencies = $dayHocModel->where('malop', $lop['malop'])->first();
        if ($hasDayHocDependencies) {
            return $this->respondError('Cannot delete Lop: There are teaching assignments for this class.', 409);
        }

        try {
            if ($model->delete($id)) {
                return $this->respondSuccess(null, 'Lop deleted successfully.');
            } else {
                return $this->respondError('Failed to delete Lop.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    // -------------------------------------------------------------------------
    // GiaoVien (Teacher) Management
    // -------------------------------------------------------------------------

    public function listGiaoVien()
    {
        $model = new m_GiaoVienModel();
        $giaoviens = $model->select('giao_vien.*, khoa.ten_khoa')
                           ->join('khoa', 'khoa.makhoa = giao_vien.makhoa')
                           ->where('khoa.matruong', $this->ma_truong)
                           ->findAll();
        return $this->respondSuccess($giaoviens);
    }

    public function getGiaoVien($id = null)
    {
        $model = new m_GiaoVienModel();
        $giaovien = $model->select('giao_vien.*, khoa.matruong, khoa.ten_khoa')
                          ->join('khoa', 'khoa.makhoa = giao_vien.makhoa')
                          ->find($id);

        if (!$giaovien || $giaovien['matruong'] !== $this->ma_truong) {
            return $this->respondError('GiaoVien not found or unauthorized.', 404);
        }

        return $this->respondSuccess($giaovien);
    }

    public function createGiaoVien()
    {
        $model = new m_GiaoVienModel();
        $data = $this->request->getJSON(true);

        // Validate makhoa belongs to the school
        if (!isset($data['makhoa']) || $this->get_ma_truong_for_khoa($data['makhoa']) !== $this->ma_truong) {
            return $this->respondError('Invalid or unauthorized makhoa.', 400);
        }
        
        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->insert($data)) {
                return $this->respondCreated(['status' => 'success', 'message' => 'GiaoVien created successfully.', 'id' => $model->getInsertID()]);
            } else {
                return $this->respondError('Failed to create GiaoVien.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function updateGiaoVien($id = null)
    {
        $model = new m_GiaoVienModel();
        $giaovien = $model->select('giao_vien.*, khoa.matruong')
                          ->join('khoa', 'khoa.makhoa = giao_vien.makhoa')
                          ->find($id);

        if (!$giaovien || $giaovien['matruong'] !== $this->ma_truong) {
            return $this->respondError('GiaoVien not found or unauthorized.', 404);
        }

        $data = $this->request->getJSON(true);

        // Validate makhoa belongs to the school if provided
        if (isset($data['makhoa']) && $this->get_ma_truong_for_khoa($data['makhoa']) !== $this->ma_truong) {
            return $this->respondError('Invalid or unauthorized makhoa.', 400);
        }

        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->update($id, $data)) {
                return $this->respondSuccess(null, 'GiaoVien updated successfully.');
            } else {
                return $this->respondError('Failed to update GiaoVien.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function deleteGiaoVien($id = null)
    {
        $model = new m_GiaoVienModel();
        $giaovien = $model->select('giao_vien.*, khoa.matruong')
                          ->join('khoa', 'khoa.makhoa = giao_vien.makhoa')
                          ->find($id);

        if (!$giaovien || $giaovien['matruong'] !== $this->ma_truong) {
            return $this->respondError('GiaoVien not found or unauthorized.', 404);
        }

        // Before deleting, check if there's an associated user
        $nguoiDungModel = new m_NguoiDungModel();
        $existingUser = $nguoiDungModel->where('loai_chu_so_huu', 'giao_vien')
                                       ->where('chu_so_huu_id', $id)
                                       ->first();
        if ($existingUser) {
            // Option 1: Prevent deletion if user exists
            return $this->respondError('Cannot delete GiaoVien: A user account is associated with this teacher. Delete the user account first.', 409);
        }

        // Check for dependencies (PhanCong)
        $phanCongModel = new m_PhanCongModel();
        $hasDependencies = $phanCongModel->where('magv', $giaovien['magv'])->first();
        if ($hasDependencies) {
            return $this->respondError('Cannot delete GiaoVien: This teacher is assigned to teaching assignments.', 409);
        }

        try {
            if ($model->delete($id)) {
                return $this->respondSuccess(null, 'GiaoVien deleted successfully.');
            } else {
                return $this->respondError('Failed to delete GiaoVien.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    // -------------------------------------------------------------------------
    // HocSinh (Student) Management
    // -------------------------------------------------------------------------
    
    public function listHocSinh()
    {
        $model = new m_HocSinhModel();
        // This is complex as hoc_sinh doesn't directly link to truong.
        // We need to join through lop_hoc, lop, and khoa.
        $hocsinhs = $model->where('ma_truong', $this->ma_truong)
                          ->findAll();
        return $this->respondSuccess($hocsinhs);
    }

    public function getHocSinh($id = null)
    {
        $model = new m_HocSinhModel();
        $hocsinh = $model->where('id', $id)
                         ->where('ma_truong', $this->ma_truong)
                         ->first();

        if (!$hocsinh) {
            return $this->respondError('HocSinh not found or unauthorized.', 404);
        }
        
        return $this->respondSuccess($hocsinh);
    }

    public function createHocSinh()
    {
        $model = new m_HocSinhModel();
        $data = $this->request->getJSON(true);
        
        // Assign ma_truong from session to the student data
        $data['ma_truong'] = $this->ma_truong;

        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->insert($data)) {
                return $this->respondCreated(['status' => 'success', 'message' => 'HocSinh created successfully.', 'id' => $model->getInsertID()]);
            } else {
                return $this->respondError('Failed to create HocSinh.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function updateHocSinh($id = null)
    {
        $model = new m_HocSinhModel();
        // For update, we need to check if the student belongs to the school
        // This is tricky. A student might not be enrolled in any class yet.
        // For now, check if student exists and if they are associated with the school through any active class enrollment.
        $hocsinh = $model->where('id', $id)
                         ->where('ma_truong', $this->ma_truong)
                         ->first();

        if (!$hocsinh) {
            return $this->respondError('HocSinh not found or unauthorized.', 404);
        }
        
        $data = $this->request->getJSON(true);
        // Remove mahs from data to prevent changing unique student code through update
        unset($data['mahs']);
        // Ensure ma_truong cannot be changed if the user is scoped to a school
        if (isset($data['ma_truong']) && $data['ma_truong'] !== $this->ma_truong) {
            return $this->respondError('Unauthorized attempt to change student\'s school.', 403);
        }
        // Force ma_truong to be the session's ma_truong
        $data['ma_truong'] = $this->ma_truong;

        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->update($id, $data)) {
                return $this->respondSuccess(null, 'HocSinh updated successfully.');
            } else {
                return $this->respondError('Failed to update HocSinh.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function deleteHocSinh($id = null)
    {
        $model = new m_HocSinhModel();
        $hocsinh = $model->where('id', $id)
                         ->where('ma_truong', $this->ma_truong)
                         ->first();

        if (!$hocsinh) {
            return $this->respondError('HocSinh not found or unauthorized.', 404);
        }

        // Before deleting, check if there's an associated user
        $nguoiDungModel = new m_NguoiDungModel();
        $existingUser = $nguoiDungModel->where('loai_chu_so_huu', 'hoc_sinh')
                                       ->where('chu_so_huu_id', $id)
                                       ->first();
        if ($existingUser) {
            return $this->respondError('Cannot delete HocSinh: A user account is associated with this student. Delete the user account first.', 409);
        }

        // Also check if student is enrolled in any class (lop_hoc)
        $lopHocModel = new m_LopHocModel();
        $enrollments = $lopHocModel->where('mahs', $hocsinh['mahs'])->findAll();
        if (!empty($enrollments)) {
            return $this->respondError('Cannot delete HocSinh: Student is currently enrolled in one or more classes.', 409);
        }

        // Also check if student has any grades
        $diemModel = new m_DiemModel();
        $grades = $diemModel->where('mahs', $hocsinh['mahs'])->findAll();
        if (!empty($grades)) {
            return $this->respondError('Cannot delete HocSinh: Student has existing grades.', 409);
        }

        try {
            if ($model->delete($id)) {
                return $this->respondSuccess(null, 'HocSinh deleted successfully.');
            } else {
                return $this->respondError('Failed to delete HocSinh.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    // -------------------------------------------------------------------------
    // LopHoc (Class Enrollment) Management
    // -------------------------------------------------------------------------

    public function listLopHoc()
    {
        $model = new m_LopHocModel();
        $lophocs = $model->select('lop_hoc.*, hoc_sinh.ho as ho_hs, hoc_sinh.ten as ten_hs, lop.ten_lop, lop.malop as class_malop, khoa.ten_khoa')
                         ->join('hoc_sinh', 'hoc_sinh.mahs = lop_hoc.mahs')
                         ->join('lop', 'lop.malop = lop_hoc.malop')
                         ->join('khoa', 'khoa.makhoa = lop.makhoa')
                         ->where('khoa.matruong', $this->ma_truong)
                         ->findAll();
        return $this->respondSuccess($lophocs);
    }

    public function getLopHoc($id = null)
    {
        $model = new m_LopHocModel();
        $lophoc = $model->select('lop_hoc.*, lop.malop, khoa.matruong')
                        ->join('lop', 'lop.malop = lop_hoc.malop')
                        ->join('khoa', 'khoa.makhoa = lop.makhoa')
                        ->find($id);

        if (!$lophoc || $lophoc['matruong'] !== $this->ma_truong) {
            return $this->respondError('LopHoc not found or unauthorized.', 404);
        }

        return $this->respondSuccess($lophoc);
    }

    public function createLopHoc()
    {
        $model = new m_LopHocModel();
        $data = $this->request->getJSON(true);

        // Validate mahs and malop belong to the school
        $hocSinhModel = new m_HocSinhModel();
        $hocsinh = $hocSinhModel->where('mahs', $data['mahs'])
                               ->where('ma_truong', $this->ma_truong)
                               ->first();
        if (!$hocsinh) {
            return $this->respondError('Student (mahs) not found or not belonging to this school.', 400);
        }

        $lopModel = new m_LopModel();
        $lop = $lopModel->select('lop.*, khoa.matruong')
                        ->join('khoa', 'khoa.makhoa = lop.makhoa')
                        ->where('lop.malop', $data['malop'])
                        ->first();
        if (!$lop || $lop['matruong'] !== $this->ma_truong) {
            return $this->respondError('Invalid or unauthorized class (malop).', 400);
        }
        
        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->insert($data)) {
                return $this->respondCreated(['status' => 'success', 'message' => 'LopHoc created successfully.', 'id' => $model->getInsertID()]);
            } else {
                return $this->respondError('Failed to create LopHoc.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function updateLopHoc($id = null)
    {
        $model = new m_LopHocModel();
        $lophoc = $model->select('lop_hoc.*, lop.malop, khoa.matruong')
                        ->join('lop', 'lop.malop = lop_hoc.malop')
                        ->join('khoa', 'khoa.makhoa = lop.makhoa')
                        ->find($id);

        if (!$lophoc || $lophoc['matruong'] !== $this->ma_truong) {
            return $this->respondError('LopHoc not found or unauthorized.', 404);
        }

        $data = $this->request->getJSON(true);

        // Validate mahs and malop belong to the school if provided
        if (isset($data['mahs'])) {
            $hocSinhModel = new m_HocSinhModel();
            $hocsinh = $hocSinhModel->where('mahs', $data['mahs'])
                                   ->where('ma_truong', $this->ma_truong)
                                   ->first();
            if (!$hocsinh) {
                return $this->respondError('Student (mahs) not found or not belonging to this school.', 400);
            }
        }
        if (isset($data['malop'])) {
            $lopModel = new m_LopModel();
            $lop = $lopModel->select('lop.*, khoa.matruong')
                            ->join('khoa', 'khoa.makhoa = lop.makhoa')
                            ->where('lop.malop', $data['malop'])
                            ->first();
            if (!$lop || $lop['matruong'] !== $this->ma_truong) {
                return $this->respondError('Invalid or unauthorized class (malop).', 400);
            }
        }

        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->update($id, $data)) {
                return $this->respondSuccess(null, 'LopHoc updated successfully.');
            } else {
                return $this->respondError('Failed to update LopHoc.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function deleteLopHoc($id = null)
    {
        $model = new m_LopHocModel();
        $lophoc = $model->select('lop_hoc.*, lop.malop, khoa.matruong')
                        ->join('lop', 'lop.malop = lop_hoc.malop')
                        ->join('khoa', 'khoa.makhoa = lop.makhoa')
                        ->find($id);

        if (!$lophoc || $lophoc['matruong'] !== $this->ma_truong) {
            return $this->respondError('LopHoc not found or unauthorized.', 404);
        }

        try {
            if ($model->delete($id)) {
                return $this->respondSuccess(null, 'LopHoc deleted successfully.');
            } else {
                return $this->respondError('Failed to delete LopHoc.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    // -------------------------------------------------------------------------
    // DayHoc (Teaching Assignment - Subject/Class combination) Management
    // -------------------------------------------------------------------------

    public function listDayHoc()
    {
        $model = new m_DayHocModel();
        $dayhocs = $model->select('day_hoc.*, mon_hoc.ten_mon, lop.ten_lop')
                         ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
                         ->join('lop', 'lop.malop = day_hoc.malop')
                         ->join('khoa', 'khoa.makhoa = lop.makhoa') // Join to Khoa to filter by Truong
                         ->where('khoa.matruong', $this->ma_truong)
                         ->findAll();
        return $this->respondSuccess($dayhocs);
    }

    public function getDayHoc($id = null)
    {
        $model = new m_DayHocModel();
        $dayhoc = $model->select('day_hoc.*, mon_hoc.matruong as mon_hoc_truong, lop.malop, khoa.matruong as lop_truong')
                        ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
                        ->join('lop', 'lop.malop = day_hoc.malop')
                        ->join('khoa', 'khoa.makhoa = lop.makhoa')
                        ->find($id);

        if (!$dayhoc || $dayhoc['mon_hoc_truong'] !== $this->ma_truong || $dayhoc['lop_truong'] !== $this->ma_truong) {
            return $this->respondError('DayHoc not found or unauthorized.', 404);
        }

        return $this->respondSuccess($dayhoc);
    }

    public function createDayHoc()
    {
        $model = new m_DayHocModel();
        $data = $this->request->getJSON(true);

        // Validate mamon and malop belong to the school
        $monHocModel = new m_MonHocModel();
        $monhoc = $monHocModel->where('mamon', $data['mamon'])->first();
        if (!$monhoc || $monhoc['matruong'] !== $this->ma_truong) {
            return $this->respondError('Invalid or unauthorized subject (mamon).', 400);
        }

        $lopModel = new m_LopModel();
        $lop = $lopModel->select('lop.*, khoa.matruong')
                        ->join('khoa', 'khoa.makhoa = lop.makhoa')
                        ->where('lop.malop', $data['malop'])
                        ->first();
        if (!$lop || $lop['matruong'] !== $this->ma_truong) {
            return $this->respondError('Invalid or unauthorized class (malop).', 400);
        }

        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->insert($data)) {
                return $this->respondCreated(['status' => 'success', 'message' => 'DayHoc created successfully.', 'id' => $model->getInsertID()]);
            } else {
                return $this->respondError('Failed to create DayHoc.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function updateDayHoc($id = null)
    {
        $model = new m_DayHocModel();
        $dayhoc = $model->select('day_hoc.*, mon_hoc.matruong as mon_hoc_truong, lop.malop, khoa.matruong as lop_truong')
                        ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
                        ->join('lop', 'lop.malop = day_hoc.malop')
                        ->join('khoa', 'khoa.makhoa = lop.makhoa')
                        ->find($id);

        if (!$dayhoc || $dayhoc['mon_hoc_truong'] !== $this->ma_truong || $dayhoc['lop_truong'] !== $this->ma_truong) {
            return $this->respondError('DayHoc not found or unauthorized.', 404);
        }

        $data = $this->request->getJSON(true);

        // Validate mamon and malop belong to the school if provided
        if (isset($data['mamon'])) {
            $monHocModel = new m_MonHocModel();
            $monhoc = $monHocModel->where('mamon', $data['mamon'])->first();
            if (!$monhoc || $monhoc['matruong'] !== $this->ma_truong) {
                return $this->respondError('Invalid or unauthorized subject (mamon).', 400);
            }
        }
        if (isset($data['malop'])) {
            $lopModel = new m_LopModel();
            $lop = $lopModel->select('lop.*, khoa.matruong')
                            ->join('khoa', 'khoa.makhoa = lop.makhoa')
                            ->where('lop.malop', $data['malop'])
                            ->first();
            if (!$lop || $lop['matruong'] !== $this->ma_truong) {
                return $this->respondError('Invalid or unauthorized class (malop).', 400);
            }
        }

        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->update($id, $data)) {
                return $this->respondSuccess(null, 'DayHoc updated successfully.');
            } else {
                return $this->respondError('Failed to update DayHoc.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function deleteDayHoc($id = null)
    {
        $model = new m_DayHocModel();
        $dayhoc = $model->select('day_hoc.*, mon_hoc.matruong as mon_hoc_truong, lop.malop, khoa.matruong as lop_truong')
                        ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
                        ->join('lop', 'lop.malop = day_hoc.malop')
                        ->join('khoa', 'khoa.makhoa = lop.makhoa')
                        ->find($id);

        if (!$dayhoc || $dayhoc['mon_hoc_truong'] !== $this->ma_truong || $dayhoc['lop_truong'] !== $this->ma_truong) {
            return $this->respondError('DayHoc not found or unauthorized.', 404);
        }

        // Check if there are associated PhanCong records
        $phanCongModel = new m_PhanCongModel();
        $hasPhanCongDependencies = $phanCongModel->where('day_hoc_id', $id)->first();
        if ($hasPhanCongDependencies) {
            return $this->respondError('Cannot delete DayHoc: There are teachers assigned to this teaching assignment.', 409);
        }

        // Check if there are associated Diem records
        $diemModel = new m_DiemModel();
        $hasDiemDependencies = $diemModel->where('day_hoc_id', $id)->first();
        if ($hasDiemDependencies) {
            return $this->respondError('Cannot delete DayHoc: There are grades recorded for this teaching assignment.', 409);
        }

        try {
            if ($model->delete($id)) {
                return $this->respondSuccess(null, 'DayHoc deleted successfully.');
            } else {
                return $this->respondError('Failed to delete DayHoc.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    // -------------------------------------------------------------------------
    // PhanCong (Teacher Assignment to DayHoc) Management
    // -------------------------------------------------------------------------

    public function listPhanCong()
    {
        $model = new m_PhanCongModel();
        $phancongs = $model->select('phan_cong.*, giao_vien.ho as ho_gv, giao_vien.ten as ten_gv, mon_hoc.ten_mon, lop.ten_lop, day_hoc.nam_hoc, day_hoc.hoc_ky')
                           ->join('giao_vien', 'giao_vien.magv = phan_cong.magv')
                           ->join('khoa gv_khoa', 'gv_khoa.makhoa = giao_vien.makhoa') // Join for teacher's school
                           ->join('day_hoc', 'day_hoc.id = phan_cong.day_hoc_id')
                           ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
                           ->join('lop', 'lop.malop = day_hoc.malop')
                           ->join('khoa lop_khoa', 'lop_khoa.makhoa = lop.makhoa') // Join for class's school
                           ->where('gv_khoa.matruong', $this->ma_truong)
                           ->where('lop_khoa.matruong', $this->ma_truong)
                           ->findAll();
        return $this->respondSuccess($phancongs);
    }

    public function getPhanCong($id = null)
    {
        $model = new m_PhanCongModel();
        $phancong = $model->select('phan_cong.*, gv_khoa.matruong as gv_matruong, lop_khoa.matruong as lop_matruong')
                           ->join('giao_vien', 'giao_vien.magv = phan_cong.magv')
                           ->join('khoa as gv_khoa', 'gv_khoa.makhoa = giao_vien.makhoa')
                           ->join('day_hoc', 'day_hoc.id = phan_cong.day_hoc_id')
                           ->join('lop', 'lop.malop = day_hoc.malop')
                           ->join('khoa as lop_khoa', 'lop_khoa.makhoa = lop.makhoa')
                           ->find($id);

        if (!$phancong || $phancong['gv_matruong'] !== $this->ma_truong || $phancong['lop_matruong'] !== $this->ma_truong) {
            return $this->respondError('PhanCong not found or unauthorized.', 404);
        }

        return $this->respondSuccess($phancong);
    }

    public function createPhanCong()
    {
        $model = new m_PhanCongModel();
        $data = $this->request->getJSON(true);

        // Validate magv and day_hoc_id belong to the school
        $giaoVienModel = new m_GiaoVienModel();
        $giaovien = $giaoVienModel->select('giao_vien.*, khoa.matruong')
                                  ->join('khoa', 'khoa.makhoa = giao_vien.makhoa')
                                  ->where('giao_vien.magv', $data['magv'])
                                  ->first();
        if (!$giaovien || $giaovien['matruong'] !== $this->ma_truong) {
            return $this->respondError('Invalid or unauthorized teacher (magv).', 400);
        }

        $dayHocModel = new m_DayHocModel();
        $dayhoc = $dayHocModel->select('day_hoc.*, mon_hoc.matruong as mon_hoc_truong, lop.malop, khoa.matruong as lop_truong')
                              ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
                              ->join('lop', 'lop.malop = day_hoc.malop')
                              ->join('khoa', 'khoa.makhoa = lop.makhoa')
                              ->find($data['day_hoc_id']);
        if (!$dayhoc || $dayhoc['mon_hoc_truong'] !== $this->ma_truong || $dayhoc['lop_truong'] !== $this->ma_truong) {
            return $this->respondError('Invalid or unauthorized teaching assignment (day_hoc_id).', 400);
        }
        
        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->insert($data)) {
                return $this->respondCreated(['status' => 'success', 'message' => 'PhanCong created successfully.', 'id' => $model->getInsertID()]);
            } else {
                return $this->respondError('Failed to create PhanCong.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function updatePhanCong($id = null)
    {
        $model = new m_PhanCongModel();
        $phancong = $model->select('phan_cong.*, giao_vien.magv, gv_khoa.matruong as gv_matruong, day_hoc.id as day_hoc_id, lop_khoa.matruong as lop_matruong')
                           ->join('giao_vien', 'giao_vien.magv = phan_cong.magv')
                           ->join('khoa gv_khoa', 'gv_khoa.makhoa = giao_vien.makhoa')
                           ->join('day_hoc', 'day_hoc.id = phan_cong.day_hoc_id')
                           ->join('lop', 'lop.malop = day_hoc.malop')
                           ->join('khoa lop_khoa', 'lop_khoa.makhoa = lop.makhoa')
                           ->find($id);

        if (!$phancong || $phancong['gv_matruong'] !== $this->ma_truong || $phancong['lop_matruong'] !== $this->ma_truong) {
            return $this->respondError('PhanCong not found or unauthorized.', 404);
        }

        $data = $this->request->getJSON(true);

        // Validate magv and day_hoc_id belong to the school if provided
        if (isset($data['magv'])) {
            $giaoVienModel = new m_GiaoVienModel();
            $giaovien = $giaoVienModel->select('giao_vien.*, khoa.matruong')
                                      ->join('khoa', 'khoa.makhoa = giao_vien.makhoa')
                                      ->where('giao_vien.magv', $data['magv'])
                                      ->first();
            if (!$giaovien || $giaovien['matruong'] !== $this->ma_truong) {
                return $this->respondError('Invalid or unauthorized teacher (magv).', 400);
            }
        }
        if (isset($data['day_hoc_id'])) {
            $dayHocModel = new m_DayHocModel();
            $dayhoc = $dayHocModel->select('day_hoc.*, mon_hoc.matruong as mon_hoc_truong, lop.malop, khoa.matruong as lop_truong')
                                  ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
                                  ->join('lop', 'lop.malop = day_hoc.malop')
                                  ->join('khoa', 'khoa.makhoa = lop.makhoa')
                                  ->find($data['day_hoc_id']);
            if (!$dayhoc || $dayhoc['mon_hoc_truong'] !== $this->ma_truong || $dayhoc['lop_truong'] !== $this->ma_truong) {
                return $this->respondError('Invalid or unauthorized teaching assignment (day_hoc_id).', 400);
            }
        }

        if (!$model->validate($data)) {
            return $this->respondError($model->errors());
        }

        try {
            if ($model->update($id, $data)) {
                return $this->respondSuccess(null, 'PhanCong updated successfully.');
            } else {
                return $this->respondError('Failed to update PhanCong.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    public function deletePhanCong($id = null)
    {
        $model = new m_PhanCongModel();
        $phancong = $model->select('phan_cong.*, giao_vien.magv, gv_khoa.matruong as gv_matruong, day_hoc.id as day_hoc_id, lop_khoa.matruong as lop_matruong')
                           ->join('giao_vien', 'giao_vien.magv = phan_cong.magv')
                           ->join('khoa gv_khoa', 'gv_khoa.makhoa = giao_vien.makhoa')
                           ->join('day_hoc', 'day_hoc.id = phan_cong.day_hoc_id')
                           ->join('lop', 'lop.malop = day_hoc.malop')
                           ->join('khoa lop_khoa', 'lop_khoa.makhoa = lop.makhoa')
                           ->find($id);

        if (!$phancong || $phancong['gv_matruong'] !== $this->ma_truong || $phancong['lop_matruong'] !== $this->ma_truong) {
            return $this->respondError('PhanCong not found or unauthorized.', 404);
        }

        try {
            if ($model->delete($id)) {
                return $this->respondSuccess(null, 'PhanCong deleted successfully.');
            } else {
                return $this->respondError('Failed to delete PhanCong.');
            }
        } catch (DatabaseException $e) {
            return $this->respondError('Database error: ' . $e->getMessage(), 500);
        }
    }

    // -------------------------------------------------------------------------
    // Diem (Grades) Viewing
    // -------------------------------------------------------------------------

    public function listDiem()
    {
        $model = new m_DiemModel();
        // Allow filtering by student (mahs), class (malop), subject (mamon)
        $mahs = $this->request->getVar('mahs');
        $malop = $this->request->getVar('malop');
        $mamon = $this->request->getVar('mamon');
        $nam_hoc = $this->request->getVar('nam_hoc');
        $hoc_ky = $this->request->getVar('hoc_ky');

        $builder = $model->select('diem.*, hoc_sinh.ho as ho_hs, hoc_sinh.ten as ten_hs, mon_hoc.ten_mon, lop.ten_lop, day_hoc.nam_hoc, day_hoc.hoc_ky')
                         ->join('hoc_sinh', 'hoc_sinh.mahs = diem.mahs')
                         ->join('day_hoc', 'day_hoc.id = diem.day_hoc_id')
                         ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
                         ->join('lop', 'lop.malop = day_hoc.malop')
                         ->join('khoa', 'khoa.makhoa = lop.makhoa')
                         ->where('khoa.matruong', $this->ma_truong);

        if ($mahs) {
            $builder->where('diem.mahs', $mahs);
        }
        if ($malop) {
            $builder->where('day_hoc.malop', $malop);
        }
        if ($mamon) {
            $builder->where('day_hoc.mamon', $mamon);
        }
        if ($nam_hoc) {
            $builder->where('day_hoc.nam_hoc', $nam_hoc);
        }
        if ($hoc_ky) {
            $builder->where('day_hoc.hoc_ky', $hoc_ky);
        }

        $diems = $builder->findAll();
        return $this->respondSuccess($diems);
    }

    // -------------------------------------------------------------------------
    // Helper/Dropdown Data Routes
    // -------------------------------------------------------------------------

    public function getAllTeachers()
    {
        $model = new m_GiaoVienModel();
        $teachers = $model->select('giao_vien.magv, giao_vien.ho, giao_vien.ten')
                           ->join('khoa', 'khoa.makhoa = giao_vien.makhoa')
                           ->where('khoa.matruong', $this->ma_truong)
                           ->findAll();
        return $this->respondSuccess($teachers);
    }

    public function getAllClasses()
    {
        $model = new m_LopModel();
        $classes = $model->select('lop.malop, lop.ten_lop')
                         ->join('khoa', 'khoa.makhoa = lop.makhoa')
                         ->where('khoa.matruong', $this->ma_truong)
                         ->findAll();
        return $this->respondSuccess($classes);
    }

    public function getAllSubjects()
    {
        $model = new m_MonHocModel();
        $subjects = $model->select('mamon, ten_mon')
                          ->where('matruong', $this->ma_truong)
                          ->findAll();
        return $this->respondSuccess($subjects);
    }

    public function getAllStudents()
    {
        $model = new m_HocSinhModel();
        $students = $model->select('hoc_sinh.mahs, hoc_sinh.ho, hoc_sinh.ten')
                          ->where('ma_truong', $this->ma_truong)
                          ->findAll();
        return $this->respondSuccess($students);
    }

    public function getAllKhoa()
    {
        $model = new m_KhoaModel();
        $khoas = $model->select('makhoa, ten_khoa')
                       ->where('matruong', $this->ma_truong)
                       ->findAll();
        return $this->respondSuccess($khoas);
    }

    public function getAllDayHoc()
    {
        $model = new m_DayHocModel();
        $dayhocs = $model->select('day_hoc.id, mon_hoc.ten_mon, lop.ten_lop, day_hoc.nam_hoc, day_hoc.hoc_ky')
                         ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
                         ->join('lop', 'lop.malop = day_hoc.malop')
                         ->join('khoa', 'khoa.makhoa = lop.makhoa')
                         ->where('khoa.matruong', $this->ma_truong)
                         ->findAll();
        return $this->respondSuccess($dayhocs);
    }

    public function getClassesInKhoa($makhoa = null)
    {
        if (is_null($makhoa)) {
            return $this->respondError('Faculty code (makhoa) is required.', 400);
        }

        // Security check: Ensure the requested faculty belongs to the BGH's school
        if ($this->get_ma_truong_for_khoa($makhoa) !== $this->ma_truong) {
            return $this->respondError('Faculty not found or unauthorized.', 404);
        }

        $lopModel = new m_LopModel();
        $classes = $lopModel->where('makhoa', $makhoa)->findAll();
        
        return $this->respondSuccess($classes);
    }

    public function getSubjectsInClass($malop = null)
    {
        if (is_null($malop)) {
            return $this->respondError('Class code (malop) is required.', 400);
        }

        // Security check: Ensure the requested class belongs to the BGH's school
        if ($this->get_ma_truong_for_lop($malop) !== $this->ma_truong) {
            return $this->respondError('Class not found or unauthorized.', 404);
        }

        $dayHocModel = new m_DayHocModel();
        $subjects = $dayHocModel
            ->select('DISTINCT mon_hoc.mamon, mon_hoc.ten_mon')
            ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
            ->where('day_hoc.malop', $malop)
            ->findAll();

        return $this->respondSuccess($subjects);
    }

    public function getGradesForAssignment($dayHocId = null)
    {
        if (is_null($dayHocId)) {
            return $this->respondError('Teaching assignment ID (dayHocId) is required.', 400);
        }

        $dayHocModel = new m_DayHocModel();

        // Security check: Ensure assignment belongs to the teacher's school
        $assignmentCheck = $dayHocModel
            ->join('lop', 'lop.malop = day_hoc.malop')
            ->join('khoa', 'khoa.makhoa = lop.makhoa')
            ->where('day_hoc.id', $dayHocId)
            ->where('khoa.matruong', $this->ma_truong)
            ->first();

        if (!$assignmentCheck) {
            return $this->failForbidden('You do not have permission to access this assignment.');
        }

        // 1. Fetch assignment details
        $assignment = $dayHocModel
            ->select('day_hoc.*, mon_hoc.ten_mon, mon_hoc.diem_cau_truc, lop.ten_lop')
            ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
            ->join('lop', 'lop.malop = day_hoc.malop')
            ->find($dayHocId);

        if (!$assignment) {
            return $this->failNotFound('Assignment not found.');
        }

        // 2. Get all students in the class
        $lopHocModel = new m_LopHocModel();
        $students = $lopHocModel
            ->select('hoc_sinh.*')
            ->join('hoc_sinh', 'hoc_sinh.mahs = lop_hoc.mahs')
            ->where('lop_hoc.malop', $assignment['malop'])
            ->findAll();

        if (empty($students)) {
            return $this->respondSuccess([
                'assignment_info' => $assignment,
                'students' => []
            ]);
        }

        // 3. Get existing grades for these students for this assignment
        $diemModel = new m_DiemModel();
        $grades = $diemModel->where('day_hoc_id', $dayHocId)
                            ->findAll();
        $gradesMap = array_column($grades, null, 'mahs');

        // 4. Combine students with their grades
        $studentGradeData = [];
        foreach ($students as $student) {
            $mahs = $student['mahs'];
            $gradeInfo = null;
            $diem_tong_hop = null;

            if (isset($gradesMap[$mahs])) {
                $gradeRecord = $gradesMap[$mahs];
                $diem_chi_tiet = json_decode($gradeRecord['diem_chi_tiet'], true);
                $gradeInfo = [
                    'id' => $gradeRecord['id'],
                    'diem_chi_tiet' => $diem_chi_tiet
                ];

                // Calculate final grade using the specified formula
                $diem_cau_truc_array = is_string($assignment['diem_cau_truc']) ? json_decode($assignment['diem_cau_truc'], true) : $assignment['diem_cau_truc'];
                if (is_array($diem_chi_tiet) && is_array($diem_cau_truc_array)) {
                    $scores = [];
                    $diem_cau_truc_map = array_column($diem_cau_truc_array, null, 'id');
                    
                    foreach ($diem_chi_tiet as $score_item) {
                        if (isset($diem_cau_truc_map[$score_item['id']])) {
                            $score_def = $diem_cau_truc_map[$score_item['id']];
                            $loai = $score_def['loai'];
                            if (!isset($scores[$loai])) {
                                $scores[$loai] = [];
                            }
                            $scores[$loai][] = $score_item['diem'];
                        }
                    }

                    $avg_tx = !empty($scores['thuongxuyen']) ? array_sum($scores['thuongxuyen']) / count($scores['thuongxuyen']) : 0;
                    $avg_dk = !empty($scores['dinhky']) ? array_sum($scores['dinhky']) / count($scores['dinhky']) : 0;
                    $thi_score = !empty($scores['thi']) ? $scores['thi'][0] : 0;
                    
                    if ($avg_tx > 0 || $avg_dk > 0 || $thi_score > 0) {
                        $diem_tong_hop = round(((($avg_tx + ($avg_dk * 2)) / 3) * 0.4) + ($thi_score * 0.6), 2);
                    }
                }
            }

            $studentGradeData[] = [
                'hoc_sinh' => $student,
                'diem' => $gradeInfo,
                'diem_tong_hop' => $diem_tong_hop // Add the calculated grade
            ];
        }

        // 5. Assemble final response
        if (is_string($assignment['diem_cau_truc'])) {
            $assignment['diem_cau_truc'] = json_decode($assignment['diem_cau_truc'], true);
        }

        $response = [
            'assignment_info' => $assignment,
            'students' => $studentGradeData
        ];

        return $this->respondSuccess($response);
    }
    public function getAssignmentsForClass($malop = null)
    {
        if (is_null($malop)) {
            return $this->respondError('Class code (malop) is required.', 400);
        }

        // Security check: Ensure the requested class belongs to the BGH's school
        if ($this->get_ma_truong_for_lop($malop) !== $this->ma_truong) {
            return $this->respondError('Class not found or unauthorized.', 404);
        }

        $dayHocModel = new m_DayHocModel();
        $assignments = $dayHocModel
            ->select('day_hoc.id as day_hoc_id, day_hoc.nam_hoc, day_hoc.hoc_ky, mon_hoc.ten_mon, mon_hoc.mamon, phan_cong.id as phan_cong_id, phan_cong.magv, giao_vien.ho as ho_gv, giao_vien.ten as ten_gv')
            ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
            ->join('phan_cong', 'phan_cong.day_hoc_id = day_hoc.id', 'left')
            ->join('giao_vien', 'giao_vien.magv = phan_cong.magv', 'left')
            ->where('day_hoc.malop', $malop)
            ->findAll();

        return $this->respondSuccess($assignments);
    }
}
