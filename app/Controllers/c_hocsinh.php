<?php

namespace App\Controllers;

use App\Models\m_HocSinhModel;
use App\Models\m_NguoiDungModel;

class c_hocsinh extends BaseController
{
    public function v_index()
    {
        $session = session();
        if (!$session->get('logged_in') || $session->get('role') !== 'hocsinh') {
            return redirect()->to(site_url('login'))->with('error','Vui lòng đăng nhập với tư cách học sinh để truy cập trang này');
        }
        
        $hoc_sinh_id = $session->get('chu_so_huu_id');

        if (!$hoc_sinh_id) {
            return redirect()->to(site_url('login'))->with('error', 'Không tìm thấy thông tin học sinh liên kết.');
        }

        $hocSinhModel = new m_HocSinhModel();
        $sinhvien = $hocSinhModel->find($hoc_sinh_id);

        if (!$sinhvien) {
            return redirect()->to(site_url('login'))->with('error', 'Thông tin học sinh không tồn tại.');
        }

        $data['sinhvien'] = $sinhvien;
        return view('hocsinh/v_index', $data);
    }
}
