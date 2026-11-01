<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Personnel | Medical Assistance System' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php($personnel = Auth::guard('personnel')->user())

<body class="bg-gray-100 text-gray-800 antialiased">

    <div class="min-h-screen">

        {{-- =========================================================
             TOP NAVIGATION
        ========================================================== --}}
        <header class="bg-white border-b border-gray-200 shadow-sm">

            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <div class="h-20 flex items-center justify-between">

                    {{-- Branding --}}
                    <a
                        href="{{ route('personnel.dashboard') }}"
                        class="flex items-center gap-4"
                    >

                        <img
                            src="{{ asset('images/pswdo-logo.jpg') }}"
                            alt="PSWDO Logo"
                            class="w-12 h-12 object-contain"
                        >

                        <div>
                            <div class="text-sm font-bold tracking-wide text-red-700">
                                PROVINCIAL SOCIAL WELFARE AND
                            </div>

                            <div class="text-lg font-bold text-gray-800 leading-tight">
                                DEVELOPMENT OFFICE
                            </div>

                            <div class="text-xs text-gray-500 mt-0.5">
                                Medical Assistance Case Management System
                            </div>
                        </div>

                    </a>


                    {{-- Personnel Account --}}
                    <div class="flex items-center gap-4">

                        <div class="hidden sm:block text-right">
                            <p class="text-sm font-semibold text-gray-800">
                                {{ $personnel?->name ?? 'Personnel' }}
                            </p>

                            <p class="text-xs text-gray-500">
                                {{ $personnel?->role === 'admin' ? 'System Administrator' : 'PSWDO Personnel' }}
                            </p>
                        </div>

                        <div
                            class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center"
                        >
                            <span class="text-sm font-bold text-red-700">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                        </div>

                    </div>

                </div>


                {{-- Navigation --}}
                <nav class="flex items-center gap-8 h-12">

                    <a
                        href="{{ route('personnel.dashboard') }}"
                        class="inline-flex items-center h-full border-b-2 border-red-600 px-1 text-sm font-semibold text-red-700"
                    >
                        Dashboard
                    </a>

                    <a
                        href="{{ route('personnel.applications.index') }}"
                        class="inline-flex items-center h-full border-b-2 border-transparent px-1 text-sm font-medium text-gray-600 hover:text-red-700 hover:border-red-300 transition"
                    >
                        Applications
                    </a>

                    <a
                        href="{{ route('personnel.workload') }}"
                        class="inline-flex items-center h-full border-b-2 border-transparent px-1 text-sm font-medium text-gray-600 hover:text-red-700 hover:border-red-300 transition"
                    >
                        Case Workload
                    </a>

                    @if($personnel?->role === 'admin')
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="inline-flex items-center h-full border-b-2 border-transparent px-1 text-sm font-medium text-gray-600 hover:text-red-700 hover:border-red-300 transition"
                        >
                            Admin
                        </a>
                    @endif

                    @if(in_array($personnel?->role, ['admin','supervisor'], true))
                        <a href="{{ route('personnel.reports') }}" class="inline-flex items-center h-full border-b-2 border-transparent px-1 text-sm font-medium text-gray-600 hover:text-red-700">Reports</a>
                    @endif
                    <a href="{{ route('password.change.edit') }}" class="inline-flex items-center h-full border-b-2 border-transparent px-1 text-sm font-medium text-gray-600 hover:text-red-700">Change Password</a>

                </nav>

            </div>

        </header>


        {{-- =========================================================
             PAGE CONTENT
        ========================================================== --}}
        <main>

            {{ $slot }}

        </main>

    </div>

</body>
</html>