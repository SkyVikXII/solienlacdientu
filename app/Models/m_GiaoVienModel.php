<?php

namespace App\Models;

use CodeIgniter\Model;

class m_GiaoVienModel extends Model
{
    protected $table = "giao_vien";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        "magv",
        "ho",
        "ten",
        "ngay_sinh",
        "gioi_tinh",
        "diachi",
        "email",
        "sdt",
        "makhoa",
        "trang_thai",
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}