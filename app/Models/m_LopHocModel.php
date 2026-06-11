<?php

namespace App\Models;

use CodeIgniter\Model;

class m_LopHocModel extends Model
{
    protected $table = "lop_hoc";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        "mahs",
        "malop",
        "trang_thai",
        "ngay_bat_dau",
        "ngay_ket_thuc",
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
