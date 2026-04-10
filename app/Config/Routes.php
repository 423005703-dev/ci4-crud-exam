<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', function(){
    if (session()->get('user')) {
        return redirect()->to('/profile');
    }
    return redirect()->to('/login');
});

// Registration
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::attemptRegister');

// Login & Logout
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/logout', 'AuthController::logout');

// Protected routes 
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('profile', 'ProfileController::show');     // [cite: 61, 62]
    $routes->get('profile/edit', 'ProfileController::edit'); // [cite: 63, 64]
    $routes->post('profile/update', 'ProfileController::update'); // [cite: 65]
});

    $routes->get('records/create', 'RecordsController::create');
    $routes->post('records/store', 'RecordsController::store');  
    

// Landing page logic
$routes->get('/', function(){
    return session()->get('user') ? redirect()->to('profile') : redirect()->to('login');
});