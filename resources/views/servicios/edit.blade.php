@extends('layouts.app')

@section('title', 'Editar servicio')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Editar servicio</h1>
            <a href="{{ route('servicios.index') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600">
                &larr; Volver al listado
            </a>
        </div>

        <form
            action="{{ route('servicios.update', $servicio) }}"
            method="POST"
            class="bg-white border border-gray-200 rounded-lg shadow-sm p-6"
            x-data="servicioForm({
                nombre: @js(old('nombre', $servicio->nombre)),
                precio: @js(old('precio', $servicio->precio)),
                duracion: @js(old('duracion', $servicio->duracion)),
                errors: {
                    nombre: @js($errors->first('nombre')),
                    precio: @js($errors->first('precio')),
                    duracion: @js($errors->first('duracion')),
                },
            })"
            @submit="if (! validateAll()) $event.preventDefault()"
        >
            @csrf
            @method('PUT')

            @include('servicios._form')

            <div class="mt-6 flex justify-end gap-3">
                <a href="{{ route('servicios.index') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                    Cancelar
                </a>
                <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg shadow-sm hover:bg-indigo-700">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>
@endsection
