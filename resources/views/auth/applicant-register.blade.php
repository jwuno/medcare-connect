<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Applicant Account | Medical Assistance System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cover bg-center" style="background-image: linear-gradient(rgba(159,29,32,.88),rgba(159,29,32,.88)),url('{{ asset('images/rotonda.jpg') }}')">
<div class="min-h-screen flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-lg rounded-2xl bg-white p-8 shadow-2xl sm:p-10">
        <div class="text-center">
            <div class="mx-auto h-20 w-20 overflow-hidden rounded-2xl bg-white shadow">
                <img src="{{ asset('images/pswdo-logo.jpg') }}" class="h-full w-full object-contain" alt="PSWDO">
            </div>
            <p class="mt-5 text-xs font-bold uppercase tracking-[.2em] text-[#9f1d20]">Applicant Portal</p>
            <h1 class="mt-2 text-2xl font-bold text-[#182b49]">Create Applicant Account</h1>
            <p class="mt-2 text-sm text-gray-500">Create one account to submit and manage applications for yourself or another person.</p>
        </div>

        @if ($errors->any())
            <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-disc space-y-1 pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('applicant.register.store') }}" class="mt-8 space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700">Account Holder Name</label>
                <input name="name" value="{{ old('name') }}" required class="mt-2 w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-[#9f1d20] focus:ring-2 focus:ring-red-100" placeholder="Your full name">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700">Username</label>
                <input name="username" value="{{ old('username') }}" required class="mt-2 w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-[#9f1d20] focus:ring-2 focus:ring-red-100" placeholder="Choose a username">
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Password</label>
                    <input type="password" name="password" required class="mt-2 w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-[#9f1d20] focus:ring-2 focus:ring-red-100">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="mt-2 w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-[#9f1d20] focus:ring-2 focus:ring-red-100">
                </div>
            </div>
            <button class="w-full rounded-xl bg-[#9f1d20] px-5 py-3.5 font-bold text-white hover:bg-[#85181b]">CREATE ACCOUNT</button>
        </form>
        <p class="mt-6 text-center text-sm text-gray-500">Already have an account? <a href="{{ route('applicant.login') }}" class="font-bold text-[#9f1d20]">Sign in</a></p>
    </div>
</div>
</body>
</html>
