<?php

namespace App\Controllers\Web;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Proveedor;
use Core\Auth;
use Core\Validator;
use PDOException;

/**
 * CRUD de productos desde la interfaz (funcionalidad que se demuestra en el vídeo).
 * Recorrido: Vista (formulario) -> Controlador -> Modelo (Producto) -> BD -> Vista.
 */
class ProductoWebController extends WebController
{
    private function reglas(): array
    {
        return [
            'codigo'       => 'required|string|max:20',
            'nombre'       => 'required|string|max:120',
            'descripcion'  => 'string|max:255',
            'precio_venta' => 'required|numeric|min:0.01',
            'stock'        => 'required|int|min:0',
            'id_categoria' => 'required|int|exists:categorias,id_categoria',
            'id_proveedor' => 'required|int|exists:proveedores,id_proveedor',
            'estado'       => 'required|in:0,1',
        ];
    }

    /** GET /productos : listado con buscador y filtro por categoría */
    public function index(): void
    {
        $this->requerirSesion();

        $filtros = [
            'q'            => trim($_GET['q'] ?? ''),
            'id_categoria' => $_GET['id_categoria'] ?? '',
        ];

        $this->vista('productos/index', [
            'activo'     => 'productos',
            'productos'  => (new Producto($this->db))->all($filtros),
            'categorias' => (new Categoria($this->db))->all(),
            'filtros'    => $filtros,
        ]);
    }

    /** GET /productos/crear */
    public function crear(): void
    {
        $this->requerirSesion();
        $this->formulario(null);
    }

    /** POST /productos */
    public function guardar(): void
    {
        $this->requerirSesion();
        $this->verificarCsrf();

        $datos = $this->datosFormulario();
        $errores = $this->etiquetar(Validator::validar($datos, $this->reglas(), $this->db));

        if (!$errores) {
            try {
                (new Producto($this->db))->create($datos);
                flash('ok', 'Producto registrado correctamente.');
                redirigir('productos');
            } catch (PDOException $e) {
                $errores = $this->errorBD($e);
            }
        }

        $_SESSION['viejo'] = $datos;
        $_SESSION['errores'] = $errores;
        $this->formulario(null);
    }

    /** GET /productos/{id}/editar */
    public function editar(int $id): void
    {
        $this->requerirSesion();
        $producto = (new Producto($this->db))->find($id);
        if (!$producto) {
            flash('error', 'El producto no existe.');
            redirigir('productos');
        }
        $this->formulario($producto);
    }

    /** POST /productos/{id} */
    public function actualizar(int $id): void
    {
        $this->requerirSesion();
        $this->verificarCsrf();

        $modelo = new Producto($this->db);
        $producto = $modelo->find($id);
        if (!$producto) {
            flash('error', 'El producto no existe.');
            redirigir('productos');
        }

        $datos = $this->datosFormulario();
        $errores = $this->etiquetar(Validator::validar($datos, $this->reglas(), $this->db));

        if (!$errores) {
            try {
                $modelo->update($id, $datos);
                flash('ok', 'Producto actualizado correctamente.');
                redirigir('productos');
            } catch (PDOException $e) {
                $errores = $this->errorBD($e);
            }
        }

        $_SESSION['viejo'] = $datos;
        $_SESSION['errores'] = $errores;
        $this->formulario($producto);
    }

    /** POST /productos/{id}/eliminar : solo el rol ADMIN puede eliminar */
    public function eliminar(int $id): void
    {
        $this->requerirSesion();
        $this->verificarCsrf();

        if (!Auth::esAdmin()) {
            flash('error', 'Solo un administrador puede eliminar productos.');
            redirigir('productos');
        }

        try {
            (new Producto($this->db))->delete($id);
            flash('ok', 'Producto eliminado correctamente.');
        } catch (PDOException $e) {
            // 1451 = el producto ya fue vendido (clave foránea)
            flash('error', ((int) ($e->errorInfo[1] ?? 0)) === 1451
                ? 'No se puede eliminar: el producto tiene ventas registradas. Puede desactivarlo desde "Editar".'
                : 'No se pudo eliminar el producto.');
        }
        redirigir('productos');
    }

    // ------------------------------------------------------------ auxiliares

    private function formulario(?array $producto): void
    {
        $this->vista('productos/form', [
            'activo'      => 'productos',
            'producto'    => $producto,
            'categorias'  => (new Categoria($this->db))->all(['estado' => 1]),
            'proveedores' => (new Proveedor($this->db))->all(['estado' => 1]),
            'errores'     => $_SESSION['errores'] ?? [],
        ]);
    }

    /** Toma solo los campos permitidos del formulario. */
    private function datosFormulario(): array
    {
        $campos = ['codigo', 'nombre', 'descripcion', 'precio_venta', 'stock', 'id_categoria', 'id_proveedor', 'estado'];
        $datos = [];
        foreach ($campos as $c) {
            $datos[$c] = is_string($_POST[$c] ?? null) ? trim($_POST[$c]) : ($_POST[$c] ?? '');
        }

        $datos['descripcion'] = $datos['descripcion'] === '' ? null : $datos['descripcion'];

        return $datos;
    }

    /** Cambia los nombres de columna por etiquetas legibles en los mensajes de error. */
    private function etiquetar(array $errores): array
    {
        $etiquetas = [
            'codigo' => 'Código', 'nombre' => 'Nombre', 'descripcion' => 'Descripción',
            'precio_venta' => 'Precio de venta', 'stock' => 'Stock', 'estado' => 'Estado',
            'id_categoria' => 'Categoría', 'id_proveedor' => 'Proveedor',
        ];
        foreach ($errores as $campo => $mensaje) {
            $errores[$campo] = str_replace(
                ["El campo {$campo}", "indicado en {$campo}"],
                ['El campo ' . ($etiquetas[$campo] ?? $campo), 'indicado en ' . ($etiquetas[$campo] ?? $campo)],
                $mensaje
            );
        }

        return $errores;
    }

    private function errorBD(PDOException $e): array
    {
        if (((int) ($e->errorInfo[1] ?? 0)) === 1062) {
            return ['codigo' => 'Ya existe un producto con ese código.'];
        }
        throw $e; // otro error -> página 500 genérica (se registra en el log)
    }
}
