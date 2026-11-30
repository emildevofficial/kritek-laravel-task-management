<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tasks') | Task Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex max-w-5xl items-center px-6 py-5">
            <a href="{{ route('tasks.index') }}"
               class="text-xl font-semibold text-slate-900">
                Task Management
            </a>
        </nav>
    </header>

    <main class="mx-auto max-w-5xl px-6 py-8">

        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>