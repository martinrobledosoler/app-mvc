<div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Precio</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
            </tr>
        </thead>
        <tbody id="productos-tbody" class="bg-white divide-y divide-gray-200">
            @forelse ($productos as $producto)
                <tr id="producto-row-{{ $producto->id }}">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $producto->nombre }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">
                        {{ $producto->descripcion ?: '—' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">
                        ${{ number_format($producto->precio, 2) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">
                        {{ $producto->stock }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div x-data="{ open: false }" class="inline-flex items-center gap-4">
                            <a href="{{ route('productos.edit', $producto) }}"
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
                                        <h2 class="text-lg font-semibold text-gray-900">Eliminar producto</h2>
                                        <p class="mt-2 text-sm text-gray-600">
                                            ¿Seguro que querés eliminar
                                            <span class="font-medium">{{ $producto->nombre }}</span>?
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
                                                hx-delete="{{ route('productos.destroy', $producto) }}"
                                                hx-target="#producto-row-{{ $producto->id }}"
                                                hx-swap="outerHTML"
                                                @click="open = false"
                                                @htmx:after-request="if ($event.detail.successful) { window.dispatchEvent(new CustomEvent('notify', { detail: { message: 'Producto eliminado correctamente.' } })) }"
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
                        @if (request('q'))
                            No se encontraron productos para "{{ request('q') }}".
                        @else
                            No hay productos cargados todavía.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $productos->links() }}
</div>
