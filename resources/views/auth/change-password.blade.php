<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Change Password - PSWDO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 px-4 py-10">
<div class="mx-auto max-w-lg rounded-2xl border bg-white p-8 shadow-sm">
    <div class="mb-6 text-center"><p class="text-xs font-bold uppercase tracking-widest text-red-800">PSWDO</p><h1 class="mt-2 text-2xl font-bold text-slate-900">Change Password</h1><p class="mt-2 text-sm text-slate-600">Use a password with at least 10 characters.</p></div>
    @if(session('warning'))<div class="mb-4 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">{{ session('warning') }}</div>@endif
    @if($errors->any())<div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('password.change.update') }}" class="space-y-4">@csrf<input type="hidden" name="guard" value="{{ $guard ?? 'personnel' }}">
        <div><label class="block text-sm font-semibold">Current / Temporary Password</label><input type="password" name="current_password" required autocomplete="current-password" class="mt-1 w-full rounded-lg border-slate-300"></div>
        <div><label class="block text-sm font-semibold">New Password</label><input type="password" name="password" required minlength="10" autocomplete="new-password" class="mt-1 w-full rounded-lg border-slate-300"></div>
        <div><label class="block text-sm font-semibold">Confirm New Password</label><input type="password" name="password_confirmation" required minlength="10" autocomplete="new-password" class="mt-1 w-full rounded-lg border-slate-300"></div>
        <button class="w-full rounded-lg bg-red-800 px-4 py-3 font-bold text-white">Save Password</button>
    </form>
</div>
</body>
</html>
