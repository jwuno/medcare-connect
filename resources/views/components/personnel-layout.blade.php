<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        {{ config('app.name', 'Medical Assistance Case Management System') }}
    </title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">

    <link
        href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700"
        rel="stylesheet"
    />

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important}</style>
</head>

<body class="font-sans antialiased bg-slate-50 text-slate-900">

    <div class="min-h-screen flex">


        {{-- =====================================================
             SIDEBAR
        ====================================================== --}}
        <aside class="w-72 bg-white border-r border-slate-200 flex flex-col shrink-0">


            {{-- =================================================
                 BRANDING
            ================================================== --}}
            <div class="px-6 py-5 border-b border-slate-200">

                <div class="flex items-start gap-3">

                    <img
                        src="{{ asset('images/pswdo-logo.jpg') }}"
                        alt="PSWDO Logo"
                        class="w-14 h-14 object-contain shrink-0"
                    >

                    <div class="leading-tight">

                        <p class="text-[15px] font-bold text-red-700 uppercase">
                            Provincial Social
                        </p>

                        <p class="text-[15px] font-bold text-slate-900 uppercase">
                            Welfare and
                        </p>

                        <p class="text-[15px] font-bold text-slate-900 uppercase">
                            Development Office
                        </p>

                    </div>

                </div>


                {{-- System Name --}}
                <div class="mt-4">

                    <div class="h-px bg-red-700 mb-3"></div>

                    <p class="text-xs leading-5 text-slate-500">
                        Medical Assistance Case
                        Management System
                    </p>

                </div>

            </div>


            {{-- =================================================
                 NAVIGATION
            ================================================== --}}
            <nav class="flex-1 px-4 py-6">

                <p class="px-3 mb-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    Main Menu
                </p>


                {{-- Dashboard --}}
                <a
                    href="{{ route('personnel.dashboard') }}"
                    class="group flex items-center gap-3 px-3 py-2.5 mb-1 rounded-md text-sm transition
                    {{ request()->routeIs('personnel.dashboard')
                        ? 'bg-red-50 text-red-700 font-semibold border-l-2 border-red-700'
                        : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                >

                    <svg
                        class="w-5 h-5 shrink-0
                        {{ request()->routeIs('personnel.dashboard')
                            ? 'text-red-700'
                            : 'text-slate-400 group-hover:text-slate-600' }}"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M3 10.5 12 3l9 7.5M5.5 9.5V21h13V9.5M9.5 21v-6h5v6"
                        />
                    </svg>

                    <span>
                        Dashboard
                    </span>

                </a>


                {{-- Applications --}}
                <a
                    href="{{ route('personnel.applications.index') }}"
                    class="group flex items-center gap-3 px-3 py-2.5 mb-1 rounded-md text-sm transition
                    {{ request()->routeIs('personnel.applications.*')
                        ? 'bg-red-50 text-red-700 font-semibold border-l-2 border-red-700'
                        : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                >

                    <svg
                        class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-slate-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M7 3h8l4 4v14H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M15 3v5h5M9 12h6M9 16h6"
                        />
                    </svg>

                    <span>
                        Applications
                    </span>

                </a>


                {{-- Reports --}}
                <div
                    class="flex items-center gap-3 px-3 py-2.5 rounded-md text-sm text-slate-400"
                >

                    <svg
                        class="w-5 h-5 shrink-0"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M4 19V5M4 19h16"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M8 16v-4M12 16V8M16 16v-7"
                        />
                    </svg>

                    <span>
                        Reports
                    </span>

                </div>

            </nav>


            {{-- =================================================
                 USER SECTION
            ================================================== --}}
            <div class="border-t border-slate-200 p-4">

                <div class="flex items-center gap-3 px-2 py-2">

                    {{-- Initial --}}
                    <div
                        class="w-10 h-10 rounded-full bg-red-50 border border-red-100 flex items-center justify-center shrink-0"
                    >

                        <span class="text-sm font-semibold text-red-700">
                            {{ strtoupper(substr(Auth::guard('personnel')->user()->name, 0, 1)) }}
                        </span>

                    </div>


                    {{-- User Info --}}
                    <div class="min-w-0">

                        <p class="text-sm font-semibold text-slate-900 truncate">
                            {{ Auth::guard('personnel')->user()->name }}
                        </p>

                        <p class="text-xs text-slate-500">
                            PSWDO Personnel
                        </p>

                    </div>

                </div>



            </div>

        </aside>


        {{-- =====================================================
             MAIN CONTENT
        ====================================================== --}}
        <div class="flex-1 min-w-0">


            {{-- =================================================
                 TOP BAR
            ================================================== --}}
            <header class="h-20 bg-white border-b border-slate-200">

                <div class="h-full px-8 flex items-center justify-between">


                    {{-- System Title --}}
                    <div>

                        <h1 class="text-lg font-semibold text-slate-900">
                            Medical Assistance Case Management System
                        </h1>

                        <p class="text-sm text-slate-500">
                            Provincial Social Welfare and Development Office
                        </p>

                    </div>


                    {{-- Profile menu shared by personnel, supervisor, and System Admin --}}
                    <div class="relative" x-data="{ profileOpen: false }" @keydown.escape.window="profileOpen = false">
                        <button type="button" @click="profileOpen = !profileOpen" class="flex h-11 w-11 items-center justify-center rounded-full border border-red-100 bg-red-50 font-bold text-red-700" aria-label="Open profile menu" aria-haspopup="true" :aria-expanded="profileOpen.toString()">
                            {{ strtoupper(substr(Auth::guard('personnel')->user()->name, 0, 1)) }}
                        </button>
                        <div x-cloak x-show="profileOpen" @click.outside="profileOpen = false" x-transition class="absolute right-0 top-12 z-50 w-64 rounded-xl border border-slate-200 bg-white p-3 shadow-xl">
                            <p class="truncate text-sm font-bold text-slate-900">{{ Auth::guard('personnel')->user()->name }}</p>
                            <p class="mt-1 text-xs capitalize text-slate-500">{{ str_replace('_', ' ', Auth::guard('personnel')->user()->role) }} account · {{ Auth::guard('personnel')->user()->username ?? Auth::guard('personnel')->user()->email }}</p>
                            <a href="{{ route('password.change.edit', ['guard' => 'personnel']) }}" class="mt-3 block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Change Password</a>
                            <form method="POST" action="{{ route('personnel.logout') }}">@csrf<button class="block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-red-700 hover:bg-red-50">Log out</button></form>
                        </div>
                    </div>

                </div>

            </header>


            {{-- =================================================
                 PAGE CONTENT
            ================================================== --}}
            <main>

                {{ $slot }}

            </main>

        </div>

    </div>

</body>

</html>