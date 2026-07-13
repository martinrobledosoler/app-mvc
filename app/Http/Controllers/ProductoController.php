<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);
        $perPage = in_array($perPage, [10, 50, 100], true) ? $perPage : 10;

        $productos = Producto::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%' . $request->string('q') . '%';

                $query->where(function ($query) use ($term) {
                    $query->where('nombre', 'like', $term)
                        ->orWhere('descripcion', 'like', $term);
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        // El buscador (productos/index.blade.php) dispara esta misma ruta vía HTMX en cada
        // tecleo (hx-get + hx-target="#productos-table"). Ahí solo necesita el fragmento de la
        // tabla, no la página completa con navbar/layout, así que devolvemos únicamente el partial.
        if ($request->header('HX-Request')) {
            return view('productos._table', compact('productos'));
        }

        return view('productos.index', compact('productos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $producto = new Producto();

        return view('productos.create', compact('producto'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductoRequest $request)
    {
        $data = $request->validated();

        try {
            DB::transaction(function () use ($data) {
                Producto::create($data);
            });
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'No se pudo crear el producto. Intentá nuevamente.');
        }

        return redirect()->route('productos.index')->with('success', 'Producto creado correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $data = $request->validated();

        try {
            DB::transaction(function () use ($producto, $data) {
                $producto->update($data);
            });
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'No se pudo actualizar el producto. Intentá nuevamente.');
        }

        return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        try {
            $producto->delete();
        } catch (Throwable $e) {
            report($e);

            return response('No se pudo eliminar el producto.', 422);
        }

        // El botón "Eliminar" de la tabla (productos/index.blade.php) llama a esta ruta vía HTMX
        // con hx-target apuntando a la <tr> y hx-swap="outerHTML": HTMX toma el body de esta
        // respuesta y reemplaza la fila con eso. Devolviendo 200 con body vacío, la fila se
        // reemplaza por "nada" y desaparece de la tabla sin recargar la página.
        return response('', 200);
    }

    /**
     * Export all products as a CSV file.
     */
    public function export()
    {
        $filename = 'productos_' . now()->format('Y_m_d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');

            // BOM para que Excel detecte UTF-8 y no rompa tildes/ñ.
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, ['ID', 'Nombre', 'Descripción', 'Precio', 'Stock', 'Creado']);

            Producto::query()->orderBy('id')->chunk(200, function ($productos) use ($file) {
                foreach ($productos as $producto) {
                    fputcsv($file, [
                        $producto->id,
                        $producto->nombre,
                        $producto->descripcion,
                        $producto->precio,
                        $producto->stock,
                        $producto->created_at,
                    ]);
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
