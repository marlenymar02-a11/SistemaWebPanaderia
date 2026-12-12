<?php


namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\UnidadMedida;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->input('buscar', ''));
        $estado = $request->input('estado') ?? '';
        $categoriaId = $request->input('categoria_id') ?? '';

        $productos = Producto::with(['categoria', 'unidadMedida'])
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($subquery) use ($buscar) {
                    $subquery->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('descripcion', 'like', "%{$buscar}%");
                });
            })
            ->when($estado !== '', function ($query) use ($estado) {
                $query->where('activo', (int) $estado);
            })
            ->when($categoriaId !== '', function ($query) use ($categoriaId) {
                $query->where('categoria_id', $categoriaId);
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        $categorias = Categoria::where('tipo', 'producto')
            ->orderBy('nombre')
            ->get();

        $buscarActual = $buscar;
        $estadoActual = $estado;
        $categoriaActual = $categoriaId;

        return view('productos.index', compact(
            'productos',
            'categorias',
            'buscarActual',
            'estadoActual',
            'categoriaActual'
        ));
    }

    public function show(Producto $producto)
    {
        $producto->load(['categoria', 'unidadMedida']);

        return view('productos.show', compact('producto'));
    }

    public function create()
    {
        $categorias = Categoria::where('tipo', 'producto')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        $unidades = UnidadMedida::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('productos.create', compact('categorias', 'unidades'));
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);

        if ($request->hasFile('imagen')) {
            $archivoImagen = $request->file('imagen');
            $nombreImagen = $archivoImagen->hashName();
            $archivoImagen->move(public_path('imagenes-productos'), $nombreImagen);
            $datos['imagen'] = 'imagenes-productos/' . $nombreImagen;
        } else {
            unset($datos['imagen']);
        }

        Producto::create($datos);

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::where('tipo', 'producto')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        $unidades = UnidadMedida::where('activo', true)
            ->orWhere('id', $producto->unidad_medida_id)
            ->orderBy('nombre')
            ->get();

        return view('productos.edit', compact('producto', 'categorias', 'unidades'));
    }

    public function update(Request $request, Producto $producto)
    {
        $datos = $this->validar($request);
        $imagenAnterior = $producto->imagen;

        if ($request->hasFile('imagen')) {
            $archivoImagen = $request->file('imagen');
            $nombreImagen = $archivoImagen->hashName();
            $archivoImagen->move(public_path('imagenes-productos'), $nombreImagen);
            $datos['imagen'] = 'imagenes-productos/' . $nombreImagen;
        } else {
            unset($datos['imagen']);
        }

        $producto->update($datos);

        if (
            $request->hasFile('imagen')
            && $imagenAnterior
            && $imagenAnterior !== $producto->imagen
        ) {
            if (str_starts_with($imagenAnterior, 'imagenes-productos/')) {
                $rutaAnterior = public_path('imagenes-productos/' . basename($imagenAnterior));

                if (is_file($rutaAnterior)) {
                    @unlink($rutaAnterior);
                }
            }
        }

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

        public function destroy(Producto $producto)
    {
        $imagen = $producto->imagen;

        try {
            $producto->delete();
        } catch (QueryException $e) {
            return back()->with(
                'error',
                'No se puede eliminar este producto porque tiene registros relacionados. Puedes desactivarlo en su lugar.'
            );
        }

        if ($imagen && str_starts_with($imagen, 'imagenes-productos/')) {
            $rutaImagen = public_path('imagenes-productos/' . basename($imagen));

            if (is_file($rutaImagen)) {
                @unlink($rutaImagen);
            }
        }

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto eliminado definitivamente.');
    }

    public function desactivar(Producto $producto)
    {
        $producto->update(['activo' => false]);

        return back()->with(
            'success',
            'Producto desactivado correctamente. Se conserva su registro.'
        );
    }

    public function activar(Producto $producto)
    {
        $producto->update(['activo' => true]);

        return back()->with(
            'success',
            'Producto activado correctamente.'
        );
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'categoria_id' => ['required', 'exists:categorias,id'],
            'unidad_medida_id' => ['required', 'exists:unidades_medida,id'],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cantidad_presentacion' => ['required', 'numeric', 'gt:0'],
            'precio_presentacion' => ['required', 'numeric', 'gte:0'],
            'modalidad_venta' => ['required', 'in:presentacion,unidad,importe,ambos'],
            'activo' => ['required', 'boolean'],
        ], [
            'categoria_id.required' => 'Selecciona una categoría.',
            'unidad_medida_id.required' => 'Selecciona una unidad de medida.',
            'nombre.required' => 'Escribe el nombre del producto.',
            'imagen.image' => 'El archivo seleccionado debe ser una imagen.',
            'imagen.mimes' => 'La imagen debe estar en formato JPG, JPEG, PNG o WEBP.',
            'imagen.max' => 'La imagen no debe superar los 2 MB.',
            'cantidad_presentacion.gt' => 'La cantidad de la presentación debe ser mayor que cero.',
            'precio_presentacion.required' => 'Escribe el precio de venta de la presentación.',
        ]);
    }
}
