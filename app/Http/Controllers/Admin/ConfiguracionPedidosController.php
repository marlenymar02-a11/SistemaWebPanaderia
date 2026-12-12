<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConfiguracionPedido;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ConfiguracionPedidosController extends Controller
{
    private array $diasSemana = [
        'lunes',
        'martes',
        'miercoles',
        'jueves',
        'viernes',
        'sabado',
        'domingo',
    ];

    private array $tiposHorario = [
        'horario_recepcion',
        'horario_recojo',
        'horario_delivery',
    ];

    public function index()
    {
        $configuracion = ConfiguracionPedido::first()
            ?? new ConfiguracionPedido([
                'maximo_sin_adelanto' => 20,
                'porcentaje_adelanto' => 50,
                'pedidos_activos' => true,
                'costo_delivery' => 3.00,
                'delivery_activo' => true,
            ]);

        $configuracion->setAttribute(
            'limite_sin_adelanto',
            $configuracion->maximo_sin_adelanto ?? 20
        );

        foreach ($this->tiposHorario as $tipo) {
            if (empty($configuracion->{$tipo})) {
                $configuracion->{$tipo} = $this->horarioVacio();
            }
        }

        return view('configuracion-pedidos.index', compact('configuracion'));
    }

    private function horarioVacio(): array
    {
        $horario = [];

        foreach ($this->diasSemana as $dia) {
            $horario[$dia] = [
                'activo' => false,
                'todo_el_dia' => false,
                'hora_inicio' => '',
                'hora_fin' => '',
            ];
        }

        return $horario;
    }

    public function update(Request $request)
    {
        $reglas = [
            'limite_sin_adelanto' => [
                'required',
                'numeric',
                'min:0',
                'max:100000',
            ],
            'porcentaje_adelanto' => [
                'required',
                'numeric',
                'gt:0',
                'max:100',
            ],
            'costo_delivery' => [
                'required',
                'numeric',
                'min:0',
                'max:1000',
            ],
        ];

        foreach ($this->tiposHorario as $tipo) {
            $reglas[$tipo] = ['nullable', 'array'];

            foreach ($this->diasSemana as $dia) {
                $reglas["{$tipo}.{$dia}.activo"] = ['nullable', 'boolean'];
                $reglas["{$tipo}.{$dia}.todo_el_dia"] = ['nullable', 'boolean'];
                $reglas["{$tipo}.{$dia}.hora_inicio"] = [
                    'nullable',
                    'date_format:H:i',
                ];
                $reglas["{$tipo}.{$dia}.hora_fin"] = [
                    'nullable',
                    'date_format:H:i',
                ];
            }
        }

        $datos = $request->validate($reglas);

        $horarios = [];

        foreach ($this->tiposHorario as $tipo) {
            $horarios[$tipo] = [];

            foreach ($this->diasSemana as $dia) {
                $activo = $request->boolean("{$tipo}.{$dia}.activo");
                $todoElDia = $request->boolean("{$tipo}.{$dia}.todo_el_dia");

                $inicio = $request->input("{$tipo}.{$dia}.hora_inicio");
                $fin = $request->input("{$tipo}.{$dia}.hora_fin");

                if ($activo && !$todoElDia) {
                    if (empty($inicio) || empty($fin)) {
                        throw ValidationException::withMessages([
                            "{$tipo}.{$dia}.hora_inicio" =>
                                "Debes indicar el horario de inicio y fin para {$dia}.",
                        ]);
                    }

                    if ($fin <= $inicio) {
                        throw ValidationException::withMessages([
                            "{$tipo}.{$dia}.hora_fin" =>
                                "La hora de fin debe ser posterior a la hora de inicio para {$dia}.",
                        ]);
                    }
                }

                $horarios[$tipo][$dia] = [
                    'activo' => $activo,
                    'todo_el_dia' => $activo && $todoElDia,
                    'hora_inicio' => $activo && !$todoElDia ? $inicio : null,
                    'hora_fin' => $activo && !$todoElDia ? $fin : null,
                ];
            }
        }

        $configuracion = ConfiguracionPedido::firstOrCreate([]);

        $configuracion->fill([
            'maximo_sin_adelanto' => $datos['limite_sin_adelanto'],
            'porcentaje_adelanto' => $datos['porcentaje_adelanto'],
            'pedidos_activos' => $request->boolean('pedidos_activos'),
            'delivery_activo' => $request->boolean('delivery_activo'),
            'costo_delivery' => $datos['costo_delivery'],
            ...$horarios,
        ]);

        $configuracion->save();

        return redirect()
            ->route('admin.configuracion-pedidos.index')
            ->with('success', 'La configuración de pedidos, horarios y adelantos se guardó correctamente.');
    }
}