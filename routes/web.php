<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\UnidadMedidaController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CategoriaController;   
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\RecetaController;
use App\Http\Controllers\ProduccionController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\PresentacionInsumoController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\InventarioInicialController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PedidoAdminController;
use App\Http\Controllers\RepartidorController;
/*
|--------------------------------------------------------------------------
| Rutas de autenticación
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');

    Route::get('/registro', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/registro', [RegisteredUserController::class, 'store'])
        ->name('register.store');

    Route::get('/forgot-password', [
        \App\Http\Controllers\Auth\PasswordResetLinkController::class,
        'create'
    ])->name('password.request');

    Route::post('/forgot-password', [
        \App\Http\Controllers\Auth\PasswordResetLinkController::class,
        'store'
    ])->name('password.email');

    Route::get('/reset-password/{token}', [
        \App\Http\Controllers\Auth\NewPasswordController::class,
        'create'
    ])->name('password.reset');

    Route::post('/reset-password', [
        \App\Http\Controllers\Auth\NewPasswordController::class,
        'store'
    ])->name('password.store');
});

/*
|--------------------------------------------------------------------------
| Catálogo público
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('catalogo');
});

Route::get('/catalogo', function () {
    $categorias = \App\Models\Categoria::query()
        ->where('tipo', 'producto')
        ->where('activo', true)
        ->orderBy('nombre')
        ->get();

    $productos = \App\Models\Producto::query()
        ->with(['categoria', 'unidadMedida'])
        ->where('activo', true)
        ->whereHas('categoria', function ($query) {
            $query->where('tipo', 'producto')
                ->where('activo', true);
        })
        ->orderBy('nombre')
        ->get();

    $contacto = \App\Models\ConfiguracionContacto::first();
    return view('publico.catalogo', compact('productos', 'categorias', 'contacto'));
})->name('catalogo');

// Carrito de compras público

// Finalización de pedidos: solo clientes registrados
Route::middleware(['auth', 'role:cliente'])->group(function () {
    Route::get('/checkout', [PedidoController::class, 'checkout'])
        ->name('checkout');

    Route::post('/checkout', [PedidoController::class, 'store'])
        ->name('checkout.store');

    Route::get('/mis-pedidos', [PedidoController::class, 'misPedidos'])
        ->name('mis-pedidos.index');

    Route::get('/mis-pedidos/{pedido}', [PedidoController::class, 'detalleCliente'])
        ->name('mis-pedidos.show');
    Route::get('/mis-pedidos/{pedido}/comprobante', [PedidoController::class, 'descargarComprobante'])
        ->name('mis-pedidos.comprobante');

    Route::post('/mis-pedidos/{pedido}/reintentar-pago', [
        PedidoController::class,
        'reintentarPago'
    ])->name('mis-pedidos.pagos.reintentar');

    Route::get('/mis-pedidos/{pedido}/pagos/{pago}/comprobante', [
        PedidoController::class,
        'descargarComprobantePago'
    ])->name('mis-pedidos.pagos.comprobante');
});
Route::get('/carrito', [CarritoController::class, 'index'])
    ->name('carrito.index');

Route::post('/carrito/agregar/{producto}', [
    CarritoController::class,
    'agregar'
])->name('carrito.agregar');

Route::patch('/carrito/actualizar/{producto}', [
    CarritoController::class,
    'actualizar'
])->name('carrito.actualizar');

Route::delete('/carrito/eliminar/{producto}', [
    CarritoController::class,
    'eliminar'
])->name('carrito.eliminar');

/*
|--------------------------------------------------------------------------
| Cerrar sesión
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Panel administrativo
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'permission:dashboard.ver'
])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ======================================================
    // RECETAS
    // ======================================================

    // Registrar y modificar recetas.
    Route::middleware('permission:produccion.registrar')->group(function () {
        Route::get('/recetas/create', [RecetaController::class, 'create'])
            ->name('recetas.create');

        Route::post('/recetas', [RecetaController::class, 'store'])
            ->name('recetas.store');

        Route::get('/recetas/{receta}/edit', [RecetaController::class, 'edit'])
            ->name('recetas.edit');

        Route::match(['put', 'patch'], '/recetas/{receta}', [RecetaController::class, 'update'])
            ->name('recetas.update');

        Route::patch('/recetas/{receta}/estado', [RecetaController::class, 'cambiarEstado'])
            ->name('recetas.estado');

        Route::delete('/recetas/{receta}', [RecetaController::class, 'destroy'])
            ->name('recetas.destroy');
    });


    // ======================================================
    // COMPRAS Y PRESENTACIONES
    // ======================================================

    // Crear compras y presentaciones.
    // IMPORTANTE: estas rutas deben declararse antes de
    // /compras/{compra} para evitar conflictos.

    Route::middleware('permission:compras.crear')->group(function () {
        Route::get('/compras/crear', [CompraController::class, 'create'])
            ->name('compras.create');

        Route::post('/compras', [CompraController::class, 'store'])
            ->name('compras.store');

        Route::get('/insumos/{insumo}/presentaciones/crear', [
            PresentacionInsumoController::class,
            'create'
        ])->name('presentaciones.create');

        Route::post('/insumos/{insumo}/presentaciones', [
            PresentacionInsumoController::class,
            'store'
        ])->name('presentaciones.store');
    });

    // Consultar compras y presentaciones.
    Route::middleware('permission:compras.ver')->group(function () {
        Route::get('/compras', [CompraController::class, 'index'])
            ->name('compras.index');

        Route::get('/insumos/{insumo}/presentaciones', [
            PresentacionInsumoController::class,
            'index'
        ])->name('presentaciones.index');

        Route::get('/presentaciones-insumos', [
            PresentacionInsumoController::class,
            'indexGeneral'
        ])->name('presentaciones.general');

        Route::get('/compras/{compra}', [CompraController::class, 'show'])
            ->name('compras.show');
           
    });

    // Editar compras y presentaciones.
    Route::middleware('permission:compras.editar')->group(function () {
        Route::get('/compras/{compra}/editar', [CompraController::class, 'edit'])
            ->name('compras.edit');

        Route::put('/compras/{compra}', [CompraController::class, 'update'])
            ->name('compras.update');

        Route::get('/insumos/{insumo}/presentaciones/{presentacion}/editar', [
            PresentacionInsumoController::class,
            'edit'
        ])->name('presentaciones.edit');

        Route::put('/insumos/{insumo}/presentaciones/{presentacion}', [
            PresentacionInsumoController::class,
            'update'
        ])->name('presentaciones.update');

        Route::patch('/insumos/{insumo}/presentaciones/{presentacion}/estado', [
            PresentacionInsumoController::class,
            'estado'
        ])->name('presentaciones.estado');
    });

    // Eliminar compras pendientes sin pagos ni movimientos.
    Route::middleware('permission:compras.eliminar')->group(function () {
        Route::delete('/compras/{compra}', [
            CompraController::class,
            'destroy'
        ])->name('compras.destroy');

        // Eliminar presentaciones que no tengan compras asociadas.
        Route::delete('/insumos/{insumo}/presentaciones/{presentacion}', [
            PresentacionInsumoController::class,
            'destroy'
        ])->name('presentaciones.destroy');
    });

    // Confirmar compras.
    Route::middleware('permission:compras.confirmar')->group(function () {
        Route::patch('/compras/{compra}/confirmar', [
            CompraController::class,
            'confirmar'
        ])->name('compras.confirmar');
    });

    // Anular compras.
    Route::middleware('permission:compras.anular')->group(function () {
        Route::patch('/compras/{compra}/anular', [
            CompraController::class,
            'anular'
        ])->name('compras.anular');
    });

    

    // Consultar recetas.
    Route::middleware('permission:produccion.ver')->group(function () {
        Route::get('/recetas', [RecetaController::class, 'index'])
            ->name('recetas.index');

        Route::get('/recetas/{receta}', [RecetaController::class, 'show'])
            ->name('recetas.show');
    });


    // ======================================================
    // PRODUCCIÓN
    // ======================================================

    // Registrar producciones.
    Route::middleware('permission:produccion.registrar')->group(function () {
        Route::get('/producciones/create', [ProduccionController::class, 'create'])
            ->name('producciones.create');
        Route::get('/producciones/{produccion}/edit', [ProduccionController::class, 'edit'])
            ->name('producciones.edit');

        Route::match(['put', 'patch'], '/producciones/{produccion}', [ProduccionController::class, 'update'])
            ->name('producciones.update');

        Route::post('/producciones', [ProduccionController::class, 'store'])
            ->name('producciones.store');
    });

    // Finalizar producciones.
    Route::middleware('permission:produccion.finalizar')->group(function () {
        Route::get('/producciones/{produccion}/cerrar', [ProduccionController::class, 'cerrar'])
            ->name('producciones.cerrar');

        Route::patch('/producciones/{produccion}/finalizar', [ProduccionController::class, 'finalizar'])
            ->name('producciones.finalizar');
    });

    // Consultar producciones.
    Route::middleware('permission:produccion.ver')->group(function () {
        Route::get('/producciones', [ProduccionController::class, 'index'])
            ->name('producciones.index');

        Route::get('/producciones/{produccion}', [ProduccionController::class, 'show'])
            ->name('producciones.show');
    });        
});

/*
|--------------------------------------------------------------------------
| Perfil y seguridad de la cuenta
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/perfil/contrasena', [PerfilController::class, 'mostrarContrasena'])
        ->name('perfil.contrasena');

    Route::put('/perfil/contrasena', [PerfilController::class, 'actualizarContrasena'])
        ->name('perfil.contrasena.actualizar');
});

/*
|--------------------------------------------------------------------------
| Administración de unidades de medida y proveedores
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Módulos protegidos por permisos
|--------------------------------------------------------------------------
*/

// INVENTARIO
Route::middleware(['auth', 'permission:inventario.ver'])->group(function () {
    Route::get('/inventario', [InventarioController::class, 'index'])
        ->name('inventario.index');
});

Route::middleware(['auth', 'permission:inventario.movimientos'])->group(function () {
    Route::get('/inventario/movimientos', [InventarioController::class, 'movimientos'])
        ->name('inventario.movimientos');
});

// PRODUCTOS
Route::middleware(['auth', 'permission:productos.crear'])->group(function () {
    Route::get('/productos/create', [ProductoController::class, 'create'])->name('productos.create');
    Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
});

Route::middleware(['auth', 'permission:productos.ver'])->group(function () {
    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('/productos/{producto}', [ProductoController::class, 'show'])->name('productos.show');
});

Route::middleware(['auth', 'permission:productos.editar'])->group(function () {
    Route::get('/productos/{producto}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
    Route::match(['put', 'patch'], '/productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
});

Route::middleware(['auth', 'permission:productos.activar'])->group(function () {
    Route::patch('/productos/{producto}/activar', [ProductoController::class, 'activar'])->name('productos.activar');
});

Route::middleware(['auth', 'permission:productos.desactivar'])->group(function () {
    Route::patch('/productos/{producto}/desactivar', [ProductoController::class, 'desactivar'])->name('productos.desactivar');
});

// INSUMOS
Route::middleware(['auth', 'permission:insumos.crear'])->group(function () {
    Route::get('/insumos/create', [InsumoController::class, 'create'])->name('insumos.create');
    Route::post('/insumos', [InsumoController::class, 'store'])->name('insumos.store');
});

Route::middleware(['auth', 'permission:insumos.ver'])->group(function () {
    Route::get('/insumos', [InsumoController::class, 'index'])->name('insumos.index');
    Route::get('/insumos/{insumo}', [InsumoController::class, 'show'])->name('insumos.show');
});

Route::middleware(['auth', 'permission:insumos.editar'])->group(function () {
    Route::get('/insumos/{insumo}/edit', [InsumoController::class, 'edit'])->name('insumos.edit');
    Route::match(['put', 'patch'], '/insumos/{insumo}', [InsumoController::class, 'update'])->name('insumos.update');
});

Route::middleware(['auth', 'permission:insumos.activar'])->group(function () {
    Route::patch('/insumos/{insumo}/activar', [InsumoController::class, 'activar'])->name('insumos.activar');
});

Route::middleware(['auth', 'permission:insumos.desactivar'])->group(function () {
    Route::patch('/insumos/{insumo}/desactivar', [InsumoController::class, 'desactivar'])->name('insumos.desactivar');
});

// PROVEEDORES
Route::middleware(['auth', 'permission:proveedores.crear'])->group(function () {
    Route::get('/proveedores/create', [ProveedorController::class, 'create'])->name('proveedores.create');
    Route::post('/proveedores', [ProveedorController::class, 'store'])->name('proveedores.store');
});

Route::middleware(['auth', 'permission:proveedores.ver'])->group(function () {
    Route::get('/proveedores', [ProveedorController::class, 'index'])->name('proveedores.index');
    Route::get('/proveedores/{proveedore}', [ProveedorController::class, 'show'])->name('proveedores.show');
});

Route::middleware(['auth', 'permission:proveedores.editar'])->group(function () {
    Route::get('/proveedores/{proveedore}/edit', [ProveedorController::class, 'edit'])->name('proveedores.edit');
    Route::match(['put', 'patch'], '/proveedores/{proveedore}', [ProveedorController::class, 'update'])->name('proveedores.update');
});

Route::middleware(['auth', 'permission:proveedores.eliminar'])->group(function () {
    Route::delete('/proveedores/{proveedore}', [ProveedorController::class, 'destroy'])->name('proveedores.destroy');
});


/*
|--------------------------------------------------------------------------
| Operaciones exclusivas del administrador
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:administrador'])->group(function () {

    // Eliminar producciones únicamente cuando sea seguro.
    Route::delete('/producciones/{produccion}', [ProduccionController::class, 'destroy'])
        ->name('producciones.destroy');

    Route::resource('unidades-medida', UnidadMedidaController::class);

    Route::resource('categorias', CategoriaController::class);

    Route::patch(
        '/categorias/{categoria}/estado',
        [CategoriaController::class, 'cambiarEstado']
    )->name('categorias.estado');

    Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])
        ->name('productos.destroy');

    Route::delete('/insumos/{insumo}', [InsumoController::class, 'destroy'])
        ->name('insumos.destroy');

    Route::patch(
        '/proveedores/{proveedore}/activar',
        [ProveedorController::class, 'activar']
    )->name('proveedores.activar');

    // Administracion de clientes: cuentas vinculadas a la tabla clientes.
    Route::get('/clientes', [\App\Http\Controllers\ClienteController::class, 'index'])
        ->name('clientes.index');

    Route::get('/clientes/create', [\App\Http\Controllers\ClienteController::class, 'create'])
        ->name('clientes.create');

    Route::post('/clientes', [\App\Http\Controllers\ClienteController::class, 'store'])
        ->name('clientes.store');

    Route::get('/clientes/{cliente}', [\App\Http\Controllers\ClienteController::class, 'show'])
        ->name('clientes.show');

    Route::get('/clientes/{cliente}/edit', [\App\Http\Controllers\ClienteController::class, 'edit'])
        ->name('clientes.edit');

    Route::put('/clientes/{cliente}', [\App\Http\Controllers\ClienteController::class, 'update'])
        ->name('clientes.update');

    Route::patch('/clientes/{cliente}/desactivar', [\App\Http\Controllers\ClienteController::class, 'desactivar'])
        ->name('clientes.desactivar');

    Route::patch('/clientes/{cliente}/activar', [\App\Http\Controllers\ClienteController::class, 'activar'])
        ->name('clientes.activar');
    Route::resource('usuarios', UsuarioController::class)->except(['destroy']);

    Route::patch('/usuarios/{usuario}/desactivar', [UsuarioController::class, 'desactivar'])
        ->name('usuarios.desactivar');

    Route::patch('/usuarios/{usuario}/activar', [UsuarioController::class, 'activar'])
        ->name('usuarios.activar');

    Route::resource('roles', RolController::class)->except(['show']);

    // Configuración administrativa de Yape.
    Route::get('/configuracion-yape', [
        \App\Http\Controllers\Admin\ConfiguracionYapeController::class,
        'index'
    ])->name('admin.configuracion-yape.index');

    Route::put('/configuracion-yape', [
        \App\Http\Controllers\Admin\ConfiguracionYapeController::class,
        'update'
    ])->name('admin.configuracion-yape.update');
    // Administración de pedidos públicos.
    Route::get('/configuracion-pedidos', [
        \App\Http\Controllers\Admin\ConfiguracionPedidosController::class,
        'index'
    ])->name('admin.configuracion-pedidos.index');

    Route::put('/configuracion-pedidos', [
        \App\Http\Controllers\Admin\ConfiguracionPedidosController::class,
        'update'
    ])->name('admin.configuracion-pedidos.update');
    // Configuración de contacto y redes sociales.
    Route::get('/contacto', [
        \App\Http\Controllers\Admin\ConfiguracionContactoController::class,
        'index'
    ])->name('admin.contacto.index');

    Route::put('/contacto', [
        \App\Http\Controllers\Admin\ConfiguracionContactoController::class,
        'update'
    ])->name('admin.contacto.update');
    Route::get('/pedidos', [PedidoAdminController::class, 'index'])
        ->name('admin.pedidos.index');

    Route::get('/pedidos/{pedido}', [PedidoAdminController::class, 'show'])
        ->name('admin.pedidos.show');
    Route::patch('/pedidos/{pedido}/repartidor', [PedidoAdminController::class, 'asignarRepartidor'])
        ->name('admin.pedidos.repartidor.asignar');
    Route::patch('/pedidos/{pedido}/estado-entrega', [PedidoAdminController::class, 'actualizarEstadoEntrega'])
        ->name('admin.pedidos.estado-entrega');
    Route::post('/pedidos/{pedido}/pagos', [PedidoAdminController::class, 'registrarPago'])
        ->name('admin.pedidos.pagos.store');

    Route::get('/pedidos/{pedido}/pagos/{pago}/comprobante', [PedidoAdminController::class, 'comprobante'])
        ->name('admin.pedidos.comprobante');

    Route::patch('/pedidos/{pedido}/confirmar', [PedidoAdminController::class, 'confirmarPedido'])
        ->name('admin.pedidos.confirmar');

    Route::patch('/pedidos/{pedido}/pagos/{pago}/confirmar', [PedidoAdminController::class, 'confirmar'])
        ->name('admin.pedidos.pago.confirmar');

    Route::patch('/pedidos/{pedido}/pagos/{pago}/rechazar', [PedidoAdminController::class, 'rechazar'])
        ->name('admin.pedidos.pago.rechazar');


    
});
// Catálogo general de medios de pago.
Route::middleware(['auth', 'permission:medios_pago.ver'])
    ->group(function () {
        Route::get('/medios-pago', [
            \App\Http\Controllers\MedioPagoController::class,
            'index'
        ])->name('medios-pago.index');

        Route::get('/medios-pago/{medioPago}', [
            \App\Http\Controllers\MedioPagoController::class,
            'show'
        ])->name('medios-pago.show');
    });

Route::middleware(['auth', 'permission:medios_pago.administrar'])
    ->group(function () {
        Route::post('/medios-pago', [
            \App\Http\Controllers\MedioPagoController::class,
            'store'
        ])->name('medios-pago.store');

        Route::get('/medios-pago/{medioPago}/edit', [
            \App\Http\Controllers\MedioPagoController::class,
            'edit'
        ])->name('medios-pago.edit');

        Route::put('/medios-pago/{medioPago}', [
            \App\Http\Controllers\MedioPagoController::class,
            'update'
        ])->name('medios-pago.update');

        Route::delete('/medios-pago/{medioPago}', [
            \App\Http\Controllers\MedioPagoController::class,
            'destroy'
        ])->name('medios-pago.destroy');

        Route::patch('/medios-pago/{medioPago}/estado', [
            \App\Http\Controllers\MedioPagoController::class,
            'cambiarEstado'
        ])->name('medios-pago.estado');
    });

// Rutas para el registro interno de pagos a proveedores.
Route::middleware(['auth', 'permission:compras.ver'])
    ->prefix('compras/{compra}/pagos')
    ->name('compras.pagos.')
    ->group(function () {
        Route::get('/', [\App\Http\Controllers\PagoCompraController::class, 'index'])
            ->name('index');
    });

Route::middleware(['auth', 'permission:compras.editar'])
    ->prefix('compras/{compra}/pagos')
    ->name('compras.pagos.')
    ->group(function () {
        Route::post('/', [\App\Http\Controllers\PagoCompraController::class, 'store'])
            ->name('store');
    });

// Módulos de ventas y caja
Route::middleware(['auth'])->group(function () {
    Route::middleware('permission:ventas.ver')->group(function () {
        Route::get('/ventas', [\App\Http\Controllers\VentaController::class, 'index'])->name('ventas.index');
        Route::get('/ventas/crear', [\App\Http\Controllers\VentaController::class, 'create'])->middleware('permission:ventas.crear')->name('ventas.create');
        Route::get('/ventas/verificar-caja', [\App\Http\Controllers\VentaController::class, 'verificarCaja'])->middleware('permission:ventas.crear')->name('ventas.verificar-caja');
        Route::post('/ventas', [\App\Http\Controllers\VentaController::class, 'store'])->middleware('permission:ventas.crear')->name('ventas.store');
        Route::get('/ventas/{venta}', [\App\Http\Controllers\VentaController::class, 'show'])->name('ventas.show');
                Route::get('/ventas/{venta}/comprobante/descargar',
            [\App\Http\Controllers\VentaController::class, 'descargarComprobante'])
            ->name('ventas.comprobante.descargar');

        Route::get('/ventas/{venta}/comprobante/imprimir',
            [\App\Http\Controllers\VentaController::class, 'imprimirComprobante'])
            ->name('ventas.comprobante.imprimir');
Route::post('/ventas/{venta}/anular', [\App\Http\Controllers\VentaController::class, 'anular'])->middleware('permission:ventas.anular')->name('ventas.anular');
    });
    Route::middleware('permission:caja.ver')->group(function () {
        Route::get('/caja', [\App\Http\Controllers\CajaController::class, 'index'])->name('caja.index');
        Route::get('/caja/{caja}', [\App\Http\Controllers\CajaController::class, 'show'])->name('caja.show');
        Route::post('/caja/abrir', [\App\Http\Controllers\CajaController::class, 'abrir'])->middleware('permission:caja.abrir')->name('caja.abrir');
        Route::post('/caja/movimiento', [\App\Http\Controllers\CajaController::class, 'movimiento'])->middleware('permission:caja.registrar_movimientos')->name('caja.movimiento');
        Route::post('/caja/cerrar', [\App\Http\Controllers\CajaController::class, 'cerrar'])->middleware('permission:caja.cerrar')->name('caja.cerrar');
    });
});

// ======================================================
// REPORTES
// ======================================================

Route::middleware(['auth', 'permission:reportes.ver'])->group(function () {
    Route::get('/reportes', [ReporteController::class, 'index'])
        ->name('reportes.index');

    Route::get('/reportes/exportar', [ReporteController::class, 'exportar'])
        ->middleware('permission:reportes.exportar')
        ->name('reportes.exportar');
});

// BUSCADOR GENERAL DEL SISTEMA
Route::get('/buscar', [
    \App\Http\Controllers\BusquedaGlobalController::class,
    'index'
])->middleware(['auth'])
  ->name('busqueda.global');

Route::middleware(['auth', 'permission:inventario.ajustar'])->group(function () {
    Route::get('/inventario/inicial', [InventarioInicialController::class, 'create'])
        ->name('inventario.inicial');

    Route::post('/inventario/inicial', [InventarioInicialController::class, 'store'])
        ->name('inventario.inicial.store');

    Route::get('/inventario/costos', [InventarioInicialController::class, 'costos'])
        ->name('inventario.costos');

    Route::put('/inventario/costos/{insumo}', [InventarioInicialController::class, 'actualizarCosto'])
        ->name('inventario.costos.actualizar');
});

// ======================================================
// PANEL DEL REPARTIDOR
// ======================================================

Route::middleware(['auth', 'role:repartidor|administrador'])
    ->prefix('repartidor')
    ->name('repartidor.')
    ->group(function () {
        Route::get('/pedidos', [RepartidorController::class, 'index'])
            ->middleware('permission:repartidor.ver_pedidos')
            ->name('pedidos.index');

        Route::get('/pedidos/{pedido}', [RepartidorController::class, 'show'])
            ->middleware('permission:repartidor.ver_pedidos')
            ->name('pedidos.show');

        Route::patch('/pedidos/{pedido}/estado', [RepartidorController::class, 'actualizarEstado'])
            ->middleware('permission:repartidor.actualizar_entrega')
            ->name('pedidos.estado');
    });

// ======================================================
// NOTIFICACIONES PARA TODOS LOS USUARIOS AUTENTICADOS
// ======================================================

Route::middleware('auth')->group(function () {

    Route::get('/notificaciones/{id}/abrir', [
        \App\Http\Controllers\NotificacionController::class,
        'abrir'
    ])->name('notificaciones.abrir');

    Route::post('/notificaciones/marcar-todas', [
        \App\Http\Controllers\NotificacionController::class,
        'marcarTodas'
    ])->name('notificaciones.marcar-todas');

});
