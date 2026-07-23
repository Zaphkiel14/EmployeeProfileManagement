<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\EmployeeController;
use App\Controllers\AuthController;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');


// PISMU


$routes->get('login', [AuthController::class, 'login'], ['as' => 'login']);
$routes->post('auth', [AuthController::class, 'auth'], ['as' => 'auth']);

$routes->group('PISMU', function ($routes) {
    $routes->get('dashboard', [EmployeeController::class, 'index'], ['as' => 'dashboard']);
    $routes->get('manage-employee', [EmployeeController::class, 'manage'], ['as' => 'manage-employee']);
    $routes->get('employees/create', [EmployeeController::class, 'create'], ['as' => 'employees.create']);
    $routes->post('employees/store', [EmployeeController::class, 'store'], ['as' => 'employees.store']);
    $routes->get('employees/edit/(:num)', [EmployeeController::class, 'edit/$1'], ['as' => 'employees.edit']);
    $routes->post('employees/update/(:num)', [EmployeeController::class, 'update/$1'], ['as' => 'employees.update']);
    $routes->get('employees/delete/(:num)', [EmployeeController::class, 'delete/$1'], ['as' => 'employees.delete']);
    $routes->get('employees/view/(:num)', [EmployeeController::class, 'view/$1'], ['as' => 'employees.view']);
});


