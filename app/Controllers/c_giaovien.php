<?php

namespace App\Controllers;

use App\Models\m_HocSinhModel;
use App\Models\m_GiaoVienModel;
use App\Models\m_LopModel;
use App\Models\m_KhoaModel;
use App\Models\m_MonHocModel;
use App\Models\m_NguoiDungModel;


class c_giaovien extends BaseController
{
    public function v_index()
    {
        $session = session();
        if (!$session->get('logged_in') || $session->get('role') !== 'giaovien') {
            return redirect()->to(site_url('login'))->with('error','Vui lòng đăng nhập với tư cách giáo viên để truy cập trang này');
        }
        
        $giao_vien_id = $session->get('chu_so_huu_id'); 

        if (!$giao_vien_id) {
            return redirect()->to(site_url('login'))->with('error', 'Không tìm thấy thông tin giáo viên liên kết.');
        }

        $giaoVienModel = new m_GiaoVienModel(); 
        $giaovien = $giaoVienModel->find($giao_vien_id); 

        if (!$giaovien) {
            return redirect()->to(site_url('login'))->with('error', 'Thông tin giáo viên không tồn tại.');
        }

        $data['giaovien'] = $giaovien;
        $khoaModel = new m_KhoaModel();
        $data['khoa'] = $khoaModel->where('magv',$giaovien['magv'])->findAll();
        return view('giaovien/v_index', $data);
    }
}