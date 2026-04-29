<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table = 'services';
    protected $primaryKey = 'id';
    protected $allowedFields = ['category_id', 'name', 'price', 'description', 'estimated_time', 'is_active', 'created_at'];
    protected $useTimestamps = false;

    public function getServicesWithCategory()
    {
        return $this->select('services.*, categories.name as category_name')
            ->join('categories', 'categories.id = services.category_id')
            ->where('services.is_active', 1)
            ->find();
    }

    public function getServicesByCategory($categoryId)
    {
        return $this->where('category_id', $categoryId)
            ->where('is_active', 1)
            ->find();
    }
}