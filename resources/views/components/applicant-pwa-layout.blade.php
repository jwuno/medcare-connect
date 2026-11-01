<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#9f1d20">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <title>{{ $title ?? 'MACMS Applicant Portal' }}</title>
    <style>[x-cloak]{display:none!important}</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <header class="sticky top-0 z-30 border-b border-red-900/20 bg-[#9f1d20] text-white shadow-sm">
        <div class="mx-auto flex min-h-16 max-w-3xl items-center justify-between px-4">
            <a href="{{ route('applicant.login') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 overflow-hidden rounded bg-white"><img src="{{ asset('images/pswdo-logo.jpg') }}" class="h-full w-full object-contain" alt="PSWDO"></span>
                <span><span class="block text-sm font-bold">PSWDO</span><span class="block text-xs text-red-100">Medical Assistance</span></span>
            </a>
            @auth('applicant')
                <div class="relative" x-data="{ profileOpen: false }" @keydown.escape.window="profileOpen = false">
                    <button type="button" @click="profileOpen = !profileOpen" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/50 bg-white/10 font-bold text-white" aria-label="Open profile menu" aria-haspopup="true" :aria-expanded="profileOpen.toString()">
                        {{ strtoupper(substr(auth('applicant')->user()->name, 0, 1)) }}
                    </button>
                    <div x-cloak x-show="profileOpen" @click.outside="profileOpen = false" x-transition class="absolute right-0 top-12 z-50 w-64 rounded-xl border border-slate-200 bg-white p-3 text-slate-800 shadow-xl">
                        <p class="truncate text-sm font-bold">{{ auth('applicant')->user()->name }}</p>
                        <p class="mt-1 text-xs text-slate-500">Applicant account · {{ auth('applicant')->user()->username }}</p>
                        <a href="{{ route('password.change.edit', ['guard' => 'applicant']) }}" class="mt-3 block rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100">Change Password</a>
                        <form method="POST" action="{{ route('applicant.logout') }}">@csrf<button class="block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-red-700 hover:bg-red-50">Log out</button></form>
                    </div>
                </div>
            @endauth
        </div>
    </header>

    <main class="mx-auto max-w-3xl px-4 py-6 pb-8">
        {{ $slot }}
    </main>



    <script>if ('serviceWorker' in navigator) { window.addEventListener('load', () => navigator.serviceWorker.register('{{ asset('service-worker.js') }}')); }</script>
</body>
</html>
