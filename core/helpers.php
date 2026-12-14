<?php
/**
 * Funciones auxiliares para las vistas (escape de HTML, URLs, mensajes flash, etc.).
 */

/** Escapa texto para imprimirlo de forma segura en HTML (previene XSS). */
function e(mixed $valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

/** URL absoluta dentro del proyecto (respeta la carpeta de XAMPP). */
function url(string $ruta = ''): string
{
    return (defined('BASE_URL') ? BASE_URL : '') . '/' . ltrim($ruta, '/');
}

function asset(string $ruta): string
{
    return url('assets/' . ltrim($ruta, '/'));
}

/** Redirige a otra ruta del proyecto y termina la ejecución. */
function redirigir(string $ruta): never
{
    header('Location: ' . url($ruta));
    exit;
}

/** Guarda un mensaje para mostrarlo en la siguiente página. */
function flash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

function tomarFlash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $f;
}

/** Recuerda lo escrito en un formulario cuando hay errores de validación. */
function viejo(string $campo, mixed $defecto = ''): string
{
    return e($_SESSION['viejo'][$campo] ?? $defecto);
}

function soles(float|int|string|null $n): string
{
    return 'S/ ' . number_format((float) $n, 2);
}

/** Campo oculto con el token CSRF (todos los formularios POST lo incluyen). */
function campoCsrf(): string
{
    return '<input type="hidden" name="_token" value="' . e(\Core\Auth::tokenCsrf()) . '">';
}
