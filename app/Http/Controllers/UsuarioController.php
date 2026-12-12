<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UsuarioController extends Controller
{
    private function rolesInternos()
    {
        return Role::where('guard_name', 'web')
            ->where('name', '!=', 'cliente')
            ->orderBy('name')
            ->get();
    }

    private function nombresRolesInternos(): array
    {
        return $this->rolesInternos()->pluck('name')->all();
    }

    private function validarRoles(Request $request): array
    {
        return $request->validate([
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => [
                'required',
                'string',
                'distinct',
                Rule::in($this->nombresRolesInternos()),
            ],
        ], [
            'roles.required' => 'Selecciona al menos un rol.',
            'roles.min' => 'Selecciona al menos un rol.',
            'roles.*.in' => 'Uno de los roles seleccionados no es válido.',
            'roles.*.distinct' => 'No puedes seleccionar un rol más de una vez.',
        ]);
    }

    public function index(Request $request)
    {
        $buscar = trim((string) $request->input('buscar', ''));
        $rol = trim((string) $request->input('rol', ''));
        $estado = trim((string) $request->input('estado', ''));

        $usuarios = User::with(['roles', 'cliente'])
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('name', 'LIKE', "%{$buscar}%")
                        ->orWhere('email', 'LIKE', "%{$buscar}%");
                });
            })
            ->when($rol !== '', function ($query) use ($rol) {
                $query->whereHas('roles', function ($q) use ($rol) {
                    $q->where('name', $rol)
                        ->where('guard_name', 'web');
                });
            })
            ->when($estado !== '', function ($query) use ($estado) {
                $query->where('activo', $estado === 'activo');
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('usuarios.index', compact(
            'usuarios',
            'roles',
            'buscar',
            'rol',
            'estado'
        ));
    }

    public function create()
    {
        $roles = $this->rolesInternos();

        return view('usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[\pL\pM\s.\'-]+$/u',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'name.required' => 'Ingresa el nombre completo.',
            'name.regex' => 'El nombre solo debe contener letras y espacios.',
            'email.required' => 'Ingresa el correo electrónico.',
            'email.email' => 'Ingresa un correo válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.required' => 'Ingresa una contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $roles = $this->validarRoles($request)['roles'];

        DB::transaction(function () use ($datos, $roles) {
            $usuario = User::create([
                'name' => $datos['name'],
                'email' => $datos['email'],
                'password' => $datos['password'],
                'activo' => true,
            ]);

            $usuario->syncRoles($roles);
        });

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'El usuario fue registrado correctamente.');
    }

    public function show(User $usuario)
    {
        $usuario->load([
            'roles.permissions',
            'cliente',
            'desactivadoPor',
        ]);

        $permisosEfectivos = $usuario->getAllPermissions()
            ->sortBy('name')
            ->unique('id');

        return view('usuarios.show', compact(
            'usuario',
            'permisosEfectivos'
        ));
    }

    public function edit(User $usuario)
    {
        if ($usuario->hasRole('cliente') || $usuario->cliente()->exists()) {
            return redirect()
                ->route('usuarios.show', $usuario)
                ->with('warning', 'Las cuentas de clientes no se modifican desde este módulo.');
        }

        $usuario->load('roles');
        $roles = $this->rolesInternos();

        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, User $usuario)
    {
        if ($usuario->hasRole('cliente') || $usuario->cliente()->exists()) {
            return redirect()
                ->route('usuarios.index')
                ->with('error', 'No se pueden modificar cuentas de clientes desde este módulo.');
        }

        $datos = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[\pL\pM\s.\'-]+$/u',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($usuario->id),
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'name.required' => 'Ingresa el nombre completo.',
            'name.regex' => 'El nombre solo debe contener letras y espacios.',
            'email.required' => 'Ingresa el correo electrónico.',
            'email.email' => 'Ingresa un correo válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $roles = $this->validarRoles($request)['roles'];

        $conservaAdministrador = in_array('administrador', $roles, true);

        if (
            $usuario->hasRole('administrador')
            && !$conservaAdministrador
            && User::role('administrador')->where('activo', true)->count() <= 1
        ) {
            return back()->withInput()->with(
                'error',
                'No puedes retirar el rol al último administrador activo.'
            );
        }

        if (
            $usuario->id === 1
            && !$conservaAdministrador
        ) {
            return back()->withInput()->with(
                'error',
                'La cuenta principal del administrador está protegida.'
            );
        }

        if (
            $usuario->id === auth()->id()
            && $usuario->hasRole('administrador')
            && !$conservaAdministrador
        ) {
            return back()->withInput()->with(
                'error',
                'No puedes quitarte tu propio rol de administrador.'
            );
        }

        DB::transaction(function () use ($datos, $roles, $usuario) {
            $usuario->name = $datos['name'];
            $usuario->email = $datos['email'];

            if (!empty($datos['password'])) {
                $usuario->password = $datos['password'];
            }

            $usuario->save();
            $usuario->syncRoles($roles);
        });

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Los datos y roles del usuario fueron actualizados correctamente.');
    }

    public function desactivar(Request $request, User $usuario)
    {
        $datos = $request->validate([
            'motivo_desactivacion' => [
                'required',
                'string',
                'min:5',
                'max:500',
            ],
        ], [
            'motivo_desactivacion.required' => 'Indica el motivo de la desactivación.',
            'motivo_desactivacion.min' => 'El motivo debe tener al menos 5 caracteres.',
            'motivo_desactivacion.max' => 'El motivo no puede superar los 500 caracteres.',
        ]);

        if ($usuario->id === auth()->id()) {
            return back()->with('error', 'No puedes desactivar tu propia cuenta.');
        }

        if ($usuario->id === 1) {
            return back()->with('error', 'La cuenta principal del administrador está protegida.');
        }

        if (!$usuario->activo) {
            return back()->with('warning', 'La cuenta ya se encuentra desactivada.');
        }

        if (
            $usuario->hasRole('administrador')
            && User::role('administrador')->where('activo', true)->count() <= 1
        ) {
            return back()->with('error', 'No puedes desactivar al último administrador activo.');
        }

        DB::transaction(function () use ($usuario, $datos) {
            $usuario->update([
                'activo' => false,
                'desactivado_at' => now(),
                'desactivado_por' => auth()->id(),
                'motivo_desactivacion' => $datos['motivo_desactivacion'],
            ]);
        });

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'La cuenta fue desactivada correctamente.');
    }

    public function activar(User $usuario)
    {
        if ($usuario->activo) {
            return back()->with('warning', 'La cuenta ya se encuentra activa.');
        }

        if ($usuario->hasRole('cliente') && !$usuario->cliente()->exists()) {
            return back()->with('error', 'La cuenta no tiene un registro de cliente válido.');
        }

        $usuario->update([
            'activo' => true,
            'desactivado_at' => null,
            'desactivado_por' => null,
            'motivo_desactivacion' => null,
        ]);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'La cuenta fue reactivada correctamente.');
    }

    public function destroy(User $usuario)
    {
        return redirect()
            ->route('usuarios.index')
            ->with('warning', 'Las cuentas no se eliminan físicamente. Utiliza la opción de desactivar.');
    }
}