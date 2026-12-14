<?php

namespace App\Controllers\Web;

use App\Models\Cliente;

class ClienteWebController extends WebController
{
    /** GET /clientes */
    public function index(): void
    {
        $this->requerirSesion();
        $q = trim($_GET['q'] ?? '');

        $this->vista('clientes/index', [
            'activo'   => 'clientes',
            'clientes' => (new Cliente($this->db))->all(['q' => $q]),
            'q'        => $q,
        ]);
    }
}
