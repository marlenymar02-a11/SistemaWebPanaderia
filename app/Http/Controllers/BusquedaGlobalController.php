<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class BusquedaGlobalController extends Controller
{
    public function index(Request $request)
    {
        $termino = trim((string) $request->query('q', ''));
        $termino = mb_substr($termino, 0, 100);
        $like = '%' . $termino . '%';

        $grupos = [];
        $usuario = $request->user();

        $agregar = function ($titulo, $ruta, $registros) use (&$grupos) {
            if (!Route::has($ruta) || $registros->isEmpty()) {
                return;
            }

            $elementos = [];

            foreach ($registros as $registro) {
                $elementos[] = [
                    'titulo' => $registro->titulo ?: 'Registro',
                    'detalle' => $registro->detalle ?? '',
                    'url' => route($ruta, $registro->id),
                ];
            }

            $grupos[] = [
                'titulo' => $titulo,
                'elementos' => $elementos,
            ];
        };

        if ($termino !== '') {

            // PRODUCTOS
            if ($usuario->can('productos.ver')) {
                $registros = DB::table('productos')
                    ->select('id', 'nombre as titulo', 'descripcion as detalle')
                    ->where(function ($q) use ($like) {
                        $q->where('nombre', 'like', $like)
                          ->orWhere('descripcion', 'like', $like);
                    })
                    ->limit(6)->get();

                $agregar('Productos', 'productos.show', $registros);
            }

            // INSUMOS
            if ($usuario->can('insumos.ver')) {
                $registros = DB::table('insumos')
                    ->select('id', 'nombre as titulo', 'descripcion as detalle')
                    ->where(function ($q) use ($like) {
                        $q->where('nombre', 'like', $like)
                          ->orWhere('descripcion', 'like', $like);
                    })
                    ->limit(6)->get();

                $agregar('Insumos', 'insumos.show', $registros);
            }

            // PROVEEDORES
            if ($usuario->can('proveedores.ver')) {
                $registros = DB::table('proveedores')
                    ->select('id', 'razon_social as titulo', 'numero_documento as detalle')
                    ->where(function ($q) use ($like) {
                        $q->where('razon_social', 'like', $like)
                          ->orWhere('nombre_comercial', 'like', $like)
                          ->orWhere('numero_documento', 'like', $like)
                          ->orWhere('contacto', 'like', $like)
                          ->orWhere('celular', 'like', $like)
                          ->orWhere('email', 'like', $like);
                    })
                    ->limit(6)->get();

                $agregar('Proveedores', 'proveedores.show', $registros);
            }

            // COMPRAS
            if ($usuario->can('compras.ver')) {
                $registros = DB::table('compras')
                    ->select('id', 'codigo as titulo', 'numero_documento as detalle')
                    ->where(function ($q) use ($like) {
                        $q->where('codigo', 'like', $like)
                          ->orWhere('numero_documento', 'like', $like)
                          ->orWhere('observaciones', 'like', $like);
                    })
                    ->limit(6)->get();

                $agregar('Compras', 'compras.show', $registros);
            }

            // RECETAS
            if ($usuario->can('produccion.ver')) {
                $registros = DB::table('recetas')
                    ->select('id', 'nombre as titulo', 'descripcion as detalle')
                    ->where(function ($q) use ($like) {
                        $q->where('nombre', 'like', $like)
                          ->orWhere('descripcion', 'like', $like);
                    })
                    ->limit(6)->get();

                $agregar('Recetas', 'recetas.show', $registros);

                // PRODUCCIONES
                $registros = DB::table('producciones')
                    ->select('id', 'codigo as titulo', 'estado as detalle')
                    ->where(function ($q) use ($like) {
                        $q->where('codigo', 'like', $like)
                          ->orWhere('estado', 'like', $like)
                          ->orWhere('observaciones', 'like', $like);
                    })
                    ->limit(6)->get();

                $agregar('Producciones', 'producciones.show', $registros);
            }

            // VENTAS
            if ($usuario->can('ventas.ver')) {
                $registros = DB::table('ventas')
                    ->select('id', 'codigo as titulo', 'estado as detalle')
                    ->where(function ($q) use ($like) {
                        $q->where('codigo', 'like', $like)
                          ->orWhere('estado', 'like', $like)
                          ->orWhere('observaciones', 'like', $like);
                    })
                    ->limit(6)->get();

                $agregar('Ventas', 'ventas.show', $registros);
            }

            // CAJAS
            if ($usuario->can('caja.ver')) {
                $registros = DB::table('cajas')
                    ->select('id', 'fecha as titulo', 'estado as detalle')
                    ->where(function ($q) use ($like) {
                        $q->where('fecha', 'like', $like)
                          ->orWhere('estado', 'like', $like)
                          ->orWhere('observaciones', 'like', $like);
                    })
                    ->limit(6)->get();

                $agregar('Cajas', 'caja.show', $registros);
            }

            // MÓDULOS EXCLUSIVOS DEL ADMINISTRADOR
            if ($usuario->hasRole('administrador')) {

                // CLIENTES
                $registros = DB::table('clientes')
                    ->join('users', 'users.id', '=', 'clientes.user_id')
                    ->select(
                        'clientes.id',
                        'users.name as titulo',
                        'clientes.celular as detalle'
                    )
                    ->where(function ($q) use ($like) {
                        $q->where('users.name', 'like', $like)
                          ->orWhere('users.email', 'like', $like)
                          ->orWhere('clientes.celular', 'like', $like);
                    })
                    ->limit(6)->get();

                $agregar('Clientes', 'clientes.show', $registros);

                // USUARIOS
                $registros = DB::table('users')
                    ->select('id', 'name as titulo', 'email as detalle')
                    ->where(function ($q) use ($like) {
                        $q->where('name', 'like', $like)
                          ->orWhere('email', 'like', $like);
                    })
                    ->limit(6)->get();

                $agregar('Usuarios', 'usuarios.show', $registros);

                // PEDIDOS
                $registros = DB::table('pedidos')
                    ->select('id', 'codigo as titulo', 'cliente_nombre as detalle')
                    ->where(function ($q) use ($like) {
                        $q->where('codigo', 'like', $like)
                          ->orWhere('cliente_nombre', 'like', $like)
                          ->orWhere('cliente_celular', 'like', $like)
                          ->orWhere('estado_pedido', 'like', $like)
                          ->orWhere('estado_pago', 'like', $like);
                    })
                    ->limit(6)->get();

                $agregar('Pedidos', 'admin.pedidos.show', $registros);

                // CATEGORÍAS
                $registros = DB::table('categorias')
                    ->select('id', 'nombre as titulo', 'tipo as detalle')
                    ->where('nombre', 'like', $like)
                    ->limit(6)->get();

                $agregar('Categorías', 'categorias.show', $registros);

                // UNIDADES DE MEDIDA
                $registros = DB::table('unidades_medida')
                    ->select('id', 'nombre as titulo', 'abreviatura as detalle')
                    ->where(function ($q) use ($like) {
                        $q->where('nombre', 'like', $like)
                          ->orWhere('abreviatura', 'like', $like);
                    })
                    ->limit(6)->get();

                $agregar('Unidades de medida', 'unidades-medida.show', $registros);
            }
        }

        return view('busqueda.index', compact('termino', 'grupos'));
    }
}