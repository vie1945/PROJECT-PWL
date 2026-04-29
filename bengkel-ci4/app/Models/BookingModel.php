<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table = 'bookings';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'vehicle_id', 'service_id', 'mechanic_id', 'booking_date', 'booking_time', 'status', 'complaint', 'diagnosis', 'total_price', 'created_at', 'updated_at'];
    protected $useTimestamps = false;

    public function getBookingsWithDetails()
    {
        return $this->select('bookings.*, users.name as customer_name, vehicles.plat_no, vehicles.merk, services.name as service_name, mechanics.name as mechanic_name')
            ->join('users', 'users.id = bookings.user_id')
            ->join('vehicles', 'vehicles.id = bookings.vehicle_id')
            ->join('services', 'services.id = bookings.service_id')
            ->join('users as mechanics', 'mechanics.id = bookings.mechanic_id', 'left')
            ->find();
    }

    public function getCustomerBookings($userId)
    {
        return $this->select('bookings.*, vehicles.plat_no, vehicles.merk, services.name as service_name')
            ->join('vehicles', 'vehicles.id = bookings.vehicle_id')
            ->join('services', 'services.id = bookings.service_id')
            ->where('bookings.user_id', $userId)
            ->orderBy('bookings.booking_date', 'DESC')
            ->find();
    }

    public function getMechanicBookings($mechanicId)
    {
        return $this->select('bookings.*, users.name as customer_name, vehicles.plat_no, vehicles.merk, services.name as service_name')
            ->join('users', 'users.id = bookings.user_id')
            ->join('vehicles', 'vehicles.id = bookings.vehicle_id')
            ->join('services', 'services.id = bookings.service_id')
            ->where('bookings.mechanic_id', $mechanicId)
            ->orderBy('bookings.booking_date', 'ASC')
            ->find();
    }
}