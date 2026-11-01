<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Application Submitted | PSWDO</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50">

    <div class="min-h-screen py-10 px-4">
        <div class="mx-auto max-w-3xl">

            {{-- Header --}}
            <div class="mb-8 text-center">
                <div class="mb-4 flex justify-center">
                    <img
                        src="{{ asset('images/pswdo-logo.jpg') }}"
                        alt="PSWDO Logo"
                        class="h-20 w-20 rounded-full object-cover"
                    >
                </div>

                <h1 class="text-2xl font-bold text-gray-900">
                    Application Submitted
                </h1>

                <p class="mt-2 text-sm text-gray-600">
                    Your medical assistance application has been successfully submitted.
                </p>
            </div>

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4">
                    <p class="text-sm font-medium text-green-800">
                        {{ session('success') }}
                    </p>
                </div>
            @endif

            {{-- Application Details --}}
            <div class="mb-6 overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">
                        Application Details
                    </h2>
                </div>

                <div class="grid gap-5 px-6 py-6 sm:grid-cols-2">

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Applicant Name
                        </p>

                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $clientName }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Reference Number
                        </p>

                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $referenceNumber }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Date Submitted
                        </p>

                        <p class="mt-1 text-sm text-gray-700">
                            {{ \Carbon\Carbon::parse($submittedAt)->format('F d, Y h:i A') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Application Status
                        </p>

                        <span class="mt-1 inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                            Submitted
                        </span>
                    </div>

                </div>
            </div>

            {{-- Applicant Account --}}
            <div class="mb-6 overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">

                <div class="border-b border-gray-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">
                        Your Applicant Account
                    </h2>

                    <p class="mt-1 text-sm text-gray-600">
                        Use these credentials to access your applicant portal.
                    </p>
                </div>

                <div class="space-y-5 px-6 py-6">

                    {{-- Username --}}
                    <div>
                        <label class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Username
                        </label>

                        <div class="mt-2 rounded-lg bg-gray-50 px-4 py-3 ring-1 ring-gray-200">
                            <p class="font-mono text-base font-semibold tracking-wide text-gray-900">
                                {{ $applicantUsername }}
                            </p>
                        </div>
                    </div>

                    {{-- Password --}}
                    <div>
                        <label class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Temporary Password
                        </label>

                        <div class="mt-2 rounded-lg bg-gray-50 px-4 py-3 ring-1 ring-gray-200">
                            <p class="font-mono text-base font-semibold tracking-wide text-gray-900">
                                {{ $temporaryPassword }}
                            </p>
                        </div>
                    </div>

                    {{-- Instruction --}}
                    <div class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3">
                        <p class="text-sm leading-6 text-blue-800">
                            <span class="font-semibold">
                                Please keep your account credentials safe.
                            </span>
                            You may change your password after logging in.
                        </p>
                    </div>

                </div>
            </div>

            {{-- Physical Documents Notice --}}
            <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-5">
                <h3 class="font-semibold text-amber-900">
                    Important: Original Documents
                </h3>

                <p class="mt-2 text-sm leading-6 text-amber-800">
                    Please bring your original required documents personally
                    to the Provincial Social Welfare and Development Office
                    (PSWDO) for verification.
                </p>

                <p class="mt-2 text-sm leading-6 text-amber-800">
                    Do not send original documents through the applicant portal.
                </p>
            </div>

            {{-- Login Button --}}
            <div class="text-center">
                <a
                    href="{{ route('applicant.login') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-red-700 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2"
                >
                    Go to Applicant Login
                </a>
            </div>

            {{-- Footer Reminder --}}
            <p class="mt-6 text-center text-xs leading-5 text-gray-500">
                Please save your username, temporary password, and reference number
                for future access to your application.
            </p>

        </div>
    </div>

</body>
</html>