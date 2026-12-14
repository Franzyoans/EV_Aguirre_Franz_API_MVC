<?php

namespace App\Models;

use PDO;

/** Consultas de resumen para el dashboard. */
class Dashboard
{
    public function __construct(private PDO $db)
    {
    }

    /** Indicadores principales (tarjetas del dashboard). */
    public function indicadores(): array
    {
        $sql = "SELECT
                  (SELECT COUNT(*) FROM productos WHERE estado = 1)                AS productos,
                  (SELECT COUNT(*) FROM clientes)                                  AS clientes,
                  (SELECT COUNT(*) FROM pedidos WHERE estado <> 'ANULADO')         AS pedidos,
                  (SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE estado <> 'ANULADO') AS ventas,
                  (SELECT COUNT(*) FROM productos WHERE estado = 1 AND stock <= 10) AS stock_bajo";

        return $this->db->query($sql)->fetch();
    }

    /** Productos con poco inventario. */
    public function stockBajo(int $limite = 10, int $cantidad = 6): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.codigo, p.nombre, p.stock, c.nombre AS categoria
             FROM productos p INNER JOIN categorias c ON c.id_categoria = p.id_categoria
             WHERE p.estado = 1 AND p.stock <= :limite
             ORDER BY p.stock ASC, p.nombre LIMIT :cantidad"
        );
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':cantidad', $cantidad, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function ultimosPedidos(int $cantidad = 5): array
    {
        $stmt = $this->db->prepare("SELECT * FROM vw_pedidos_resumen ORDER BY fecha DESC LIMIT :n");
        $stmt->bindValue(':n', $cantidad, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
