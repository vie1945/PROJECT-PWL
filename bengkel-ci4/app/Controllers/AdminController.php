<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\ServiceModel;
use App\Models\UserModel;
use App\Models\CategoryModel;

class AdminController extends BaseController
{
    protected $bookingModel;
    protected $serviceModel;
    protected $userModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->serviceModel = new ServiceModel();
        $this->userModel = new UserModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data = [
            'total_bookings' => $this->bookingModel->countAll(),
            'pending_bookings' => $this->bookingModel->where('status', 'pending')->countAllResults(),
            'process_bookings' => $this->bookingModel->where('status', 'process')->countAllResults(),
            'done_bookings' => $this->bookingModel->where('status', 'done')->countAllResults(),
            'total_services' => $this->serviceModel->countAll(),
            'total_customers' => $this->userModel->where('role', 'customer')->countAllResults(),
            'total_mechanics' => $this->userModel->where('role', 'mechanic')->countAllResults(),
        ];
        return view('admin/dashboard', $data);
    }

    public function manageBookings()
    {
        $data['bookings'] = $this->bookingModel->getBookingsWithDetails();
        return view('admin/bookings', $data);
    }

    public function updateBookingStatus()
    {
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');
        
        $this->bookingModel->update($id, ['status' => $status]);
        return redirect()->to('/admin/bookings')->with('success', 'Status updated');
    }

    public function assignMechanic()
    {
        $bookingId = $this->request->getPost('booking_id');
        $mechanicId = $this->request->getPost('mechanic_id');
        
        $this->bookingModel->update($bookingId, [
            'mechanic_id' => $mechanicId,
            'status' => 'confirmed'
        ]);
        
        return redirect()->to('/admin/bookings')->with('success', 'Mekanik ditugaskan');
    }

    public function services()
    {
        $data['services'] = $this->serviceModel->getServicesWithCategory();
        $data['categories'] = $this->categoryModel->findAll();
        return view('admin/services', $data);
    }

    public function addService()
    {
        $data = $this->request->getPost();
        $data['is_active'] = 1;
        $this->serviceModel->insert($data);
        
        return redirect()->to('/admin/services')->with('success', 'Layanan ditambahkan');
    }

    public function deleteService($id)
    {
        $this->serviceModel->delete($id);
        return redirect()->to('/admin/services')->with('success', 'Layanan dihapus');
    }

    public function deleteBooking($id)
    {
        $this->bookingModel->delete($id);
        return redirect()->to('/admin/bookings')->with('success', 'Booking dihapus');
    }

    public function customers()
    {
        $data['customers'] = $this->userModel->where('role', 'customer')->findAll();
        return view('admin/customers', $data);
    }

    public function mechanics()
    {
        $data['mechanics'] = $this->userModel->where('role', 'mechanic')->findAll();
        return view('admin/mechanics', $data);
    }
}