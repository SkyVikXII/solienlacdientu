<?php

namespace App\Controllers;

use App\Models\m_DiemModel;
use App\Models\m_GiaoVienModel;
use App\Models\m_DayHocModel;
use App\Models\m_MonHocModel;
use App\Models\m_LopModel;
use App\Models\m_PhanCongModel;
use App\Models\m_LopHocModel;
use App\Models\m_HocSinhModel;
use App\Models\m_KhoaModel;
use CodeIgniter\RESTful\ResourceController;

class c_giaovien_api_v1 extends ResourceController
{
    protected $format    = 'json';

    private function checkAuth()
    {
        $session = session();
        if (!$session->get('logged_in') || !in_array($session->get('role'), ['giaovien', 'bgh', 'admin'])) {
            return ['status' => 401, 'error' => 'Unauthorized', 'messages' => 'Vui lòng đăng nhập với vai trò hợp lệ.'];
        }
        if (!$session->get('ma_truong')) {
            return ['status' => 403, 'error' => 'Forbidden', 'messages' => 'Không tìm thấy thông tin trường của bạn.'];
        }
        return true;
    }
    private function checkHeadOfDepartmentAuth($makhoa = null)
    {
        $auth = $this->checkAuth();
        if ($auth !== true) {
            return $auth;
        }

        $session = session();
        $giao_vien_id = $session->get('chu_so_huu_id');
        $ma_truong = $session->get('ma_truong');

        $giaoVienModel = new m_GiaoVienModel();
        $giaovien = $giaoVienModel->find($giao_vien_id);
        if (!$giaovien) {
            return ['status' => 404, 'error' => 'Not Found', 'messages' => 'Không tìm thấy thông tin giáo viên.'];
        }

        $khoaModel = new m_KhoaModel();
        $query = $khoaModel->where('magv', $giaovien['magv'])
                           ->where('matruong', $ma_truong); // Ensure department is in the same school

        if ($makhoa) {
            $query->where('makhoa', $makhoa);
        }
        $khoa = $query->first();

        if (!$khoa) {
            return [
                'status' => 403,
                'error' => 'Forbidden',
                'messages' => 'Bạn không phải là trưởng khoa hoặc không có quyền truy cập vào khoa này.'
            ];
        }

        return true;
    }

    public function getHomeroomClasses()
    {
        $auth = $this->checkAuth();
        if ($auth !== true) {
            return $this->response->setStatusCode($auth['status'])->setJSON($auth);
        }

        $session = session();
        $giao_vien_id = $session->get('chu_so_huu_id');
        $ma_truong = $session->get('ma_truong');

        $giaoVienModel = new m_GiaoVienModel();
        $giaovien = $giaoVienModel->find($giao_vien_id);

        if (!$giaovien) {
            return $this->failNotFound('Không tìm thấy thông tin giáo viên.');
        }

        $lopModel = new m_LopModel();
        $classes = $lopModel
            ->join('khoa', 'khoa.makhoa = lop.makhoa')
            ->where('lop.magv', $giaovien['magv'])
            ->where('khoa.matruong', $ma_truong)
            ->findAll();

        return $this->respond($classes);
    }

    public function getStudentsInClass($malop = null)
    {
        $auth = $this->checkAuth();
        if ($auth !== true) {
            return $this->response->setStatusCode($auth['status'])->setJSON($auth);
        }

        if (is_null($malop)) {
            return $this->failValidationErrors('Cần có mã lớp.');
        }

        // Security check: Ensure the class belongs to the teacher's school
        $session = session();
        $ma_truong = $session->get('ma_truong');
        $lopModel = new m_LopModel();
        $class = $lopModel->join('khoa', 'khoa.makhoa = lop.makhoa')
                          ->where('lop.malop', $malop)
                          ->where('khoa.matruong', $ma_truong)
                          ->first();
        if (!$class) {
            return $this->failForbidden('Bạn không có quyền truy cập vào lớp này.');
        }


        $lopHocModel = new m_LopHocModel();
        $students = $lopHocModel
            ->select('hoc_sinh.*')
            ->join('hoc_sinh', 'hoc_sinh.mahs = lop_hoc.mahs')
            ->where('lop_hoc.malop', $malop)
            ->findAll();
        
        return $this->respond($students);
    }
    
    public function getClassesInKhoa($makhoa = null)
    {
        $auth = $this->checkHeadOfDepartmentAuth($makhoa);
        if ($auth !== true) {
            return $this->response->setStatusCode($auth['status'])->setJSON($auth);
        }

        if (is_null($makhoa)) {
            return $this->failValidationErrors('Cần có mã khoa.');
        }

        $lopModel = new m_LopModel();
        $classes = $lopModel
            ->select('lop.*, giao_vien.ho, giao_vien.ten')
            ->join('giao_vien', 'giao_vien.magv = lop.magv', 'left')
            ->where('lop.makhoa', $makhoa)
            ->findAll();

        return $this->respond($classes);
    }

    public function getDayHocInClass($malop = null)
    {
        $auth = $this->checkHeadOfDepartmentAuth();
         if ($auth !== true) {
            return $this->response->setStatusCode($auth['status'])->setJSON($auth);
        }

        // Ensure the class is within the head of department's school
        $session = session();
        $ma_truong = $session->get('ma_truong');
        $lopModel = new m_LopModel();
        $lop = $lopModel->join('khoa', 'khoa.makhoa = lop.makhoa')
                        ->where('lop.malop', $malop)
                        ->where('khoa.matruong', $ma_truong)
                        ->first();
        
        if (!$lop) {
            return $this->failNotFound('Không tìm thấy lớp hoặc bạn không có quyền truy cập lớp này.');
        }
        
        $dayHocModel = new m_DayHocModel();
        $dayhoc_items = $dayHocModel
            ->select('day_hoc.*, mon_hoc.ten_mon, lop.ten_lop')
            ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
            ->join('lop', 'lop.malop = day_hoc.malop')
            ->where('day_hoc.malop', $malop)
            ->findAll();
        
        return $this->respond($dayhoc_items);
    }
    public function createDayHoc()
    {
        $payload = $this->request->getJSON(true);
        $malop = $payload['malop'] ?? null;

        if (!$malop) {
            return $this->failValidationErrors('Mã lớp là bắt buộc.');
        }

        $lopModel = new m_LopModel();
        $lop = $lopModel->where('malop', $malop)->first();
        if (!$lop) {
            return $this->failNotFound('Không tìm thấy lớp.');
        }

        $auth = $this->checkHeadOfDepartmentAuth($lop['makhoa']);
        if ($auth !== true) {
            return $this->response->setStatusCode($auth['status'])->setJSON($auth);
        }

        $dayHocModel = new m_DayHocModel();

        if ($dayHocModel->insert($payload)) {
            return $this->respondCreated(['status' => 'success', 'message' => 'Tạo lịch dạy thành công.', 'id' => $dayHocModel->getInsertID()]);
        } else {
            return $this->fail($dayHocModel->errors());
        }
    }
    public function batchUpdateDayHoc()
    {
        $payload = $this->request->getJSON(true);
        $updates = $payload['updates'] ?? null;

        if (!is_array($updates) || empty($updates)) {
            return $this->failValidationErrors('Dữ liệu cập nhật không hợp lệ.');
        }

        // Auth check: Ensure user is head of department for ALL affected classes
        $lopModel = new m_LopModel();
        $dayHocModel = new m_DayHocModel();
        $affectedKhoas = [];
        foreach ($updates as $update) {
            $malop = $update['malop'] ?? null;
            if ($malop && !isset($affectedKhoas[$malop])) {
                 $lop = $lopModel->where('malop', $malop)->first();
                 if ($lop) {
                     $affectedKhoas[$malop] = $lop['makhoa'];
                 }
            }
        }
        foreach(array_unique($affectedKhoas) as $makhoa) {
            $auth = $this->checkHeadOfDepartmentAuth($makhoa);
            if ($auth !== true) {
                return $this->response->setStatusCode($auth['status'])->setJSON($auth);
            }
        }


        $db = \Config\Database::connect();
        $db->transStart();
        
        foreach ($updates as $update) {
            $id = $update['id'] ?? null;
            if ($id) {
                $dayHocModel->update($id, $update);
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->failServerError('Giao dịch thất bại, không thể cập nhật lịch dạy.');
        }

        return $this->respondUpdated(['status' => 'success', 'message' => 'Lịch dạy đã được cập nhật.']);
    }

    public function listAllMonHoc()
    {
        $auth = $this->checkAuth();
        if ($auth !== true) {
            return $this->response->setStatusCode($auth['status'])->setJSON($auth);
        }

        $session = session();
        $ma_truong = $session->get('ma_truong');

        $model = new m_MonHocModel();
        $data = $model->where('matruong', $ma_truong)->findAll();
        foreach ($data as &$item) {
            if (isset($item['diem_cau_truc']) && is_string($item['diem_cau_truc'])) {
                $decoded = json_decode($item['diem_cau_truc'], true); // Decode to associative array
                $item['diem_cau_truc'] = is_array($decoded) ? $decoded : $item['diem_cau_truc'];
            }
        }
        return $this->respond($data);
    }

    public function getTeachingAssignments()
    {
        $auth = $this->checkAuth();
        if ($auth !== true) {
            return $this->response->setStatusCode($auth['status'])->setJSON($auth);
        }

        $session = session();
        $giao_vien_id = $session->get('chu_so_huu_id');
        $ma_truong = $session->get('ma_truong');

        $giaoVienModel = new m_GiaoVienModel();
        $giaovien = $giaoVienModel->find($giao_vien_id);

        if (!$giaovien) {
            return $this->failNotFound('Không tìm thấy thông tin giáo viên.');
        }
        
        $phanCongModel = new m_PhanCongModel();
        
        $assignments = $phanCongModel
                        ->select('phan_cong.id as phan_cong_id, day_hoc.*, mon_hoc.ten_mon, lop.ten_lop')
                        ->join('day_hoc', 'day_hoc.id = phan_cong.day_hoc_id')
                        ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
                        ->join('lop', 'lop.malop = day_hoc.malop')
                        ->join('khoa', 'khoa.makhoa = lop.makhoa') // Join with khoa
                        ->where('phan_cong.magv', $giaovien['magv'])
                        ->where('khoa.matruong', $ma_truong) // Filter by school
                        ->findAll();

        return $this->respond($assignments);
    }

    public function getGradesForAssignment($dayHocId = null)
    {
        $auth = $this->checkAuth();
        if ($auth !== true) {
            return $this->response->setStatusCode($auth['status'])->setJSON($auth);
        }

        if (is_null($dayHocId)) {
            return $this->failValidationErrors('Cần có ID của lịch dạy (dayHocId).');
        }

        // Security check: Ensure assignment belongs to the teacher's school
        $session = session();
        $ma_truong = $session->get('ma_truong');
        $dayHocModel = new m_DayHocModel();
        $assignmentCheck = $dayHocModel
            ->join('lop', 'lop.malop = day_hoc.malop')
            ->join('khoa', 'khoa.makhoa = lop.makhoa')
            ->where('day_hoc.id', $dayHocId)
            ->where('khoa.matruong', $ma_truong)
            ->first();

        if (!$assignmentCheck) {
            return $this->failForbidden('Bạn không có quyền truy cập vào lịch dạy này.');
        }

        // 1. Fetch assignment details
        $assignment = $dayHocModel
            ->select('day_hoc.*, mon_hoc.ten_mon, mon_hoc.diem_cau_truc, lop.ten_lop')
            ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
            ->join('lop', 'lop.malop = day_hoc.malop')
            ->find($dayHocId);

        if (!$assignment) {
            return $this->failNotFound('Không tìm thấy lịch dạy.');
        }

        // 2. Get all students in the class
        $lopHocModel = new m_LopHocModel();
        $students = $lopHocModel
            ->select('hoc_sinh.*')
            ->join('hoc_sinh', 'hoc_sinh.mahs = lop_hoc.mahs')
            ->where('lop_hoc.malop', $assignment['malop'])
            ->findAll();

        if (empty($students)) {
            return $this->failNotFound('Không có học sinh nào trong lớp này.');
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
            if (isset($gradesMap[$mahs])) {
                $gradeRecord = $gradesMap[$mahs];
                $gradeInfo = [
                    'id' => $gradeRecord['id'],
                    'diem_chi_tiet' => json_decode($gradeRecord['diem_chi_tiet'], true)
                ];
            }
            $studentGradeData[] = [
                'hoc_sinh' => $student,
                'diem' => $gradeInfo,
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

        return $this->respond($response);
    }

    public function batchUpdateGrades()
    {
        $auth = $this->checkAuth();
        if ($auth !== true) {
            return $this->response->setStatusCode($auth['status'])->setJSON($auth);
        }

        $payload = $this->request->getJSON(true);
        $dayHocId = $payload['day_hoc_id'] ?? null;
        $gradesData = $payload['grades'] ?? null;

        if (!$dayHocId || !$gradesData || !is_array($gradesData)) {
            return $this->failValidationErrors('Dữ liệu không hợp lệ.');
        }

        // Security check: Ensure assignment belongs to the teacher's school
        $session = session();
        $ma_truong = $session->get('ma_truong');
        $dayHocModel = new m_DayHocModel();
        $assignmentCheck = $dayHocModel
            ->join('lop', 'lop.malop = day_hoc.malop')
            ->join('khoa', 'khoa.makhoa = lop.makhoa')
            ->where('day_hoc.id', $dayHocId)
            ->where('khoa.matruong', $ma_truong)
            ->first();

        if (!$assignmentCheck) {
            return $this->failForbidden('Bạn không có quyền cập nhật điểm cho lịch dạy này.');
        }

        $diemModel = new m_DiemModel();
        $db = \Config\Database::connect();
        $db->transStart();

        foreach ($gradesData as $grade) {
            $diemId = $grade['diem_id'] ?? null;
            $mahs = $grade['mahs'];
            $diemChiTiet = json_encode($grade['diem_chi_tiet'] ?? []);

            $dataToSave = [
                'mahs' => $mahs,
                'day_hoc_id' => $dayHocId,
                'diem_chi_tiet' => $diemChiTiet,
            ];

            if ($diemId) { // Update existing grade
                $diemModel->update($diemId, $dataToSave);
            } else { // Insert new grade
                $diemModel->insert($dataToSave);
            }
        }
        
        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->failServerError('Giao dịch thất bại, không thể lưu điểm.');
        }

        return $this->respondUpdated(['status' => 'success', 'message' => 'Bảng điểm đã được cập nhật thành công.']);
    }

    // --- Assignment Management Methods ---

    public function getAllClasses()
    {
        $auth = $this->checkHeadOfDepartmentAuth();
        if ($auth !== true) {
            return $this->response->setStatusCode($auth['status'])->setJSON($auth);
        }

        $session = session();
        $ma_truong = $session->get('ma_truong');

        $lopModel = new m_LopModel();
        return $this->respond($lopModel
            ->join('khoa', 'khoa.makhoa = lop.makhoa')
            ->where('khoa.matruong', $ma_truong)
            ->findAll());
    }

    public function getAllTeachers()
    {
        $auth = $this->checkHeadOfDepartmentAuth();
        if ($auth !== true) {
            return $this->response->setStatusCode($auth['status'])->setJSON($auth);
        }

        $session = session();
        $ma_truong = $session->get('ma_truong');

        $giaoVienModel = new m_GiaoVienModel();
        return $this->respond($giaoVienModel
            ->select('giao_vien.magv, giao_vien.ho, giao_vien.ten')
            ->join('khoa', 'khoa.makhoa = giao_vien.makhoa')
            ->where('khoa.matruong', $ma_truong)
            ->findAll());
    }

    public function getAssignmentsForClass($malop = null)
    {
        $auth = $this->checkHeadOfDepartmentAuth();
        if ($auth !== true) {
            return $this->response->setStatusCode($auth['status'])->setJSON($auth);
        }

        if (is_null($malop)) {
            return $this->failValidationErrors('Cần có mã lớp.');
        }

        // Security check: Ensure the class belongs to the teacher's school
        $session = session();
        $ma_truong = $session->get('ma_truong');
        $lopModel = new m_LopModel();
        $classCheck = $lopModel->join('khoa', 'khoa.makhoa = lop.makhoa')
                               ->where('lop.malop', $malop)
                               ->where('khoa.matruong', $ma_truong)
                               ->first();
        
        if (!$classCheck) {
            return $this->failForbidden('Bạn không có quyền truy cập vào lớp này.');
        }

        $dayHocModel = new m_DayHocModel();
        $assignments = $dayHocModel
            ->select('day_hoc.id as day_hoc_id, day_hoc.mamon, mon_hoc.ten_mon, phan_cong.id as phan_cong_id, phan_cong.magv')
            ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
            ->join('phan_cong', 'phan_cong.day_hoc_id = day_hoc.id', 'left')
            ->where('day_hoc.malop', $malop)
            ->findAll();

        return $this->respond($assignments);
    }

    public function batchUpdateAssignments()
    {
        $auth = $this->checkHeadOfDepartmentAuth();
        if ($auth !== true) {
            return $this->response->setStatusCode($auth['status'])->setJSON($auth);
        }
        
        $payload = $this->request->getJSON(true);
        $updates = $payload['assignments'] ?? null;

        if (!is_array($updates)) {
            return $this->failValidationErrors('Dữ liệu không hợp lệ.');
        }

        // Security check: Ensure all assignments belong to classes in the teacher's school
        $session = session();
        $ma_truong = $session->get('ma_truong');
        $dayHocModel = new m_DayHocModel();
        $lopModel = new m_LopModel();

        foreach ($updates as $assignment) {
            $dayHocId = $assignment['day_hoc_id'] ?? null;
            if ($dayHocId) {
                $dayHoc = $dayHocModel->find($dayHocId);
                if (!$dayHoc) {
                    return $this->failNotFound('Không tìm thấy lịch dạy với ID ' . $dayHocId);
                }
                $lop = $lopModel->join('khoa', 'khoa.makhoa = lop.makhoa')
                                ->where('lop.malop', $dayHoc['malop'])
                                ->where('khoa.matruong', $ma_truong)
                                ->first();
                if (!$lop) {
                    return $this->failForbidden('Bạn không có quyền cập nhật phân công cho lớp này (ID lịch dạy: ' . $dayHocId . ').');
                }
            }
        }

        $phanCongModel = new m_PhanCongModel();
        $db = \Config\Database::connect();
        $db->transStart();

        foreach ($updates as $assignment) {
            $dayHocId = $assignment['day_hoc_id'] ?? null;
            $phanCongId = $assignment['phan_cong_id'] ?? null;
            $magv = $assignment['magv'] ?? null;

            if (empty($dayHocId)) continue;

            // Case 1: Un-assigning a teacher
            if (empty($magv)) {
                if (!empty($phanCongId)) {
                    $phanCongModel->delete($phanCongId);
                }
            } 
            // Case 2: Assigning a new teacher or changing assignment
            else {
                $data = [
                    'day_hoc_id' => $dayHocId,
                    'magv' => $magv,
                ];
                
                if (!empty($phanCongId)) {
                    // Update existing assignment
                    $phanCongModel->update($phanCongId, $data);
                } else {
                    // Create new assignment
                    $phanCongModel->insert($data);
                }
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->failServerError('Giao dịch thất bại, không thể lưu phân công.');
        }

        return $this->respondUpdated(['status' => 'success', 'message' => 'Phân công đã được cập nhật.']);
    }
}
