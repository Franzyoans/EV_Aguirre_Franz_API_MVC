<?php

namespace App\Controllers\Web;

use Core\Auth;
use Core\View;
use PDO;

/**
 * Controlador base de las vistas web.
 */
abstract class WebController
{
    public function __construct(protected PDO $db)
    {
    }

    /** Las vistas internas exigen sesión iniciada. */
    protected function requerirSesion(): void
    {
        Auth::requerir();
    }

    /** Los formularios POST deben traer el token CSRF válido. */
    protected function verificarCsrf(): void
    {
        if (!Auth::csrfValido($_POST['_token'] ?? null)) {
            View::render('errors/404', ['titulo' => 'La sesión del formulario expiró. Vuelva a intentarlo.'], null, 419);
        }
    }

    /** Muestra una vista dentro del layout del panel. */
    protected function vista(string $vista, array $datos = []): never
    {
        View::render($vista, $datos + ['usuario' => Auth::usuario()]);
    }
}
