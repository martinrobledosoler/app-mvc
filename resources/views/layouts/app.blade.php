<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Productos') - {{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased min-h-screen">
    <nav class="bg-slate-800 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center gap-6">
                <a href="{{ route('productos.index') }}"
                   class="text-sm font-medium text-white hover:text-slate-300">
                    Productos
                </a>
                <a href="{{ route('servicios.index') }}"
                   class="text-sm font-medium text-white hover:text-slate-300">
                    Servicios
                </a>
            </div>
        </div>
    </nav>

    {{-- Toast de éxito/error: Alpine muestra el mensaje de sesión y lo oculta solo tras unos segundos --}}
    <div
        x-data="{
            show: false,
            message: '',
            type: 'success',
            notify(message, type = 'success') {
                this.message = message;
                this.type = type;
                this.show = true;
                setTimeout(() => (this.show = false), 3500);
            },
        }"
        @if (session('success'))
            x-init="notify(@js(session('success')), 'success')"
        @elseif (session('error'))
            x-init="notify(@js(session('error')), 'error')"
        @endif
        x-on:notify.window="notify($event.detail.message, $event.detail.type)"
        x-show="show"
        x-cloak
        x-transition
        class="fixed top-4 right-4 z-50 max-w-sm"
    >
        <div
            :class="type === 'success' ? 'bg-green-600' : 'bg-red-600'"
            class="text-white px-4 py-3 rounded-lg shadow-lg text-sm font-medium"
            x-text="message"
        ></div>
    </div>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>
</body>
</html>
