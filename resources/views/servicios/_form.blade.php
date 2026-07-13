@php
    $errorClass = 'block w-full rounded-lg border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-0';
    $normalClass = 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-200';
    $invalidClass = 'border-red-400 focus:border-red-500 focus:ring-red-200';
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
    <div class="sm:col-span-2">
        <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
        <input
            type="text"
            name="nombre"
            id="nombre"
            required
            maxlength="255"
            x-model="values.nombre"
            @blur="validateField('nombre')"
            :class="errors.nombre ? '{{ $invalidClass }}' : '{{ $normalClass }}'"
            class="{{ $errorClass }}"
            placeholder="Ej: Corte de cabello"
        >
        <p class="mt-1 text-sm text-red-600" x-show="errors.nombre" x-text="errors.nombre" x-cloak></p>
    </div>

    <div>
        <label for="precio" class="block text-sm font-medium text-gray-700 mb-1">Precio</label>
        <input
            type="number"
            step="0.01"
            min="0"
            required
            name="precio"
            id="precio"
            x-model.number="values.precio"
            @blur="validateField('precio')"
            :class="errors.precio ? '{{ $invalidClass }}' : '{{ $normalClass }}'"
            class="{{ $errorClass }}"
            placeholder="0.00"
        >
        <p class="mt-1 text-sm text-red-600" x-show="errors.precio" x-text="errors.precio" x-cloak></p>
    </div>

    <div>
        <label for="duracion" class="block text-sm font-medium text-gray-700 mb-1">Duración (minutos)</label>
        <input
            type="number"
            step="1"
            min="1"
            required
            name="duracion"
            id="duracion"
            x-model.number="values.duracion"
            @blur="validateField('duracion')"
            :class="errors.duracion ? '{{ $invalidClass }}' : '{{ $normalClass }}'"
            class="{{ $errorClass }}"
            placeholder="30"
        >
        <p class="mt-1 text-sm text-red-600" x-show="errors.duracion" x-text="errors.duracion" x-cloak></p>
    </div>

    <div class="sm:col-span-2">
        <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
        <textarea
            name="descripcion"
            id="descripcion"
            rows="4"
            class="{{ $errorClass }} {{ $errors->has('descripcion') ? $invalidClass : $normalClass }}"
            placeholder="Detalles del servicio (opcional)"
        >{{ old('descripcion', $servicio->descripcion) }}</textarea>
        @error('descripcion')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
