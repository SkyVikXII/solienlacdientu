<?php

namespace App\Models;

use CodeIgniter\Model;

class m_HocSinhModel extends Model
{
    protected $table = "hoc_sinh";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        "mahs",
        "ho",
        "ten",
        "ngay_sinh",
        "gioi_tinh",
        "diachi",
        "email",
        "trang_thai",
        "ma_truong",
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}