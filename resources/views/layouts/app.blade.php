<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
    @auth
        <div class="flex min-h-screen flex-col md:flex-row">
            <aside @class([
                'w-full shrink-0 text-white md:w-56',
                'bg-[#223a70]' => auth()->user()->managesMasters(),
                'bg-[#1f6b4a]' => ! auth()->user()->managesMasters(),
            ])>
                <a href="{{ route('dashboard') }}" class="block px-4 py-4">
                    <x-logo />
                </a>
                <nav class="flex gap-1 overflow-x-auto px-2 pb-3 md:block md:space-y-1 md:px-2 md:pb-0">
                    <a href="{{ route('dashboard') }}" class="block whitespace-nowrap rounded px-3 py-2 text-sm {{ request()->routeIs('dashboard') ? 'bg-gray-700' : 'hover:bg-gray-800' }}">{{ __('nav.dashboard') }}</a>
                    @can('viewAny', App\Models\Report::class)
                        <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-2 whitespace-nowrap rounded px-3 py-2 text-sm {{ request()->routeIs('admin.reports.*') ? 'bg-gray-700' : 'hover:bg-gray-800' }}">
                            <x-icon name="reports" />
                            {{ __('nav.reports') }}
                        </a>
                    @endcan
                    @can('viewAny', App\Models\Direction::class)
                        <a href="{{ route('admin.directions.index') }}" class="flex items-center gap-2 whitespace-nowrap rounded px-3 py-2 text-sm {{ request()->routeIs('admin.directions.*') ? 'bg-gray-700' : 'hover:bg-gray-800' }}">
                            <x-icon name="directions" />
                            {{ __('nav.directions') }}
                        </a>
                    @endcan
                    @can('viewAny', App\Models\User::class)
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2 whitespace-nowrap rounded px-3 py-2 text-sm {{ request()->routeIs('admin.users.*') ? 'bg-gray-700' : 'hover:bg-gray-800' }}">
                            <x-icon name="user" />
                            {{ __('nav.users') }}
                        </a>
                    @endcan
                    @can('viewAny', App\Models\Customer::class)
                        <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-2 whitespace-nowrap rounded px-3 py-2 text-sm {{ request()->routeIs('admin.customers.*') ? 'bg-gray-700' : 'hover:bg-gray-800' }}">
                            <x-icon name="customers" />
                            {{ __('nav.customers') }}
                        </a>
                    @endcan
                    @can('viewAny', App\Models\Shipping::class)
                        <a href="{{ route('admin.shippings.index') }}" class="flex items-center gap-2 whitespace-nowrap rounded px-3 py-2 text-sm {{ request()->routeIs('admin.shippings.*') ? 'bg-gray-700' : 'hover:bg-gray-800' }}">
                            <x-icon name="shippings" />
                            {{ __('nav.shippings') }}
                        </a>
                    @endcan
                    @can('viewAny', App\Models\Depot::class)
                        <a href="{{ route('admin.depots.index') }}" class="flex items-center gap-2 whitespace-nowrap rounded px-3 py-2 text-sm {{ request()->routeIs('admin.depots.*') ? 'bg-gray-700' : 'hover:bg-gray-800' }}">
                            <x-icon name="depots" />
                            {{ __('nav.depots') }}
                        </a>
                    @endcan
                </nav>
            </aside>
            <div class="flex min-w-0 flex-1 flex-col">
                <header class="flex items-center justify-end gap-4 border-b bg-white px-6 py-3">
                    <p class="flex items-center gap-2 text-sm">
                        {{ auth()->user()->name }}
                        <span @class([
                            'rounded px-2 py-0.5 text-xs text-white',
                            'bg-[#223a70]' => auth()->user()->managesMasters(),
                            'bg-[#1f6b4a]' => ! auth()->user()->managesMasters(),
                        ])>{{ __('roles.'.auth()->user()->role) }}</span>
                    </p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-[#19448e]">{{ __('nav.logout') }}</button>
                    </form>
                </header>
                <main class="px-6 py-6">
                    <h1 class="mb-6 flex items-center gap-2 text-xl font-semibold">
                        @if (request()->routeIs('admin.users.*'))
                            <x-icon name="user" />
                        @elseif (request()->routeIs('admin.customers.*'))
                            <x-icon name="customers" />
                        @elseif (request()->routeIs('admin.shippings.*'))
                            <x-icon name="shippings" />
                        @elseif (request()->routeIs('admin.depots.*'))
                            <x-icon name="depots" />
                        @elseif (request()->routeIs('admin.reports.*'))
                            <x-icon name="reports" />
                        @elseif (request()->routeIs('admin.directions.*'))
                            <x-icon name="directions" />
                        @endif
                        @yield('title')
                    </h1>
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        <header class="border-b bg-white">
            <div class="mx-auto flex max-w-3xl items-center px-4 py-3">
                <a href="{{ route('login') }}" class="block">
                    <x-logo tone="light" />
                </a>
            </div>
        </header>
        <main class="mx-auto max-w-3xl px-4 py-6">
            @yield('content')
        </main>
    @endauth
    @stack('scripts')
</body>
</html>
