<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\User;
use App\Support\TelefonoInternacional;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->input('buscar', ''));
        $estado = trim((string) $request->input('estado', ''));

        $clientes = Cliente::with(['user'])
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('celular', 'LIKE', "%{$buscar}%")
                        ->orWhere('direccion', 'LIKE', "%{$buscar}%")
                        ->orWhereHas('user', function ($usuario) use ($buscar) {
                            $usuario->where('name', 'LIKE', "%{$buscar}%")
                                ->orWhere('email', 'LIKE', "%{$buscar}%");
                        });
                });
            })
            ->when($estado !== '', function ($query) use ($estado) {
                $query->whereHas('user', function ($usuario) use ($estado) {
                    $usuario->where('activo', $estado === 'activo');
                });
            })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $resumen = [
            'total' => Cliente::count(),
            'activos' => Cliente::whereHas('user', fn ($q) => $q->where('activo', true))->count(),
            'inactivos' => Cliente::whereHas('user', fn ($q) => $q->where('activo', false))->count(),
        ];

        return view('clientes.index', compact(
            'clientes',
            'buscar',
            'estado',
            'resumen'
        ));
    }

    public function create()
    {
        return view('clientes.create', ['modo' => 'crear']);
    }

    public function store(Request $request)
    {
        $datos = $this->validarDatos($request, null, true);

        DB::transaction(function () use ($datos) {
            $usuario = User::create([
                'name' => $datos['name'],
                'email' => $datos['email'],
                'password' => $datos['password'],
                'activo' => true,
            ]);

            $usuario->assignRole('cliente');

            $usuario->cliente()->create([
                'celular' => $datos['celular'],
                'direccion' => $datos['direccion'],
            ]);
        });

        return redirect()
            ->route('clientes.index')
            ->with('success', 'El cliente fue registrado correctamente.');
    }

    public function show(Cliente $cliente)
    {
        $cliente->load(['user.roles', 'user.desactivadoPor']);

        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        $cliente->load('user');

        return view('clientes.edit', [
            'cliente' => $cliente,
            'modo' => 'editar',
        ]);
    }

    public function update(Request $request, Cliente $cliente)
    {
        $cliente->load('user');
        $datos = $this->validarDatos($request, $cliente->user_id, false);

        DB::transaction(function () use ($cliente, $datos) {
            $cliente->user->update([
                'name' => $datos['name'],
                'email' => $datos['email'],
            ]);

            $cliente->update([
                'celular' => $datos['celular'],
                'direccion' => $datos['direccion'],
            ]);
        });

        return redirect()
            ->route('clientes.show', $cliente)
            ->with('success', 'Los datos del cliente fueron actualizados correctamente.');
    }

    public function desactivar(Request $request, Cliente $cliente)
    {
        $datos = $request->validate([
            'motivo_desactivacion' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'motivo_desactivacion.required' => 'Indica el motivo de la desactivacion.',
            'motivo_desactivacion.min' => 'El motivo debe tener al menos 5 caracteres.',
            'motivo_desactivacion.max' => 'El motivo no puede superar los 500 caracteres.',
        ]);

        $usuario = $cliente->user;

        if ($usuario->id === auth()->id()) {
            return back()->with('error', 'No puedes desactivar tu propia cuenta.');
        }

        if (!$usuario->activo) {
            return back()->with('warning', 'La cuenta del cliente ya esta desactivada.');
        }

        $usuario->update([
            'activo' => false,
            'desactivado_at' => now(),
            'desactivado_por' => auth()->id(),
            'motivo_desactivacion' => $datos['motivo_desactivacion'],
        ]);

        return redirect()
            ->route('clientes.index')
            ->with('success', 'La cuenta del cliente fue desactivada. Sus datos se conservaron.');
    }

    public function activar(Cliente $cliente)
    {
        $usuario = $cliente->user;

        if ($usuario->activo) {
            return back()->with('warning', 'La cuenta del cliente ya esta activa.');
        }

        $usuario->update([
            'activo' => true,
            'desactivado_at' => null,
            'desactivado_por' => null,
            'motivo_desactivacion' => null,
        ]);

        return redirect()
            ->route('clientes.index')
            ->with('success', 'La cuenta del cliente fue reactivada correctamente.');
    }

    private function validarDatos(
        Request $request,
        ?int $userId = null,
        bool $incluirPassword = false
    ): array {
        $reglas = [
            'name' => [
                'required',
                'string',
                'max:100',
                "regex:/^[\pL\pM\s.'-]+$/u",
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'celular' => ['nullable', 'string', 'max:25'],
            'direccion' => ['nullable', 'string', 'max:255'],
        ];

        if ($incluirPassword) {
            $reglas['password'] = [
                'required',
                'confirmed',
                Password::min(8),
            ];
        }

        $mensajes = [
            'name.required' => 'Ingresa el nombre completo del cliente.',
            'name.regex' => 'El nombre solo debe contener letras, espacios, puntos, apostrofes o guiones.',
            'name.max' => 'El nombre no debe superar los 100 caracteres.',
            'email.required' => 'Ingresa el correo electronico.',
            'email.email' => 'Ingresa un correo electronico valido.',
            'email.unique' => 'Este correo ya esta registrado.',
            'celular.max' => 'El numero celular es demasiado largo.',
            'direccion.max' => 'La direccion no debe superar los 255 caracteres.',
            'password.required' => 'Ingresa una contrasena para la cuenta.',
            'password.confirmed' => 'Las contrasenas no coinciden.',
            'password.min' => 'La contrasena debe tener al menos 8 caracteres.',
        ];

        $validador = Validator::make($request->all(), $reglas, $mensajes);

        $validador->after(function ($validador) use ($request) {
            $celular = $request->input('celular');

            if (
                $celular !== null &&
                trim((string) $celular) !== '' &&
                !TelefonoInternacional::esValido($celular)
            ) {
                $validador->errors()->add(
                    'celular',
                    'Ingresa un numero celular internacional valido.'
                );
            }
        });

        $datos = $validador->validate();

        $datos['celular'] = TelefonoInternacional::normalizar(
            $datos['celular'] ?? null
        );

        $datos['direccion'] = isset($datos['direccion'])
            ? trim($datos['direccion'])
            : null;

        return $datos;
    }
}