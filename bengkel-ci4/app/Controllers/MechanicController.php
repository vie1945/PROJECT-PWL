<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\UserModel;

class MechanicController extends BaseController
{
    protected $bookingModel;
    protected $userModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $mechanicId = session()->get('userId');
        $data['bookings'] = $this->bookingModel->getMechanicBookings($mechanicId);
        return view('mechanic/jobs', $data);
    }

    public function updateJob()
    {
        $bookingId = $this->request->getPost('booking_id');
        $status = $this->request->getPost('status');
        $diagnosis = $this->request->getPost('diagnosis');
        $totalPrice = $this->request->getPost('total_price');
        
        $data = [
            'status' => $status,
            'diagnosis' => $diagnosis,
            'total_price' => $totalPrice
        ];
        
        $this->bookingModel->update($bookingId, $data);
        
        return redirect()->to('/mechanic/jobs')->with('success', 'Job updated');
    }
}