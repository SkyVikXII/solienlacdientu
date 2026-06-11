<?php

namespace App\Models;

use CodeIgniter\Model;

class m_PhuHuynhModel extends Model
{
    protected $table = "phu_huynh";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        "maphuhuynh",
        "ho",
        "ten",
        "ngay_sinh",
        "gioi_tinh",
        "sdt",
        "email",
        "mahs",
        "quan_he",
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}