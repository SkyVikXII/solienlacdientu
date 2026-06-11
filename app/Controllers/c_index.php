<?php

namespace App\Controllers;

class c_index extends BaseController
{
    public function index(): string
    {
        return view('v_index');
    }
        public function v_tinhnang()
    {
        return view('v_tinhnang');
    }
    public function v_gioithieu()
    {
        return view('v_gioithieu');
    }
    public function v_dieukhoan()
    {
        return view('v_dieukhoan');
    }

    public function v_huongdan()
    {
        return view('v_huongdan');
    }

    public function v_lienhe()
    {
        return view('v_lienhe');
    }
}
