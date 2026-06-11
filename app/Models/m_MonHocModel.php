<?php

namespace App\Models;

use CodeIgniter\Model;

class m_MonHocModel extends Model
{
    protected $table = "mon_hoc";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        "mamon",
        "ten_mon",
        "so_tin_chi",
        "matruong",
        "diem_cau_truc",
    ];



    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}