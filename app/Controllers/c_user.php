<?php

namespace App\Controllers;

use App\Models\m_NguoiDungModel;
use App\Models\m_HocSinhModel;
use App\Models\m_GiaoVienModel;
use App\Models\m_TruongModel;
use CodeIgniter\Controller;

class c_user extends Controller
{
    public function v_login()
    {
        $session = session();
        if ($session->get('logged_in')) {
            $role = $session->get('role');
            if ($role === 'admin') {
                return redirect()->to('/admin');
            } elseif ($role === 'hocsinh') {
                return redirect()->to('/hocsinh');
            } elseif ($role === 'giaovien') {
                return redirect()->to('/giaovien');
            }
            return redirect()->to('/');
        }
        return view('user/v_login');
    }

    public function v_user()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Vui lòng đăng nhập để truy cập trang này');
        }
        
        $userModel = new m_NguoiDungModel();
        $user = $userModel->find($session->get('user_id'));
        
        if(!$user) {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'User not found.');
        }

        $owner_details = null;
        if ($user['loai_chu_so_huu'] === 'hoc_sinh' && $user['chu_so_huu_id']) {
            $hocSinhModel = new m_HocSinhModel();
            $owner_details = $hocSinhModel->find($user['chu_so_huu_id']); // Still uses ID from nguoi_dung, then access mahs
        } elseif ($user['loai_chu_so_huu'] === 'giao_vien' && $user['chu_so_huu_id']) {
            $giaoVienModel = new m_GiaoVienModel();
            $owner_details = $giaoVienModel->find($user['chu_so_huu_id']); // Still uses ID from nguoi_dung, then access magv
        }

        $data['user'] = $user;
        $data['owner'] = $owner_details;

        return view('user/v_index', $data);
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $model = new m_NguoiDungModel();
        $user = $model->where('ten_dang_nhap', $username)->first();

        if ($user) {
            if (password_verify($password, $user['mat_khau_hash'])) {
                $ma = null;
                $ma_truong = null;

                if ($user['loai_chu_so_huu'] === 'hoc_sinh') {
                    $hocSinhModel = new m_HocSinhModel();
                    $student = $hocSinhModel->find($user['chu_so_huu_id']);
                    if ($student) {
                        $ma = $student['mahs'];
                        $ma_truong = $student['ma_truong']; // Directly get ma_truong from hoc_sinh
                    }
                } elseif ($user['loai_chu_so_huu'] === 'giao_vien') {
                    $giaoVienModel = new m_GiaoVienModel();
                    $teacher = $giaoVienModel->find($user['chu_so_huu_id']);
                    if ($teacher) {
                        $ma = $teacher['magv'];
                        // Find ma_truong through khoa
                        if ($teacher['makhoa']) {
                            $db = \Config\Database::connect();
                            $builder = $db->table('khoa');
                            $school_query = $builder->select('truong.ma')
                                ->join('truong', 'truong.ma = khoa.matruong')
                                ->where('khoa.makhoa', $teacher['makhoa'])
                                ->limit(1)
                                ->get()->getRowArray();
                            if ($school_query) {
                                $ma_truong = $school_query['ma'];
                            }
                        }
                    }
                } elseif ($user['vai_tro'] === 'bgh') {
                    $truongModel = new m_TruongModel();
                    $truong = $truongModel->find($user['chu_so_huu_id']);
                    if ($truong) {
                        $ma_truong = $truong['ma'];
                    }
                } elseif ($user['vai_tro'] === 'admin') {
                    $ma_truong = null; // Admin users are not associated with a specific school
                }

                $session = session();
                $session->set([
                    'user_id' => $user['id'],
                    'username' => $user['ten_dang_nhap'],
                    'role' => $user['vai_tro'],
                    'chu_so_huu_id' => $user['chu_so_huu_id'],
                    'ma' => $ma,
                    'ma_truong' => $ma_truong,
                    'logged_in' => true
                ]);

                switch ($user['vai_tro']) {
                    case 'admin':
                        return redirect()->to('admin/');
                    case 'bgh':
                        return redirect()->to('bgh/');
                    case 'giaovien':
                        return redirect()->to('giaovien/');
                    case 'hocsinh':
                        return redirect()->to('hocsinh/');
                    default:
                        return redirect()->to('/');
                }
            } else {
                return redirect()->back()->with('error', 'Sai mật khẩu');
            }
        } else {
            return redirect()->back()->with('error', 'Tài khoản không tồn tại');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }

    public function v_register()
    {
        if (session()->get('logged_in')) {
            return redirect()->back();
        }
        return view('user/v_register');
    }

    public function register()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $repassword = $this->request->getPost('repassword');
        
        if ($password !== $repassword) {
            return redirect()->back()->withInput()->with('error', 'Mật khẩu không khớp.');
        }

        $role = $this->request->getPost('role');
        $ma = $this->request->getPost('ma');

        $rules = [
            'username' => 'required|is_unique[nguoi_dung.ten_dang_nhap]',
            'password' => 'required|min_length[6]',
            'role' => 'required|in_list[user,hocsinh,giaovien]',
        ];

        if ($role === 'hocsinh' || $role === 'giaovien') {
            $rules['ma'] = 'required';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new m_NguoiDungModel();
        $chu_so_huu_id = null;
        $loai_chu_so_huu = 'none';
        $resolved_role = 'user'; // Default for generic user

        if ($role === 'hocsinh') {
            $hocSinhModel = new m_HocSinhModel();
            $hocsinh = $hocSinhModel->where('mahs', $ma)->first();
            if (!$hocsinh) {
                return redirect()->back()->withInput()->with('error', 'Mã học sinh không tồn tại.');
            }
            $existingUser = $userModel->where('loai_chu_so_huu', 'hoc_sinh')->where('chu_so_huu_id', $hocsinh['id'])->first();
            if ($existingUser) {
                return redirect()->back()->withInput()->with('error', 'Học sinh này đã có tài khoản.');
            }
            $chu_so_huu_id = $hocsinh['id'];
            $loai_chu_so_huu = 'hoc_sinh';
            $resolved_role = 'hocsinh';
        } elseif ($role === 'giaovien') {
            $giaoVienModel = new m_GiaoVienModel();
            $giaovien = $giaoVienModel->where('magv', $ma)->first();
            if (!$giaovien) {
                return redirect()->back()->withInput()->with('error', 'Mã giáo viên không tồn tại.');
            }
            $existingUser = $userModel->where('loai_chu_so_huu', 'giao_vien')->where('chu_so_huu_id', $giaovien['id'])->first();
            if ($existingUser) {
                return redirect()->back()->withInput()->with('error', 'Giáo viên này đã có tài khoản.');
            }
            $chu_so_huu_id = $giaovien['id'];
            $loai_chu_so_huu = 'giao_vien';
            $resolved_role = 'giaovien'; // Changed from 'gvbm'
        }
        // If role is 'user', chu_so_huu_id and loai_chu_so_huu remain null/none, resolved_role remains 'user'
        

        $userData = [
            'ten_dang_nhap' => $username,
            'mat_khau_hash' => password_hash($password, PASSWORD_DEFAULT),
            'vai_tro' => $resolved_role,
            'loai_chu_so_huu' => $loai_chu_so_huu,
            'chu_so_huu_id' => $chu_so_huu_id,
            'trang_thai' => 'active',
        ];

        if ($userModel->insert($userData)) {
            return redirect()->to('/login')->with('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
        } else {
            return redirect()->back()->withInput()->with('error', 'Đăng ký thất bại. Vui lòng thử lại hoặc liên hệ quản trị viên.');
        }
    }
}