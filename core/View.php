<?php

namespace Core;

/**
 * Motor de vistas: carga una plantilla de app/Views dentro de un layout.
 */
class View
{
    public static function render(string $vista, array $datos = [], ?string $layout = 'layouts/app', int $estado = 200): never
    {
        http_response_code($estado);
        header('Content-Type: text/html; charset=utf-8');

        extract($datos, EXTR_SKIP);

        ob_start();
        require BASE_PATH . "/app/Views/{$vista}.php";
        $contenido = ob_get_clean();

        if ($layout) {
            require BASE_PATH . "/app/Views/{$layout}.php";
        } else {
            echo $contenido;
        }

        unset($_SESSION['viejo'], $_SESSION['errores']);
        exit;
    }
}
