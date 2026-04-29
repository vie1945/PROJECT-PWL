<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\ServiceModel;
use App\Models\VehicleModel;
use App\Models\CategoryModel;

class CustomerController extends BaseController
{
    protected $bookingModel;
    protected $serviceModel;
    protected $vehicleModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->serviceModel = new ServiceModel();
        $this->vehicleModel = new VehicleModel();
        $this->categoryModel = new CategoryModel();
    }

    public function addBooking()
    {
        $userId = session()->get('userId');
        $data['vehicles'] = $this->vehicleModel->getUserVehicles($userId);
        $data['categories'] = $this->categoryModel->findAll();
        $data['services'] = $this->serviceModel->where('is_active', 1)->findAll();
        return view('customer/book', $data);
    }

    public function getServicesByCategory()
    {
        $categoryId = $this->request->getGet('category_id');
        $services = $this->serviceModel->getServicesByCategory($categoryId);
        return json_encode($services);
    }

    public function createBooking()
    {
        $userId = session()->get('userId');
        $data = [
            'user_id' => $userId,
            'vehicle_id' => $this->request->getPost('vehicle_id'),
            'service_id' => $this->request->getPost('service_id'),
            'booking_date' => $this->request->getPost('booking_date'),
            'booking_time' => $this->request->getPost('booking_time'),
            'complaint' => $this->request->getPost('complaint'),
            'status' => 'pending'
        ];
        
        $this->bookingModel->insert($data);
        
        return redirect()->to('/customer/history')->with('success', 'Booking berhasil dibuat');
    }

    public function history()
    {
        $userId = session()->get('userId');
        $data['bookings'] = $this->bookingModel->getCustomerBookings($userId);
        return view('customer/history', $data);
    }

    public function myVehicles()
    {
        $userId = session()->get('userId');
        $data['vehicles'] = $this->vehicleModel->getUserVehicles($userId);
        return view('customer/vehicles', $data);
    }

    public function addVehicle()
    {
        $userId = session()->get('userId');
        $data = [
            'user_id' => $userId,
            'plat_no' => $this->request->getPost('plat_no'),
            'merk' => $this->request->getPost('merk'),
            'tipe' => $this->request->getPost('tipe'),
            'tahun' => $this->request->getPost('tahun')
        ];
        
        $this->vehicleModel->insert($data);
        
        return redirect()->to('/customer/book')->with('success', 'Kendaraan ditambahkan');
    }
}