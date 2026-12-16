<?php

use CodeIgniter\Router\RouteCollection;

/* @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('employee','EmployeeController::index');
$routes->get('employee-add','EmployeeController::create');
$routes->post('employee_store','EmployeeController::store');
