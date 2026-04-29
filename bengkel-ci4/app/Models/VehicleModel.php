<?php

namespace App\Models;

use CodeIgniter\Model;

class VehicleModel extends Model
{
    protected $table = 'vehicles';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'plat_no', 'merk', 'tipe', 'tahun', 'created_at'];
    protected $useTimestamps = false;

    public function getUserVehicles($userId)
    {
        return $this->where('user_id', $userId)->find();
    }
}