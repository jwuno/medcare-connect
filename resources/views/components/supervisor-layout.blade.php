<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Medical Assistance Case Management System') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-slate-50 font-sans antialiased text-slate-900">
    @php
        $supervisor = Auth::guard('personnel')->user();
        $isDashboard = request()->routeIs('supervisor.dashboard');
        $isReports = request()->routeIs('supervisor.reports*');
    @endphp

    <div
        class="min-h-screen"
        x-data="{ sidebarOpen: false }"
        @keydown.escape.window="sidebarOpen = false"
    >
        {{-- Mobile backdrop --}}
        <div
            x-cloak
            x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-slate-950/40 lg:hidden"
        ></div>

        {{-- Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        >
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-5">
                <div class="flex min-w-0 items-center gap-3">
                    <img
                        src="{{ asset('images/pswdo-logo.jpg') }}"
                        alt="PSWDO Logo"
                        class="h-12 w-12 shrink-0 object-contain"
                    >

                    <div class="min-w-0 leading-tight">
                        <p class="text-xs font-bold uppercase tracking-wide text-red-800">
                            Provincial Social
                        </p>
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-900">
                            Welfare and
                        </p>
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-900">
                            Development Office
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    @click="sidebarOpen = false"
                    class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden"
                    aria-label="Close navigation"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <div class="px-5 py-4">
                <div class="h-0.5 bg-red-800"></div>
                <p class="mt-3 text-xs leading-5 text-slate-500">
                    Medical Assistance Case Management System
                </p>
            </div>

            <nav class="flex-1 px-3 py-3">
                <p class="px-3 pb-3 text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">
                    Supervisor Workspace
                </p>

                <a
                    href="{{ route('supervisor.dashboard') }}"
                    @click="sidebarOpen = false"
                    @class([
                        'mb-1 flex items-center gap-3 rounded-lg border-l-2 px-3 py-3 text-sm transition',
                        'border-red-800 bg-red-50 font-semibold text-red-800' => $isDashboard,
                        'border-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900' => !$isDashboard,
                    ])
                >
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M3 10.5 12 3l9 7.5M5.5 9.5V21h13V9.5M9.5 21v-6h5v6" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a
                    href="{{ route('supervisor.reports') }}"
                    @click="sidebarOpen = false"
                    @class([
                        'flex items-center gap-3 rounded-lg border-l-2 px-3 py-3 text-sm transition',
                        'border-red-800 bg-red-50 font-semibold text-red-800' => $isReports,
                        'border-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900' => !$isReports,
                    ])
                >
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M4 19V5M4 19h16M8 16v-4M12 16V8M16 16v-7" />
                    </svg>
                    <span>Reports</span>
                </a>
            </nav>

            <div class="border-t border-slate-200 p-4">
                <div class="flex items-center gap-3 px-2 py-2">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-red-100 bg-red-50">
                        <span class="text-sm font-bold text-red-800">
                            {{ strtoupper(substr($supervisor?->name ?? 'S', 0, 1)) }}
                        </span>
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-900">
                            {{ $supervisor?->name ?? 'Supervisor' }}
                        </p>
                        <p class="text-xs text-slate-500">PSWDO Supervisor</p>
                    </div>
                </div>


            </div>
        </aside>

        {{-- Main area --}}
        <div class="min-w-0 lg:pl-72">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
                <div class="flex min-h-[72px] items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
                    <div class="flex min-w-0 items-center gap-3">
                        <button
                            type="button"
                            @click="sidebarOpen = true"
                            class="rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-50 lg:hidden"
                            aria-label="Open navigation"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-900">
                                Medical Assistance Case Management System
                            </p>
                            <p class="hidden text-xs text-slate-500 sm:block">
                                Provincial Social Welfare and Development Office
                            </p>
                        </div>
                    </div>

                    <div class="relative" x-data="{ profileOpen: false }" @keydown.escape.window="profileOpen = false">
                        <button type="button" @click="profileOpen = !profileOpen" class="flex h-10 w-10 items-center justify-center rounded-full border border-red-100 bg-red-50 font-bold text-red-800" aria-label="Open profile menu" aria-haspopup="true" :aria-expanded="profileOpen.toString()">
                            {{ strtoupper(substr($supervisor?->name ?? 'S', 0, 1)) }}
                        </button>
                        <div x-cloak x-show="profileOpen" @click.outside="profileOpen = false" x-transition class="absolute right-0 top-12 z-50 w-64 rounded-xl border border-slate-200 bg-white p-3 shadow-xl">
                            <p class="truncate text-sm font-bold text-slate-900">{{ $supervisor?->name ?? 'Supervisor' }}</p>
                            <p class="mt-1 text-xs capitalize text-slate-500">{{ str_replace('_', ' ', $supervisor?->role ?? 'supervisor') }} account · {{ $supervisor?->username ?? $supervisor?->email }}</p>
                            <a href="{{ route('password.change.edit', ['guard' => 'personnel']) }}" class="mt-3 block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Change Password</a>
                            <form method="POST" action="{{ route('personnel.logout') }}">@csrf<button class="block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-red-700 hover:bg-red-50">Log out</button></form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="min-w-0">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
