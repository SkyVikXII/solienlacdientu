<?php

namespace App\Models;

use CodeIgniter\Model;

class m_PhanCongModel extends Model
{
    protected $table = "phan_cong";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        "magv",
        "day_hoc_id",
        "trang_thai",
        "ngay_bat_dau",
        "ngay_ket_thuc",
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
