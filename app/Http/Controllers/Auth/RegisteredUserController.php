<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\TelefonoInternacional;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('vendor.adminlte.auth.register');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:100',
                function ($attribute, $value, $fail) {
                    if (!preg_match("/^[\pL\pM\s.'’-]+$/u", $value)) {
                        $fail('El nombre solo debe contener letras y espacios.');
                    }
                },
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'celular' => [
                'nullable',
                'string',
                'max:25',
            ],
            'direccion' => [
                'nullable',
                'string',
                'max:255',
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'name.required' => 'Ingresa tu nombre completo.',
            'name.max' => 'El nombre no debe superar los 100 caracteres.',
            'email.required' => 'Ingresa tu correo electrónico.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'celular.max' => 'El número telefónico es demasiado largo.',
            'direccion.max' => 'La dirección no debe superar los 255 caracteres.',
            'password.required' => 'Ingresa una contraseña.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $celular = $request->input('celular');

            if (
                $celular !== null &&
                trim((string) $celular) !== '' &&
                !TelefonoInternacional::esValido($celular)
            ) {
                $validator->errors()->add(
                    'celular',
                    'Ingresa un número celular internacional válido.'
                );
            }
        });

        $datos = $validator->validate();

        $datos['celular'] = TelefonoInternacional::normalizar(
            $datos['celular'] ?? null
        );

        $usuario = DB::transaction(function () use ($datos) {
            $usuario = User::create([
                'name' => $datos['name'],
                'email' => $datos['email'],
                'password' => $datos['password'],
            ]);

            $usuario->assignRole('cliente');

            $usuario->cliente()->create([
                'celular' => $datos['celular'],
                'direccion' => $datos['direccion'] ?? null,
            ]);

            return $usuario;
        });

        Auth::login($usuario);

        $request->session()->regenerate();

        return redirect('/catalogo')->with(
            'success',
            '¡Tu cuenta fue creada correctamente! Bienvenido a Panadería Marisol.'
        );
    }
}