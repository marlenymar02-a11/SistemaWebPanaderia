<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConfiguracionContacto;
use Illuminate\Http\Request;

class ConfiguracionContactoController extends Controller
{
    public function index()
    {
        $configuracion = ConfiguracionContacto::first()
            ?? new ConfiguracionContacto();

        return view('contacto.index', compact('configuracion'));
    }

    public function update(Request $request)
    {
        // Limpiar espacios antes de validar.
        foreach ([
            'whatsapp',
            'telefono',
            'facebook_url',
            'instagram_url',
            'tiktok_url',
            'youtube_url',
            'mensaje_whatsapp',
        ] as $campo) {
            $valor = $request->input($campo);

            $request->merge([
                $campo => is_string($valor) && trim($valor) !== ''
                    ? trim($valor)
                    : null,
            ]);
        }

        $datos = $request->validate([
            'whatsapp' => [
                'required_if:whatsapp_activo,1',
                'nullable',
                'string',
                'max:30',
                'regex:/^[0-9]{8,15}$/',
            ],
            'telefono' => [
                'required_if:telefono_activo,1',
                'nullable',
                'string',
                'max:30',
                'regex:/^[0-9]{8,15}$/',
            ],
            'facebook_url' => [
                'required_if:facebook_activo,1',
                'nullable',
                'url',
                'max:255',
            ],
            'instagram_url' => [
                'required_if:instagram_activo,1',
                'nullable',
                'url',
                'max:255',
            ],
            'tiktok_url' => [
                'required_if:tiktok_activo,1',
                'nullable',
                'url',
                'max:255',
            ],
            'youtube_url' => [
                'required_if:youtube_activo,1',
                'nullable',
                'url',
                'max:255',
            ],
            'mensaje_whatsapp' => [
                'nullable',
                'string',
                'max:500',
            ],
        ], [
            'whatsapp.required_if' => 'Ingresa el número de WhatsApp antes de activarlo.',
            'whatsapp.regex' => 'El número de WhatsApp debe contener entre 8 y 15 dígitos, sin espacios ni símbolos.',
            'telefono.required_if' => 'Ingresa el número telefónico antes de activarlo.',
            'telefono.regex' => 'El teléfono debe contener entre 8 y 15 dígitos, sin espacios ni símbolos.',
            'facebook_url.required_if' => 'Ingresa el enlace de Facebook antes de activarlo.',
            'instagram_url.required_if' => 'Ingresa el enlace de Instagram antes de activarlo.',
            'tiktok_url.required_if' => 'Ingresa el enlace de TikTok antes de activarlo.',
            'youtube_url.required_if' => 'Ingresa el enlace de YouTube antes de activarlo.',
            '*.url' => 'Ingresa un enlace válido que incluya http:// o https://.',
        ]);

        $camposBooleanos = [
            'whatsapp_activo',
            'telefono_activo',
            'facebook_activo',
            'instagram_activo',
            'tiktok_activo',
            'youtube_activo',
        ];

        foreach ($camposBooleanos as $campo) {
            $datos[$campo] = $request->boolean($campo);
        }

        $configuracion = ConfiguracionContacto::firstOrNew();
        $configuracion->fill($datos);
        $configuracion->save();

        return redirect()
            ->route('admin.contacto.index')
            ->with('success', 'Los datos de contacto y redes sociales se guardaron correctamente.');
    }
}