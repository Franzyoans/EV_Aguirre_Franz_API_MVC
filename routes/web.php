<?php

/**
 * Rutas web (vistas con sesión). Variables disponibles: $router y $db.
 */

use App\Controllers\Web\AuthController;
use App\Controllers\Web\ClienteWebController;
use App\Controllers\Web\DashboardController;
use App\Controllers\Web\PedidoWebController;
use App\Controllers\Web\ProductoWebController;
use Core\Auth;

$auth = new AuthController($db);
$dash = new DashboardController($db);
$prod = new ProductoWebController($db);
$ped  = new PedidoWebController($db);
$cli  = new ClienteWebController($db);

// Inicio: según haya sesión o no
$router->get('/', fn() => redirigir(Auth::check() ? 'dashboard' : 'login'));

// Autenticación
$router->get('/login',   fn() => $auth->mostrarLogin());
$router->post('/login',  fn() => $auth->login());
$router->post('/logout', fn() => $auth->logout());

// Dashboard
$router->get('/dashboard', fn() => $dash->index());

// Productos (CRUD)
$router->get('/productos',                fn()    => $prod->index());
$router->get('/productos/crear',          fn()    => $prod->crear());
$router->post('/productos',               fn()    => $prod->guardar());
$router->get('/productos/{id}/editar',    fn($id) => $prod->editar($id));
$router->post('/productos/{id}',          fn($id) => $prod->actualizar($id));
$router->post('/productos/{id}/eliminar', fn($id) => $prod->eliminar($id));

// Pedidos y clientes (consulta)
$router->get('/pedidos',      fn()    => $ped->index());
$router->get('/pedidos/{id}', fn($id) => $ped->ver($id));
$router->get('/clientes',     fn()    => $cli->index());
