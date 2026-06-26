<?php

use App\Helpers\Url;

$router->get('', 'DashboardController@index');
$router->get('dashboard', 'DashboardController@index');

// Auth
$router->get('login', 'AuthController@showLoginForm');
$router->post('login', 'AuthController@login');
$router->post('register', 'AuthController@register');
$router->get('logout', 'AuthController@logout');

// Inventory
$router->get('inventory', 'InventoryController@index');
$router->post('inventory', 'InventoryController@store');
$router->post('inventory/{id}/update', 'InventoryController@update');
$router->post('inventory/{id}/delete', 'InventoryController@destroy');
$router->delete('inventory/{id}/delete', 'InventoryController@destroy');

// Users (Admin)
$router->get('users', 'UserController@index');
$router->post('users', 'UserController@store');
$router->post('users/{id}/update', 'UserController@update');
$router->post('users/{id}/delete', 'UserController@destroy');
$router->delete('users/{id}/delete', 'UserController@destroy');

// Shipments
$router->get('shipments', 'ShipmentController@index');
$router->post('shipments', 'ShipmentController@store');

// Deductions
$router->get('deductions', 'DeductionController@index');
$router->post('deductions', 'DeductionController@store');

// Waste
$router->get('waste', 'WasteController@index');
$router->post('waste', 'WasteController@store');

// Reports
$router->get('reports/restock', 'ReportController@restock');
$router->get('reports/restock/pdf', 'ReportController@restockPdf');
$router->get('reports/waste-analytics', 'ReportController@wasteAnalytics');

// Audit (Admin)
$router->get('audit-logs', 'AuditController@index');
