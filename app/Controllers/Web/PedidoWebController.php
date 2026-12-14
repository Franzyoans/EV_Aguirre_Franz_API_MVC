<?php

namespace App\Controllers\Web;

use App\Models\Pedido;

class PedidoWebController extends WebController
{
    /** GET /pedidos */
    public function index(): void
    {
        $this->requerirSesion();
        $estado = $_GET['estado'] ?? '';

        $this->vista('pedidos/index', [
            'activo'  => 'pedidos',
            'pedidos' => (new Pedido($this->db))->all(in_array($estado, ['PENDIENTE', 'PAGADO', 'ENVIADO', 'ANULADO'], true) ? ['estado' => $estado] : []),
            'estado'  => $estado,
        ]);
    }

    /** GET /pedidos/{id} */
    public function ver(int $id): void
    {
        $this->requerirSesion();
        $modelo = new Pedido($this->db);
        $pedido = $modelo->find($id);
        if (!$pedido) {
            flash('error', 'El pedido no existe.');
            redirigir('pedidos');
        }

        $this->vista('pedidos/ver', [
            'activo'  => 'pedidos',
            'pedido'  => $pedido,
            'detalle' => $modelo->detalles($id),
        ]);
    }
}
