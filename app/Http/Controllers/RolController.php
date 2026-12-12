<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolController extends Controller
{
    private function rolProtegido(Role $rol): bool
    {
        return in_array($rol->name, ['administrador', 'cliente', 'repartidor'], true);
    }

    public function index()
    {
        $roles = Role::where('guard_name', 'web')
            ->where('name', '!=', 'cliente')
            ->withCount('users')
            ->with('permissions')
            ->orderBy('name')
            ->get();

        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permisos = Permission::where('guard_name', 'web')
            ->orderBy('name')
            ->get()
            ->groupBy(fn ($permiso) => explode('.', $permiso->name)[0]);

        return view('roles.create', compact('permisos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z][a-z0-9_]*$/',
                Rule::unique('roles', 'name')->where('guard_name', 'web'),
                Rule::notIn(['administrador', 'cliente', 'repartidor']),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'required',
                'integer',
                Rule::exists('permissions', 'id')->where('guard_name', 'web'),
            ],
        ], [
            'name.required' => 'Ingresa el nombre del rol.',
            'name.regex' => 'Usa minúsculas, números y guion bajo. Ejemplo: encargado_caja.',
            'name.unique' => 'Ya existe un rol con ese nombre.',
            'name.not_in' => 'Ese nombre está reservado.',
        ]);

        DB::transaction(function () use ($datos) {
            $rol = Role::create([
                'name' => $datos['name'],
                'guard_name' => 'web',
            ]);

            $rol->syncPermissions($datos['permissions'] ?? []);
        });

        return redirect()
            ->route('roles.index')
            ->with('success', 'El rol fue creado correctamente.');
    }

    public function edit(Role $role)
    {
        if ($this->rolProtegido($role)) {
            return redirect()
                ->route('roles.index')
                ->with('error', 'El rol administrador y el rol cliente están protegidos.');
        }

        $role->load('permissions');

        $permisos = Permission::where('guard_name', 'web')
            ->orderBy('name')
            ->get()
            ->groupBy(fn ($permiso) => explode('.', $permiso->name)[0]);

        return view('roles.edit', compact('role', 'permisos'));
    }

    public function update(Request $request, Role $role)
    {
        if ($this->rolProtegido($role)) {
            return redirect()
                ->route('roles.index')
                ->with('error', 'No puedes modificar el rol administrador ni el rol cliente.');
        }

        $datos = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z][a-z0-9_]*$/',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->ignore($role->id),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'required',
                'integer',
                Rule::exists('permissions', 'id')->where('guard_name', 'web'),
            ],
        ], [
            'name.required' => 'Ingresa el nombre del rol.',
            'name.regex' => 'Usa minúsculas, números y guion bajo.',
            'name.unique' => 'Ya existe otro rol con ese nombre.',
        ]);

        DB::transaction(function () use ($datos, $role) {
            $role->name = $datos['name'];
            $role->save();

            $role->syncPermissions($datos['permissions'] ?? []);
        });

        return redirect()
            ->route('roles.index')
            ->with('success', 'El rol y sus permisos fueron actualizados correctamente.');
    }

    public function destroy(Role $role)
    {
        if ($this->rolProtegido($role)) {
            return back()->with('error', 'No puedes eliminar el rol administrador ni el rol cliente.');
        }

        if ($role->users()->exists()) {
            return back()->with(
                'error',
                'No puedes eliminar un rol que está asignado a usuarios. Primero reasigna esos usuarios.'
            );
        }

        $role->delete();

        return redirect()
            ->route('roles.index')
            ->with('success', 'El rol fue eliminado correctamente.');
    }
}