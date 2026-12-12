<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use App\Support\DocumentoPeruano;
use App\Support\TelefonoInternacional;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $proveedores = Proveedor::query()
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('razon_social', 'like', "%{$buscar}%")
                        ->orWhere('nombre_comercial', 'like', "%{$buscar}%")
                        ->orWhere('numero_documento', 'like', "%{$buscar}%")
                        ->orWhere('contacto', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('razon_social')
            ->paginate(10)
            ->withQueryString();

        return view('proveedores.index', compact('proveedores', 'buscar'));
    }

    public function create()
    {
        return view('proveedores.create');
    }

    public function store(Request $request)
    {
        $datos = $this->validarProveedor($request);

        Proveedor::create($datos);

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor registrado correctamente.');
    }

    public function show(Proveedor $proveedore)
    {
        return view('proveedores.show', [
            'proveedor' => $proveedore,
        ]);
    }

    public function edit(Proveedor $proveedore)
    {
        return view('proveedores.edit', [
            'proveedor' => $proveedore,
        ]);
    }

    public function update(Request $request, Proveedor $proveedore)
    {
        $datos = $this->validarProveedor($request, $proveedore);

        $proveedore->update($datos);

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Proveedor $proveedore)
    {
        try {
            $proveedore->delete();

            return redirect()->route('proveedores.index')
                ->with('success', 'Proveedor eliminado definitivamente.');
        } catch (QueryException $e) {
            $proveedore->update(['activo' => false]);

            return redirect()->route('proveedores.index')
                ->with('warning', 'El proveedor tiene registros relacionados. Se desactivó para conservar la trazabilidad.');
        }
    }

    public function activar(Proveedor $proveedore)
    {
        $proveedore->update(['activo' => true]);

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor activado correctamente.');
    }

    private function validarProveedor(
        Request $request,
        ?Proveedor $proveedor = null
    ): array {
        $request->merge([
            'numero_documento' => strtoupper(trim((string) $request->input('numero_documento'))),
            'tipo_documento' => strtoupper(trim((string) $request->input('tipo_documento'))),
        ]);

        $validator = Validator::make($request->all(), [
            'tipo_documento' => [
                'required',
                Rule::in(['RUC', 'DNI', 'OTRO']),
            ],
            'numero_documento' => [
                'required',
                'string',
                'max:20',
                Rule::unique('proveedores', 'numero_documento')
                    ->ignore($proveedor?->id),
            ],
            'razon_social' => [
                'required',
                'string',
                'max:150',
                function ($attribute, $value, $fail) {
                    if (!preg_match("/^[\pL\pM\pN\s.,&'’()\/-]+$/u", $value)) {
                        $fail('La razón social contiene caracteres no permitidos.');
                    }
                },
            ],
            'nombre_comercial' => ['nullable', 'string', 'max:150'],
            'contacto' => [
                'nullable',
                'string',
                'max:120',
                function ($attribute, $value, $fail) {
                    if ($value !== null && $value !== '' &&
                        !preg_match("/^[\pL\pM\s.'’-]+$/u", $value)) {
                        $fail('El contacto solo debe contener letras y caracteres válidos.');
                    }
                },
            ],
            'celular' => ['nullable', 'string', 'max:25'],
            'telefono' => ['nullable', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'observaciones' => ['nullable', 'string'],
            'activo' => ['required', 'boolean'],
        ], [
            'tipo_documento.required' => 'Selecciona el tipo de documento.',
            'numero_documento.required' => 'Ingresa el número de documento.',
            'numero_documento.unique' => 'Este documento ya está registrado.',
            'razon_social.required' => 'Ingresa la razón social del proveedor.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'activo.required' => 'Selecciona el estado del proveedor.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $tipo = $request->input('tipo_documento');
            $numero = (string) $request->input('numero_documento');

            if (
                in_array($tipo, ['RUC', 'DNI', 'OTRO'], true) &&
                $numero !== '' &&
                !DocumentoPeruano::esValido($tipo, $numero)
            ) {
                $mensaje = match ($tipo) {
                    'DNI' => 'El DNI debe tener exactamente 8 dígitos.',
                    'RUC' => 'El RUC debe tener 11 dígitos, un prefijo válido y un dígito verificador correcto.',
                    default => 'El documento contiene caracteres no permitidos.',
                };

                $validator->errors()->add('numero_documento', $mensaje);
            }

            foreach (['celular', 'telefono'] as $campo) {
                $numeroTelefono = $request->input($campo);

                if (
                    $numeroTelefono !== null &&
                    trim((string) $numeroTelefono) !== '' &&
                    !TelefonoInternacional::esValido($numeroTelefono)
                ) {
                    $validator->errors()->add(
                        $campo,
                        'Ingresa un número telefónico internacional válido.'
                    );
                }
            }
        });

        $datos = $validator->validate();

        $datos['celular'] = TelefonoInternacional::normalizar($datos['celular'] ?? null);
        $datos['telefono'] = TelefonoInternacional::normalizar($datos['telefono'] ?? null);

        return $datos;
    }
}