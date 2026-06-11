<?php

namespace App\Models;

use CodeIgniter\Model;

class m_NguoiDungModel extends Model
{
    protected $table = "nguoi_dung";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        "ten_dang_nhap",
        "mat_khau_hash",
        "vai_tro",
        "loai_chu_so_huu",
        "chu_so_huu_id",
        "trang_thai",
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}