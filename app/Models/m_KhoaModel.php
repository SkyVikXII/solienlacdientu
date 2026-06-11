<?php

namespace App\Models;

use CodeIgniter\Model;

class m_KhoaModel extends Model
{
    protected $table = "khoa";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        "makhoa",
        "ten_khoa",
        "magv",
        "matruong",
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}