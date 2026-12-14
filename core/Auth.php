<?php

namespace Core;

/**
 * Manejo de sesión de usuario: inicio/cierre de sesión, protección de vistas y token CSRF.
 */
class Auth
{
    public static function iniciarSesion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_name('YOAPOINT_SESION');
            session_set_cookie_params([
                'lifetime' => 0,          // la cookie muere al cerrar el navegador
                'path'     => '/',
                'httponly' => true,       // JavaScript no puede leer la cookie
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    /** Guarda al usuario en la sesión (y cambia el id para evitar fijación de sesión). */
    public static function login(array $usuario): void
    {
        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'id'     => (int) $usuario['id_usuario'],
            'nombre' => $usuario['nombre'],
            'correo' => $usuario['correo'],
            'rol'    => $usuario['rol'],
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function check(): bool
    {
        return isset($_SESSION['usuario']);
    }

    public static function usuario(): ?array
    {
        return $_SESSION['usuario'] ?? null;
    }

    public static function esAdmin(): bool
    {
        return (self::usuario()['rol'] ?? '') === 'ADMIN';
    }

    /** Protege las vistas internas: si no hay sesión, redirige al login. */
    public static function requerir(): void
    {
        if (!self::check()) {
            flash('error', 'Debe iniciar sesión para continuar.');
            redirigir('login');
        }
    }

    public static function tokenCsrf(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf'];
    }

    public static function csrfValido(?string $token): bool
    {
        return is_string($token) && hash_equals($_SESSION['csrf'] ?? '', $token);
    }
}
