<?php

namespace App\Models;

use CodeIgniter\Model;

class m_TruongModel extends Model
{
    protected $table = "truong";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        "ma",
        "ten",
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
