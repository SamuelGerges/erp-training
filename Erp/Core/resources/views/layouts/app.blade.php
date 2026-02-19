<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard')</title>

    {{-- If you use Breeze + Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
<div class="min-h-screen flex">

    {{-- Sidebar --}}
    <aside class="w-64 bg-white border-r">
        <div class="p-4 font-bold text-lg">
            ERP Dashboard
        </div>

        <nav class="px-2 space-y-1">
            <a href="{{ route('dashboard') }}"
               class="block px-3 py-2 rounded hover:bg-gray-100">
                Dashboard
            </a>

            <a href="{{ route('vacation.index') }}"
               class="block px-3 py-2 rounded hover:bg-gray-100">
                Vacation
            </a>

            <a href="{{ route('gl.journals.index') }}"
               class="block px-3 py-2 rounded hover:bg-gray-100">
                GL Journals
            </a>
            <a href="{{ route('gl.statement') }}"
               class="block px-3 py-2 rounded hover:bg-gray-100">
                Account Statement
            </a>

        </nav>

        <div class="p-4 border-t mt-4">
            <div class="text-sm text-gray-600 mb-2">
                {{ auth()->user()->name }}
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left px-3 py-2 rounded bg-gray-900 text-white hover:opacity-90">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <main class="flex-1 p-6">
        @yield('content')
    </main>

</div>
</body>
</html>
