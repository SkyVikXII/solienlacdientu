<?php

namespace App\Models;

use CodeIgniter\Model;

class m_LopModel extends Model
{
    protected $table = "lop";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        "malop",
        "ten_lop",
        "magv",
        "ngay_bat_dau",
        "ngay_ket_thuc",
        "trang_thai",
        "makhoa",
        "ma_truong",
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}