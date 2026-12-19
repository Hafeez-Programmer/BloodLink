<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <div class="flex min-h-screen">
        @include('partials.sidebar', ['portalRole' => $portalRole ?? 'donor'])

        <div class="flex min-w-0 flex-1 flex-col">
            @include('partials.topbar')

            <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8">
                @include('partials.alerts')
                @yield('content')
            </main>

            @include('partials.footer', ['compact' => true])
        </div>
    </div>

    @stack('scripts')
</body>
</html>
