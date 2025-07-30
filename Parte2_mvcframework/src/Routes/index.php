<?php
use App\Router;
use App\Controllers\HomeController;
use App\Controllers\ProductoController;

$router = new Router();

$router->get('/', HomeController::class, 'index');
$router->get('/dashboard', HomeController::class, 'dashboard');

$router->get('/producto/', ProductoController::class, 'index');
$router->get('/producto/create', ProductoController::class, 'create');
$router->post('/producto/save', ProductoController::class, 'save');
$router->post('/producto/baja', ProductoController::class, 'baja');
$router->post('/producto/edit', ProductoController::class, 'edit');

$router->dispatch();
