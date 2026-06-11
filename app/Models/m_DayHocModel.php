<?php

namespace App\Models;

use CodeIgniter\Model;

class m_DayHocModel extends Model
{
    protected $table = "day_hoc";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        "mamon",
        "malop",
        "nam_hoc",
        "hoc_ky",
        "ngay_bat_dau",
        "ngay_ket_thuc",
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
