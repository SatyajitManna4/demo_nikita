<?php

use CodeIgniter\Router\RouteCollection;

/* @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('employee','EmployeeController::index');
$routes->get('employee-add','EmployeeController::create');
$routes->post('employee_store','EmployeeController::store');
$routes->get('employee/edit/(:num)','EmployeeController::edit/$1');
$routes->put('employee/update/(:num)','EmployeeController::update/$1');
$routes->delete('employee/delete/(:num)','EmployeeController::delete/$1');



