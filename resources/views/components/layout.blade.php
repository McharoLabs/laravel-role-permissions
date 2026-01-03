<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }}</title>

    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen text-black/70">

    {{-- Flash message --}}
    @if (session('success'))
        <div
            id="flash"
            class="p-4 text-center bg-green-50 text-green-600 font-semibold"
        >
            {{ session('success') }}
        </div>
    @endif

    {{-- Top Navigation Bar --}}
    <header class="bg-white shadow-sm">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3">

            {{-- LEFT: Logo + Menu --}}
            <div class="flex items-center gap-8">

                {{-- Laravel Logo --}}
                <a href="{{ route('home.index') }}" class="flex items-center gap-2">
                    <svg class="h-7 w-7 text-red-500" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 0L1.605 6v12L12 24l10.395-6V6L12 0z"/>
                    </svg>
                    <span class="text-lg font-bold text-gray-800">Laravel</span>
                </a>

                {{-- Navigation Links --}}
                <div class="hidden items-center gap-6 md:flex text-sm font-medium">
                    <a href="{{ route('home.index') }}" class="hover:text-red-500 {{ request()->routeIs('dashboard') ? 'text-red-500 font-semibold' : '' }}">Dashboard</a>
                    @can(\App\Enums\Permissions::VIEW_ROLES->value)
                        <a href="{{ route('roles.index') }}" class="hover:text-red-500 {{ request()->routeIs('roles.*') ? 'text-red-500 font-semibold' : '' }}">Roles</a>
                    @endcan
                    @can(\App\Enums\Permissions::VIEW_PERMISSIONS->value)
                        <a href="{{ route('permissions.index') }}" class="hover:text-red-500 {{ request()->routeIs('permissions.*') ? 'text-red-500 font-semibold' : '' }}">Permissions</a>
                    @endcan

                    @can(\App\Enums\Permissions::VIEW_ARTICLES->value)
                        <a href="{{ route('articles.index') }}" class="hover:text-red-500 {{ request()->routeIs('articles.*') ? 'text-red-500 font-semibold' : '' }}">Articles</a>
                    @endcan

                    @can(\App\Enums\Permissions::VIEW_USERS->value)
                        <a href="{{ route('users.index') }}" class="hover:text-red-500 {{ request()->routeIs('users.*') ? 'text-red-500 font-semibold' : '' }}">Users</a>
                    @endcan
                </div>
            </div>

            {{-- RIGHT: Authenticated User + Role + Logout --}}
            @auth
                <div class="flex items-center gap-4 text-sm">
                    <div class="flex items-center gap-1 text-gray-700">
                        <span class="font-semibold">{{ auth()->user()->name }}</span>
                        <span class="text-gray-400">•</span>
                        <span class="italic text-gray-500">
                            {{ Auth::user()->roles->pluck('name')->implode(', ') ?? 'User' }}
                        </span>

                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded bg-black/20 px-3 py-1.5 font-semibold hover:bg-red-500 hover:text-white transition">
                            Logout
                        </button>
                    </form>
                </div>
            @endauth

        </nav>
    </header>

    {{-- Optional Mini Header / Breadcrumb --}}
    @isset($header)
        <div class="bg-gray-50 border-b">
            <div class="max-w-7xl mx-auto px-4 py-3">
                {{ $header }}
            </div>
        </div>
    @endisset

    {{-- Page Content --}}
    <main class="max-w-7xl mx-auto px-4 py-6">
        {{ $slot }}
    </main>

    {{-- Auto-hide flash message --}}
    <script>
        setTimeout(() => {
            const flash = document.getElementById('flash');
            if (flash) flash.remove();
        }, 3000);
    </script>

</body>
</html>
