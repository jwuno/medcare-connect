<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Applicant Access | Medical Assistance System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>


<body
    class="min-h-screen bg-cover bg-center bg-fixed"
    style="background-image: linear-gradient(rgba(159, 29, 32, 0.82), rgba(159, 29, 32, 0.82)), url('{{ asset('images/rotonda.jpg') }}');"
>


    <div class="min-h-screen flex flex-col items-center px-4 py-8">


        <!-- =========================================================
             BRANDING
        ========================================================== -->

        <div class="mb-8 text-center text-white">

            <div
                class="mx-auto mb-5 flex h-24 w-24 items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg"
            >

                <img
                    src="{{ asset('images/pswdo-logo.jpg') }}"
                    alt="PSWDO Logo"
                    class="h-full w-full object-contain"
                >

            </div>


            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-red-100">
                Province of Zamboanga del Sur
            </p>


            <h1 class="mt-3 text-3xl font-bold leading-tight sm:text-4xl">
                Medical Assistance
                <br>
                Case Management System
            </h1>

        </div>



        <!-- =========================================================
             ACCESS CARD
        ========================================================== -->

        <div class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl">


            <!-- =====================================================
                 ERROR / SUCCESS / DUPLICATE MESSAGE
            ====================================================== -->

            @if (session('error'))

                <div class="mx-8 mt-8 rounded-xl border border-red-200 bg-red-50 p-4 sm:mx-10">

                    <p class="font-semibold text-red-800">
                        {{ session('error') }}
                    </p>

                </div>

            @endif


            @if (session('success'))

                <div class="mx-8 mt-8 rounded-xl border border-green-200 bg-green-50 p-4 sm:mx-10">

                    <p class="font-semibold text-green-800">
                        {{ session('success') }}
                    </p>

                </div>

            @endif


            @if (session('duplicate_reference'))

                <div class="mx-8 mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 sm:mx-10">

                    <p class="font-semibold text-amber-800">
                        Existing Application Found
                    </p>


                    <p class="mt-1 text-sm leading-6 text-amber-700">
                        An application using the information you provided
                        is already being processed. Please do not submit
                        another application.
                    </p>


                    <div class="mt-3 space-y-1 text-sm text-gray-700">

                        <p>

                            <span class="font-semibold">
                                Reference Number:
                            </span>

                            {{ session('duplicate_reference') }}

                        </p>


                        <p>

                            <span class="font-semibold">
                                Status:
                            </span>

                            {{ session('duplicate_status') }}

                        </p>

                    </div>


                    <p class="mt-3 text-sm leading-6 text-amber-700">
                        If this is your application, sign in using your
                        existing applicant account to view its status.
                    </p>

                </div>

            @endif



            <!-- =====================================================
                 EXISTING APPLICANT
            ====================================================== -->

            <div class="px-8 py-8 sm:px-10">

                <div class="text-center">

                    <h2 class="text-2xl font-bold text-[#182b49]">
                        Welcome
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Sign in to access and monitor your medical assistance case.
                    </p>

                </div>


                <!-- Login Form -->

                <form
                    method="POST"
                    action="{{ route('applicant.login.store') }}"
                    class="mt-8"
                >

                    @csrf


                    <!-- Username -->

                    <div>

                        <label
                            for="username"
                            class="block text-sm font-semibold text-[#182b49]"
                        >
                            Applicant Username
                        </label>


                        <input
                            id="username"
                            name="username"
                            type="text"
                            value="{{ old('username') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Enter your username"
                            class="mt-2 block w-full rounded-xl border border-gray-300 px-4 py-4 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-[#9f1d20] focus:ring-2 focus:ring-[#9f1d20]/20"
                        >


                        @error('username')

                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>



                    <!-- Password -->

                    <div class="mt-5">

                        <label
                            for="password"
                            class="block text-sm font-semibold text-[#182b49]"
                        >
                            Password
                        </label>


                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="mt-2 block w-full rounded-xl border border-gray-300 px-4 py-4 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-[#9f1d20] focus:ring-2 focus:ring-[#9f1d20]/20"
                        >


                        @error('password')

                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>



                    <!-- Remember / Forgot -->

                    <div class="mt-5 flex items-center justify-between">

                        <label class="flex items-center gap-2 text-sm text-gray-600">

                            <input
                                type="checkbox"
                                name="remember"
                                class="h-4 w-4 rounded border-gray-300 text-[#9f1d20] focus:ring-[#9f1d20]"
                            >

                            <span>
                                Remember me
                            </span>

                        </label>

                    </div>

                    <p class="mt-4 text-xs leading-5 text-gray-500">
                        Forgot your password? Contact PSWDO and request a password reset. For your protection, password resets are handled by authorized personnel; no email-based reset is available.
                    </p>

                    <!-- Sign In -->

                    <button
                        type="submit"
                        class="mt-7 w-full rounded-xl bg-[#cf1d25] px-5 py-4 text-sm font-bold uppercase tracking-wide text-white shadow-sm transition hover:bg-[#b71920] focus:outline-none focus:ring-2 focus:ring-[#cf1d25]/40"
                    >
                        Sign In
                    </button>

                </form>

            </div>



            <!-- =====================================================
                 DIVIDER
            ====================================================== -->

            <div class="px-8 sm:px-10">

                <div class="relative">

                    <div class="absolute inset-0 flex items-center">

                        <div class="w-full border-t border-gray-200"></div>

                    </div>


                    <div class="relative flex justify-center">

                        <span
                            class="bg-white px-4 text-xs font-semibold uppercase tracking-wider text-gray-400"
                        >
                            New Applicant
                        </span>

                    </div>

                </div>

            </div>



            <!-- =====================================================
                 FIRST-TIME APPLICANT
            ====================================================== -->

            <div class="px-8 pb-8 pt-7 sm:px-10 sm:pb-10">

                <div class="rounded-xl border border-red-100 bg-red-50/60 p-5">


                    <div class="flex items-start gap-4">


                        <!-- Icon -->

                        <div
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-red-100 text-[#9f1d20]"
                        >

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="h-6 w-6"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 4.5v15m7.5-7.5h-15"
                                />

                            </svg>

                        </div>



                        <!-- Text -->

                        <div>

                            <h3 class="text-base font-bold text-[#182b49]">
                                New to the Applicant Portal?
                            </h3>


                            <p class="mt-1 text-sm leading-6 text-gray-600">
                                If you do not have an existing applicant account
                                or medical assistance case, you can start a new application.
                            </p>

                        </div>

                    </div>



                    <!-- Apply Button -->

                    <a
                        href="{{ route('applicant.register') }}"
                        class="mt-5 flex w-full items-center justify-center rounded-xl bg-[#9f1d20] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#85181b] focus:outline-none focus:ring-2 focus:ring-[#9f1d20]/30"
                    >
                        Create Applicant Account
                    </a>

                </div>

            </div>

        </div>



        <!-- =========================================================
             FOOTER
        ========================================================== -->

        <p class="mt-6 text-center text-xs text-white/80">
            Provincial Social Welfare & Development Office
        </p>

    </div>

</body>

</html>