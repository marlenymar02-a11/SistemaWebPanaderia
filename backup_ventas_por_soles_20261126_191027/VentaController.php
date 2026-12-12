<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\MedioPago;
use App\Models\Producto;
use App\Models\Produccion;
use App\Models\Venta;
use App\Services\VentaService;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index()
    {
        $ventas=Venta::with(['cliente','usuario','medioPago','comprobante'])->orderByDesc('id')->paginate(15);
        return view('ventas.index',compact('ventas'));
    }

    public function create()
    {
        $productos = Producto::where('activo', true)
            ->where(function ($query) {
                $query->where('stock_actual', '>', 0)
                    ->orWhereIn('id', Produccion::select('producto_id')
                        ->where('estado', 'pendiente'));
            })
            ->with('unidadMedida')
            ->orderBy('nombre')
            ->get();        $clientes=Cliente::with('user')->whereHas('user')->get();
        $medios=MedioPago::where('activo',true)->orderBy('nombre')->get();
        return view('ventas.create',compact('productos','clientes','medios'));
    }

    public function store(Request $request, VentaService $service)
    {
        $data=$request->validate([
            'cliente_id'=>'nullable|exists:clientes,id',
            'medio_pago_id'=>'required|exists:medios_pago,id',
            'descuento'=>'nullable|numeric|min:0',
            'observaciones'=>'nullable|string|max:2000',
            'items'=>'required|array|min:1',
            'items.*.producto_id'=>'required|exists:productos,id',
            'items.*.cantidad'=>'required|numeric|gt:0',
        ]);
        $venta=$service->registrar($data,(int)$request->user()->id);
        return redirect()->route('ventas.show',$venta)->with('success','Venta registrada correctamente.');
    }

    public function show(Venta $venta)
    {
        $venta->load(['detalles.producto','cliente.user','usuario','medioPago','comprobante','anulador']);
        return view('ventas.show',compact('venta'));
    }

    public function anular(Request $request, Venta $venta, VentaService $service)
    {
        $data=$request->validate(['motivo_anulacion'=>'required|string|min:5|max:1000']);
        $service->anular($venta->id,(int)$request->user()->id,$data['motivo_anulacion']);
        return redirect()->route('ventas.show',$venta)->with('success','Venta anulada. El stock y la caja fueron compensados.');
    }
}