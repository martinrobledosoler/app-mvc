@extends('layouts.app')

@section('title', 'Productos')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Productos</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('productos.export') }}"
               class="inline-flex items-center px-4 py-2 bg-white text-gray-700 text-sm font-medium rounded-lg shadow-sm border border-gray-300 hover:bg-gray-50">
                Exportar CSV
            </a>
            <a href="{{ route('productos.create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg shadow-sm hover:bg-indigo-700">
                + Nuevo producto
            </a>
        </div>
    </div>

    <form
        class="mb-4 flex flex-wrap items-center gap-3"
        hx-get="{{ route('productos.index') }}"
        hx-trigger="input changed delay:300ms from:find input[name='q'], search from:find input[name='q'], change from:find select[name='per_page']"
        hx-target="#productos-table"
        hx-swap="innerHTML"
        hx-push-url="true"
        hx-indicator="#buscador-indicador"
    >
        <div class="relative max-w-sm flex-1">
            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Buscar por nombre o descripción..."
                class="block w-full rounded-lg border border-gray-300 pl-3 pr-9 py-2 text-sm shadow-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
            >
            <svg id="buscador-indicador"
                 class="htmx-indicator absolute right-2.5 top-1/2 -translate-y-1/2 h-4 w-4 animate-spin text-gray-400"
                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-600">
            Mostrar
            <select
                name="per_page"
                class="rounded-lg border border-gray-300 text-sm py-2 pl-2 pr-8 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
            >
                @foreach ([10, 50, 100] as $option)
                    <option value="{{ $option }}" @selected((int) request('per_page', 10) === $option)>
                        {{ $option }}
                    </option>
                @endforeach
            </select>
            registros
        </label>
    </form>

    <div id="productos-table">
        @include('productos._table')
    </div>
@endsection
