<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('adminlte::auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Ingresa tu correo electrónico.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        // Comprobar si la cuenta existe y está desactivada.
        $usuario = User::where('email', $credentials['email'])->first();

        if ($usuario && !$usuario->activo) {
            throw ValidationException::withMessages([
                'email' => 'Tu cuenta está desactivada. Comunícate con el administrador.',
            ]);
        }

        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            throw ValidationException::withMessages([
                'email' => 'Las credenciales ingresadas no son correctas.',
            ]);
        }

        $request->session()->regenerate();

        $usuario = Auth::user();
        if ($usuario->hasRole('repartidor')) {
            return redirect()->route('repartidor.pedidos.index');
        }

        // Acceso del personal administrativo.
        if ($usuario->hasAnyRole([
            'administrador',
            'maestro_panadero',
            'ayudante',
            'encargado_caja',
        ])) {
            return redirect()->route('dashboard');
        }

        // Acceso de clientes.
        if ($usuario->hasRole('cliente')) {
            return redirect()->route('catalogo');
        }

        // Cuentas sin un rol autorizado.
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        throw ValidationException::withMessages([
            'email' => 'Tu cuenta no tiene un rol autorizado para ingresar.',
        ]);
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('catalogo')
            ->with('success', 'Has cerrado sesión correctamente.');
    }
}