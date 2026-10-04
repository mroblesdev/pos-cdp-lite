<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Deja la demo en su estado inicial. Se ejecuta por cron:
 * php spark db:seed ReiniciarDemoSeeder
 */
class ReiniciarDemoSeeder extends Seeder
{
    public function run()
    {
        $productos = [
            1 => ['SERV-12345',    'SERVICIO',                           500.00,   0, 0],
            2 => ['5901234123457', 'COMPUTADORA',                        12500.50, 1, 998],
            3 => ['LAP-12345',     'LAPTOP',                             15000.00, 1, 1000],
            4 => ['ABC-123',       'ESCRITORIO DE MADERA',               8500.00,  1, 1000],
            5 => ['HP-12345',      'LAPTOP HP "18',                      15999.00, 1, 1000],
            6 => ['9002490100070', 'BEBIDA RED BULL ENERGETICA 24/250ML', 20.00,   1, 1000],
            7 => ['7506339349023', 'DESODORANTE CORPORAL OLD SPICE V.I.P', 38.50,  1, 1000],
        ];

        $this->db->transStart();

        // Carritos de prueba
        $this->db->table('temporal_caja')->emptyTable();

        // Conserva el historial reciente: borra ventas con más de 30 días (detalle primero)
        $limite = date('Y-m-d H:i:s', strtotime('-30 days'));
        $this->db->query('DELETE FROM detalle_ventas WHERE venta_id IN (SELECT id FROM ventas WHERE fecha < ?)', [$limite]);
        $this->db->table('ventas')->where('fecha <', $limite)->delete();

        // Productos creados por los visitantes que no tienen ventas
        $this->db->query(
            'DELETE FROM productos WHERE id > ? AND NOT EXISTS (SELECT 1 FROM detalle_ventas WHERE detalle_ventas.producto_id = productos.id)',
            [count($productos)]
        );

        foreach ($productos as $id => [$codigo, $nombre, $precio, $inventariable, $existencia]) {
            $this->db->table('productos')->where('id', $id)->update([
                'codigo'        => $codigo,
                'nombre'        => $nombre,
                'precio'        => $precio,
                'inventariable' => $inventariable,
                'existencia'    => $existencia,
                'activo'        => 1,
            ]);
        }

        //$this->db->table('configuracion')->where('nombre', 'ventas_folio')->update(['valor' => '0000000001']);

        $this->db->transComplete();
    }
}
