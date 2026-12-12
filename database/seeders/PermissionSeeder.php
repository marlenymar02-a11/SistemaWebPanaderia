<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permisos = [
            'dashboard.ver',
            'repartidor.ver_pedidos',
            'repartidor.actualizar_entrega',

            'usuarios.ver',
            'usuarios.crear',
            'usuarios.editar',
            'usuarios.eliminar',

            'roles.ver',
            'roles.crear',
            'roles.editar',
            'roles.eliminar',
            'roles.asignar_permisos',

            'productos.ver',
            'productos.crear',
            'productos.editar',
            'productos.activar',
            'productos.desactivar',

            'insumos.ver',
            'insumos.crear',
            'insumos.editar',
            'insumos.activar',
            'insumos.desactivar',

            'proveedores.ver',
            'proveedores.crear',
            'proveedores.editar',
            'proveedores.eliminar',

            'compras.ver',
            'compras.crear',
            'compras.editar',
            'compras.eliminar',
            'compras.confirmar',
            'compras.anular',

            'medios_pago.ver',
            'medios_pago.administrar',

            'inventario.ver',
            'inventario.movimientos',
            'inventario.ajustar',

            'caja.ver',
            'caja.abrir',
            'caja.registrar_movimientos',
            'caja.cerrar',
            'caja.reabrir',

            'produccion.ver',
            'produccion.registrar',
            'produccion.finalizar',

            'ventas.ver',
            'ventas.crear',
            'ventas.anular',
            'ventas.devoluciones',

            'reportes.ver',
            'reportes.exportar',
        ];

        foreach ($permisos as $nombre) {
            Permission::firstOrCreate([
                'name' => $nombre,
                'guard_name' => 'web',
            ]);
        }

        $administrador = Role::firstOrCreate([
            'name' => 'administrador',
            'guard_name' => 'web',
        ]);

        $administrador->syncPermissions(
            Permission::where('guard_name', 'web')->get()
        );

        foreach (['maestro_panadero', 'ayudante'] as $nombre) {
            Role::firstOrCreate([
                'name' => $nombre,
                'guard_name' => 'web',
            ]);
        }

        $repartidor = Role::firstOrCreate([
            'name' => 'repartidor',
            'guard_name' => 'web',
        ]);

        $repartidor->syncPermissions(
            Permission::where('guard_name', 'web')
                ->whereIn('name', [
                    'repartidor.ver_pedidos',
                    'repartidor.actualizar_entrega',
                ])
                ->get()
        );
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}