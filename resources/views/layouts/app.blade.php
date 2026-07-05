<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Jana Sijil')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-slate-900 text-slate-200 flex flex-col">
            <div class="px-6 py-5 text-xl font-bold border-b border-slate-700">🎓 Jana Sijil</div>
            <nav class="flex-1 px-3 py-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('dashboard') ? 'bg-slate-700' : '' }}">Dashboard</a>
                <a href="{{ route('templates.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('templates.*') ? 'bg-slate-700' : '' }}">Template &amp; Layout</a>
                <a href="{{ route('certificates.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-700 {{ request()->routeIs('certificates.*') ? 'bg-slate-700' : '' }}">Data Sijil</a>
            </nav>
        </aside>

        <main class="flex-1 p-6">
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 text-green-800 px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-100 text-red-800 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
