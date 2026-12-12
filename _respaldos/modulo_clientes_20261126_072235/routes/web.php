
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
/*
|--------------------------------------------------------------------------
| Rutas de autenticaciÃ³n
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
| CatÃ¡logo pÃºblico
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('catalogo');
});

Route::get('/catalogo', function () {
    return view('publico.catalogo');
})->name('catalogo');

/*
|--------------------------------------------------------------------------
| Cerrar sesiÃ³n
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

        Route::post('/producciones', [ProduccionController::class, 'store'])
            ->name('producciones.store');
    });

    // Finalizar producciones.
    Route::middleware('permission:produccion.finalizar')->group(function () {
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
| AdministraciÃ³n de unidades de medida y proveedores
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Módulos protegidos por permisos
|--------------------------------------------------------------------------
*/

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

    Route::resource('usuarios', UsuarioController::class)->except(['destroy']);

    Route::patch('/usuarios/{usuario}/desactivar', [UsuarioController::class, 'desactivar'])
        ->name('usuarios.desactivar');

    Route::patch('/usuarios/{usuario}/activar', [UsuarioController::class, 'activar'])
        ->name('usuarios.activar');

    Route::resource('roles', RolController::class)->except(['show']);

    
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
