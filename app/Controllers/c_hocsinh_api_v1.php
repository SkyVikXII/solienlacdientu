<?php

namespace App\Controllers;

use App\Models\m_HocSinhModel;
use App\Models\m_DiemModel;
use App\Models\m_MonHocModel;
use App\Models\m_DayHocModel; // Added for joining
use App\Models\m_LopModel; // Added for joining
use App\Models\m_GiaoVienModel; // Added for student API
use CodeIgniter\RESTful\ResourceController;

class c_hocsinh_api_v1 extends ResourceController
{
    protected $format    = 'json';

    public function get_diem_by_hocsinh() // Renamed from get_diem
    {
        $session = session();
        if (!$session->get('logged_in') || $session->get('role') !== 'hocsinh') {
            return $this->failUnauthorized('Vui lòng đăng nhập với tư cách học sinh để xem điểm.');
        }

        $hoc_sinh_id = $session->get('chu_so_huu_id');

        if (!$hoc_sinh_id) {
            return $this->failNotFound('Không tìm thấy thông tin học sinh được liên kết với tài khoản của bạn.');
        }

        $hocSinhModel = new m_HocSinhModel();
        $sinhvien = $hocSinhModel->find($hoc_sinh_id); // Find by ID, returns array with 'mahs'

        if (!$sinhvien) {
            return $this->failNotFound('Thông tin học sinh không tồn tại.');
        }

        $diemModel = new m_DiemModel();
        
        $diem_data = $diemModel->select('diem.*, mon_hoc.ten_mon, mon_hoc.diem_cau_truc, lop.malop, lop.ten_lop, day_hoc.nam_hoc, day_hoc.hoc_ky, giao_vien.ho as gv_ho, giao_vien.ten as gv_ten')
            ->join('day_hoc', 'day_hoc.id = diem.day_hoc_id')
            ->join('phan_cong', 'phan_cong.day_hoc_id = day_hoc.id', 'left')
            ->join('giao_vien', 'giao_vien.magv = phan_cong.magv', 'left')
            ->join('mon_hoc', 'mon_hoc.mamon = day_hoc.mamon')
            ->join('lop', 'lop.malop = day_hoc.malop')
            ->join('khoa', 'khoa.makhoa = lop.makhoa') // Join with khoa
            ->where('diem.mahs', $sinhvien['mahs'])
            ->where('khoa.matruong', $session->get('ma_truong')) // Filter by school
            ->orderBy('day_hoc.nam_hoc', 'DESC')
            ->orderBy('day_hoc.hoc_ky', 'ASC')
            ->findAll();

        foreach ($diem_data as &$diem) {
            if (isset($diem['diem_chi_tiet']) && is_string($diem['diem_chi_tiet'])) {
                $diem['diem_chi_tiet'] = json_decode($diem['diem_chi_tiet'], true);
            }
            if (isset($diem['diem_cau_truc']) && is_string($diem['diem_cau_truc'])) {
                $diem['diem_cau_truc'] = json_decode($diem['diem_cau_truc'], true);
            }

            // Calculate diem_tong_hop on the fly
            if (is_array($diem['diem_chi_tiet']) && is_array($diem['diem_cau_truc'])) {
                $scores = [];
                $diem_cau_truc_map = array_column($diem['diem_cau_truc'], null, 'id');
                
                foreach ($diem['diem_chi_tiet'] as $score_item) {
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
                    $diem_tong_hop = ((($avg_tx + ($avg_dk * 2)) / 3) * 0.4) + ($thi_score * 0.6);
                    $diem['diem_tong_hop'] = round($diem_tong_hop, 2);
                } else {
                    $diem['diem_tong_hop'] = null;
                }

            } else {
                 $diem['diem_tong_hop'] = null;
            }
        }

        $data['sinhvien'] = $sinhvien;
        $data['diem'] = $diem_data; // Return raw data, grouping will be done in frontend

        return $this->respond($data);
    }

    // Public API to list all DayHoc
    public function listAllDayHoc()
    {
        $session = session();
        if (!$session->get('logged_in') || $session->get('role') !== 'hocsinh') {
            return $this->failUnauthorized('Vui lòng đăng nhập với tư cách học sinh.');
        }
        $ma_truong = $session->get('ma_truong');

        $dayHocModel = new m_DayHocModel();
        return $this->respond($dayHocModel
            ->join('lop', 'lop.malop = day_hoc.malop')
            ->join('khoa', 'khoa.makhoa = lop.makhoa')
            ->where('khoa.matruong', $ma_truong)
            ->findAll());
    }

    // Public API to list all MonHoc
    public function listAllMonHoc()
    {
        $session = session();
        if (!$session->get('logged_in') || $session->get('role') !== 'hocsinh') {
            return $this->failUnauthorized('Vui lòng đăng nhập với tư cách học sinh.');
        }
        $ma_truong = $session->get('ma_truong');

        $monHocModel = new m_MonHocModel();
        return $this->respond($monHocModel->where('matruong', $ma_truong)->findAll());
    }

    // Public API to list all Lop
    public function listAllLop()
    {
        $session = session();
        if (!$session->get('logged_in') || $session->get('role') !== 'hocsinh') {
            return $this->failUnauthorized('Vui lòng đăng nhập với tư cách học sinh.');
        }
        $ma_truong = $session->get('ma_truong');

        $lopModel = new m_LopModel();
        return $this->respond($lopModel
            ->join('khoa', 'khoa.makhoa = lop.makhoa')
            ->where('khoa.matruong', $ma_truong)
            ->findAll());
    }

    // Public API to list all GiaoVien
    public function listAllGiaoVien()
    {
        $session = session();
        if (!$session->get('logged_in') || $session->get('role') !== 'hocsinh') {
            return $this->failUnauthorized('Vui lòng đăng nhập với tư cách học sinh.');
        }
        $ma_truong = $session->get('ma_truong');

        $giaoVienModel = new m_GiaoVienModel();
        return $this->respond($giaoVienModel
            ->join('khoa', 'khoa.makhoa = giao_vien.makhoa')
            ->where('khoa.matruong', $ma_truong)
            ->findAll());
    }
}
