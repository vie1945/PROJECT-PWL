<?php
$routes->get('/', 'Auth::index');
$routes->get('/login', 'Auth::index');
$routes->post('/auth/login', 'Auth::loginProcess');
$routes->get('/logout', 'Auth::logout');

// Grup Admin
$routes->group('admin', ['filter' => 'role:admin'], function($routes) {
    $routes->get('dashboard', 'AdminController::index');
    $routes->get('bookings', 'AdminController::manageBookings');
    $routes->get('deleteBooking/(:num)', 'AdminController::deleteBooking/$1');
    $routes->post('updateBookingStatus', 'AdminController::updateBookingStatus');
    $routes->post('assignMechanic', 'AdminController::assignMechanic');
    $routes->get('services', 'AdminController::services');
    $routes->post('addService', 'AdminController::addService');
    $routes->get('deleteService/(:num)', 'AdminController::deleteService/$1');
    $routes->get('customers', 'AdminController::customers');
    $routes->get('mechanics', 'AdminController::mechanics');
});

// Grup Customer
$routes->group('customer', ['filter' => 'role:customer'], function($routes) {
    $routes->get('book', 'CustomerController::addBooking');
    $routes->get('getServicesByCategory', 'CustomerController::getServicesByCategory');
    $routes->post('createBooking', 'CustomerController::createBooking');
    $routes->post('addVehicle', 'CustomerController::addVehicle');
    $routes->get('history', 'CustomerController::history');
    $routes->get('myVehicles', 'CustomerController::myVehicles');
});

// Grup Mechanic
$routes->group('mechanic', ['filter' => 'role:mechanic'], function($routes) {
    $routes->get('jobs', 'MechanicController::index');
    $routes->post('updateJob', 'MechanicController::updateJob');
});

// Error pages
$routes->get('/unauthorized', 'Auth::unauthorized');

$routes->get('/tes', function() {
    return 'BINGO! ROUTING CI4 SAYA BERJALAN NORMAL!';
});