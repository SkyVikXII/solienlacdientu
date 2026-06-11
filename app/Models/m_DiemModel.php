<?php

namespace App\Models;

use CodeIgniter\Model;

class m_DiemModel extends Model
{
    protected $table = "diem";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        "mahs",
        "day_hoc_id",
        "diem_chi_tiet",
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    

}