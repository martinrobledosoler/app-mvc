<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use App\Http\Requests\StoreServicioRequest;
use App\Http\Requests\UpdateServicioRequest;
use Illuminate\Support\Facades\DB;
use Throwable;

class ServicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $servicios = Servicio::latest()->paginate(10);

        return view('servicios.index', compact('servicios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $servicio = new Servicio();

        return view('servicios.create', compact('servicio'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServicioRequest $request)
    {
        $data = $request->validated();

        try {
            DB::transaction(function () use ($data) {
                Servicio::create($data);
            });
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'No se pudo crear el servicio. Intentá nuevamente.');
        }

        return redirect()->route('servicios.index')->with('success', 'Servicio creado correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Servicio $servicio)
    {
        return view('servicios.edit', compact('servicio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateServicioRequest $request, Servicio $servicio)
    {
        $data = $request->validated();

        try {
            DB::transaction(function () use ($servicio, $data) {
                $servicio->update($data);
            });
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'No se pudo actualizar el servicio. Intentá nuevamente.');
        }

        return redirect()->route('servicios.index')->with('success', 'Servicio actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Servicio $servicio)
    {
        try {
            $servicio->delete();
        } catch (Throwable $e) {
            report($e);

            return response('No se pudo eliminar el servicio.', 422);
        }

        // El botón "Eliminar" de la tabla (servicios/index.blade.php) llama a esta ruta vía HTMX
        // con hx-target apuntando a la <tr> y hx-swap="outerHTML": HTMX toma el body de esta
        // respuesta y reemplaza la fila con eso. Devolviendo 200 con body vacío, la fila se
        // reemplaza por "nada" y desaparece de la tabla sin recargar la página.
        return response('', 200);
    }
}
