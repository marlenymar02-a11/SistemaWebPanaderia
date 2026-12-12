<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rules\Password;

class PerfilController extends Controller
{
    /**
     * Mostrar la pantalla de seguridad.
     */
    public function mostrarContrasena(): View
    {
        return view('perfil.contrasena');
    }

    /**
     * Actualizar la contraseña del usuario autenticado.
     */
    public function actualizarContrasena(Request $request): RedirectResponse
    {
        $request->validate(
            [
                'contrasena_actual' => [
                    'required',
                    'current_password',
                ],
                'contrasena' => [
                    'required',
                    'confirmed',
                    Password::min(8),
                ],
            ],
            [
                'contrasena_actual.required' => 'Ingresa tu contraseña actual.',
                'contrasena_actual.current_password' => 'La contraseña actual es incorrecta.',
                'contrasena.required' => 'Ingresa tu nueva contraseña.',
                'contrasena.confirmed' => 'Las nuevas contraseñas no coinciden.',
                'contrasena.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            ]
        );

        $usuario = $request->user();

        $usuario->password = $request->contrasena;
        $usuario->save();

        return back()->with(
            'success',
            'Tu contraseña se actualizó correctamente.'
        );
    }
}
