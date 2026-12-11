<?php

use App\Controllers\TodoController;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', [TodoController::class, 'index']);
$routes->post('todos', [TodoController::class, 'store']);
$routes->post('todos/(:num)/toggle', [TodoController::class, 'toggle/$1']);
$routes->post('todos/(:num)/delete', [TodoController::class, 'delete/$1']);
