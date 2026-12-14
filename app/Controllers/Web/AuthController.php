<?php

namespace App\Controllers\Web;

use App\Models\Usuario;
use Core\Auth;
use Core\View;
use PDO;

/**
 * Inicio y cierre de sesión.
 */
class AuthController extends WebController
{
    /** GET /login */
    public function mostrarLogin(): void
    {
        if (Auth::check()) {
            redirigir('dashboard');
        }
        View::render('auth/login', [], null);
    }

    /** POST /login: valida correo y clave contra la tabla usuarios. */
    public function login(): void
    {
        $this->verificarCsrf();

        $correo = trim($_POST['correo'] ?? '');
        $clave = $_POST['clave'] ?? '';

        $usuario = $this->buscarUsuario($correo);

        // Mismo mensaje para "no existe" y "clave incorrecta" (no revela qué falló)
        if (!$usuario || !$usuario['estado'] || !hash_equals($usuario['clave_hash'], hash('sha256', $clave))) {
            $_SESSION['viejo'] = ['correo' => $correo];
            flash('error', 'Correo o contraseña incorrectos.');
            redirigir('login');
        }

        Auth::login($usuario);
        redirigir('dashboard');
    }

    /** POST /logout */
    public function logout(): void
    {
        $this->verificarCsrf();
        Auth::logout();
        Auth::iniciarSesion();
        flash('ok', 'Sesión cerrada correctamente.');
        redirigir('login');
    }

    /** Busca al usuario incluyendo el hash (solo se usa aquí, nunca se muestra). */
    private function buscarUsuario(string $correo): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT id_usuario, nombre, correo, clave_hash, rol, estado FROM usuarios WHERE correo = :c"
        );
        $stmt->execute([':c' => $correo]);

        return $stmt->fetch();
    }
}
