@extends('layouts.app')

@section('title', 'Servicios')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Servicios</h1>
        <a href="{{ route('servicios.create') }}"
           class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg shadow-sm hover:bg-indigo-700">
            + Nuevo servicio
        </a>
    </div>

    <div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Precio</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Duración</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody id="servicios-tbody" class="bg-white divide-y divide-gray-200">
                @forelse ($servicios as $servicio)
                    <tr id="servicio-row-{{ $servicio->id }}">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $servicio->nombre }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">
                            {{ $servicio->descripcion ?: '—' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">
                            ${{ number_format($servicio->precio, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">
                            {{ $servicio->duracion }} min
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div x-data="{ open: false }" class="inline-flex items-center gap-4">
                                <a href="{{ route('servicios.edit', $servicio) }}"
                                   class="text-indigo-600 hover:text-indigo-900">
                                    Editar
                                </a>
                                <button type="button" @click="open = true" class="text-red-600 hover:text-red-900">
                                    Eliminar
                                </button>

                                {{-- Modal de confirmación: se teletransporta al <body> para no romper el layout de la tabla --}}
                                <template x-teleport="body">
                                    <div
                                        x-show="open"
                                        x-cloak
                                        x-transition
                                        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 px-4"
                                    >
                                        <div @click.outside="open = false" class="bg-white rounded-lg shadow-xl max-w-sm w-full p-6 text-left">
                                            <h2 class="text-lg font-semibold text-gray-900">Eliminar servicio</h2>
                                            <p class="mt-2 text-sm text-gray-600">
                                                ¿Seguro que querés eliminar
                                                <span class="font-medium">{{ $servicio->nombre }}</span>?
                                                Esta acción no se puede deshacer.
                                            </p>
                                            <div class="mt-6 flex justify-end gap-3">
                                                <button type="button" @click="open = false"
                                                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                                                    Cancelar
                                                </button>
                                                <button
                                                    type="button"
                                                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700"
                                                    hx-delete="{{ route('servicios.destroy', $servicio) }}"
                                                    hx-target="#servicio-row-{{ $servicio->id }}"
                                                    hx-swap="outerHTML"
                                                    @click="open = false"
                                                    @htmx:after-request="if ($event.detail.successful) { window.dispatchEvent(new CustomEvent('notify', { detail: { message: 'Servicio eliminado correctamente.' } })) }"
                                                >
                                                    Confirmar eliminación
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">
                            No hay servicios cargados todavía.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $servicios->links() }}
    </div>
@endsection
