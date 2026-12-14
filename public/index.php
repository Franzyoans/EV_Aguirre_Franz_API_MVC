<?php
/**
 * Front controller: único punto de entrada (rutas web y rutas /api).
 */

// Con el servidor interno de PHP, los archivos estáticos (css, js) se sirven directamente
if (PHP_SAPI === 'cli-server') {
    $archivo = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($archivo)) {
        return false;
    }
}

require_once __DIR__ . '/../bootstrap.php';

use App\Middleware\CorsMiddleware;
use Config\Database;
use Core\Auth;
use Core\Router;

// Obtener la URI quitando la carpeta del proyecto (/yoapoint_api o /yoapoint_api/public)
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$carpetaPublic = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$carpetaProyecto = rtrim(str_replace('\\', '/', dirname($carpetaPublic)), '/');
$base = '';

foreach ([$carpetaPublic, $carpetaProyecto] as $candidata) {
    if ($candidata !== '' && ($uri === $candidata || str_starts_with($uri, $candidata . '/'))) {
        $base = $candidata;
        $uri = substr($uri, strlen($candidata)) ?: '/';
        break;
    }
}
define('BASE_URL', $base);

$esApi = str_starts_with($uri, '/api');

if ($esApi) {
    CorsMiddleware::handle();   // La API es JSON y no usa sesión
} else {
    Auth::iniciarSesion();      // Las vistas web sí usan sesión
}

// Conexión a la base de datos (si falla, el manejador global responde 500)
$db = (new Database())->connect();

$router = new Router();
require_once __DIR__ . '/../routes/api.php';
require_once __DIR__ . '/../routes/web.php';

$router->dispatch($_SERVER['REQUEST_METHOD'], $uri === '' ? '/' : $uri);
