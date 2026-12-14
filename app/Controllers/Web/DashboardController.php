<?php

namespace App\Controllers\Web;

use App\Models\Dashboard;
use App\Models\Reporte;

class DashboardController extends WebController
{
    /** GET /dashboard */
    public function index(): void
    {
        $this->requerirSesion();

        $dash = new Dashboard($this->db);

        $this->vista('dashboard/index', [
            'activo'        => 'dashboard',
            'indicadores'   => $dash->indicadores(),
            'ventasCat'     => (new Reporte($this->db))->ventasPorCategoria(),
            'stockBajo'     => $dash->stockBajo(),
            'ultimosPedidos' => $dash->ultimosPedidos(),
        ]);
    }
}
