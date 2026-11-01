<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Personnel Login - MACMS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- =========================================================
             LEFT: GOVERNMENT BRANDING PANEL
             ========================================================= -->
        <section
            class="relative w-full lg:w-1/2 min-h-[420px] lg:min-h-screen
                   overflow-hidden bg-[#8f171b] text-white"
        >

            <!-- Subtle decorative curves -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div
                    class="absolute -left-32 -bottom-40
                           w-[650px] h-[650px]
                           rounded-full border border-white/10"
                ></div>

                <div
                    class="absolute -left-20 -bottom-28
                           w-[520px] h-[520px]
                           rounded-full border border-white/5"
                ></div>
            </div>

            <div
                class="relative z-10 flex min-h-full flex-col
                       justify-between px-8 py-10
                       sm:px-12 lg:px-16 xl:px-20"
            >

                <!-- Government Header -->
                <div>

                    <div class="flex items-center gap-5">

                        <!-- PSWDO Logo -->
                        <div
                            class="flex h-24 w-24 shrink-0 items-center
                                   justify-center rounded-lg bg-white p-2
                                   shadow-sm"
                        >
                            <img
                                src="{{ asset('images/pswdo-logo.jpg') }}"
                                alt="Provincial Social Welfare and Development Office"
                                class="max-h-full max-w-full object-contain"
                            >
                        </div>

                        <div class="h-16 w-px bg-white/40"></div>

                        <div>
                            <p
                                class="text-sm font-medium tracking-[0.25em]
                                       text-white/90"
                            >
                                PROVINCE OF ZAMBOANGA DEL SUR
                            </p>

                            <p
                                class="mt-2 text-sm font-semibold
                                       text-white"
                            >
                                Provincial Social Welfare and Development Office
                            </p>
                        </div>

                    </div>

                </div>


                <!-- Main Branding -->
                <div class="my-12 lg:my-0">

                    <h1
                        class="text-5xl font-extrabold tracking-[0.18em]
                               sm:text-6xl xl:text-7xl"
                    >
                        MACMS
                    </h1>

                    <div class="mt-6 max-w-xl">

                        <h2
                            class="text-2xl font-semibold leading-tight
                                   sm:text-3xl"
                        >
                            Medical Assistance
                            <br>
                            Case Management System
                        </h2>

                        <div class="mt-8 h-1 w-32 rounded-full bg-white"></div>

                    </div>

                </div>


                <!-- Footer / Description -->
                <div class="max-w-2xl">

                    <p
                        class="text-base font-semibold leading-7
                               text-white/95 sm:text-lg"
                    >
                        Empowering social welfare services through secure,
                        transparent, and efficient digital case management.
                    </p>

                    <p
                        class="mt-7 text-sm leading-6 text-white/80"
                    >
                        © {{ date('Y') }} Provincial Social Welfare
                        and Development Office
                        <br>
                        Province of Zamboanga del Sur
                    </p>

                </div>

            </div>

        </section>


        <!-- =========================================================
             RIGHT: LOGIN AREA
             ROTONDA.JPG IS THE BACKGROUND HERE
             ========================================================= -->
        <section
            class="relative flex min-h-screen w-full items-center
                   justify-center overflow-hidden px-6 py-12
                   lg:w-1/2 lg:px-10"
        >

            <!-- =====================================================
                 ROTONDA BACKGROUND
                 ===================================================== -->
            <div
                class="absolute inset-0 bg-cover bg-center bg-no-repeat"
                style="
                    background-image:
                        linear-gradient(
                            rgba(255, 255, 255, 0.78),
                            rgba(255, 255, 255, 0.78)
                        ),
                        url('{{ asset('images/rotonda.jpg') }}');
                "
            ></div>


            <!-- Soft overlay -->
            <div
                class="absolute inset-0 bg-white/20"
            ></div>


            <!-- =====================================================
                 LOGIN CARD
                 ===================================================== -->
            <div
                class="relative z-10 w-full max-w-xl"
            >

                <div
                    class="rounded-3xl bg-white/95 px-7 py-9
                           shadow-2xl ring-1 ring-black/5
                           backdrop-blur-sm
                           sm:px-10 sm:py-11"
                >

                    <!-- PSWDO Logo -->
                    <div class="flex justify-center">

                        <div
                            class="flex h-28 w-28 items-center
                                   justify-center"
                        >
                            <img
                                src="{{ asset('images/pswdo-logo.jpg') }}"
                                alt="PSWDO Logo"
                                class="max-h-full max-w-full object-contain"
                            >
                        </div>

                    </div>


                    <!-- Login Heading -->
                    <div class="mt-4 text-center">

                        <h2
                            class="text-3xl font-bold text-[#102a43]"
                        >
                            Personnel Login
                        </h2>

                        <p
                            class="mt-2 text-base text-gray-500"
                        >
                            Sign in using your personnel account.
                        </p>

                    </div>


                    <!-- Login Form -->
                    <form
                        method="POST"
                        action="{{ route('personnel.login.store') }}"
                        class="mt-10"
                    >

                        @csrf


                        <!-- Username -->
                        <div>

                            <label
                                for="username"
                                class="block text-sm font-semibold
                                       text-gray-800"
                            >
                                Employee Username
                            </label>

                            <input
                                id="username"
                                type="text"
                                name="username"
                                value="{{ old('username') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="Enter your employee username"
                                class="mt-2 block w-full rounded-xl
                                       border border-gray-300
                                       bg-white px-5 py-4
                                       text-gray-900
                                       placeholder-gray-400
                                       shadow-sm
                                       outline-none
                                       transition
                                       focus:border-[#c51f24]
                                       focus:ring-2
                                       focus:ring-[#c51f24]/20"
                            >

                            @error('username')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        <!-- Password -->
                        <div class="mt-6">

                            <label
                                for="password"
                                class="block text-sm font-semibold
                                       text-gray-800"
                            >
                                Password
                            </label>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                class="mt-2 block w-full rounded-xl
                                       border border-gray-300
                                       bg-white px-5 py-4
                                       text-gray-900
                                       placeholder-gray-400
                                       shadow-sm
                                       outline-none
                                       transition
                                       focus:border-[#c51f24]
                                       focus:ring-2
                                       focus:ring-[#c51f24]/20"
                            >

                            @error('password')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        <!-- Remember / Forgot -->
                        <div
                            class="mt-6 flex flex-col gap-4
                                   sm:flex-row sm:items-center
                                   sm:justify-between"
                        >

                            <label
                                for="remember"
                                class="inline-flex items-center
                                       cursor-pointer"
                            >

                                <input
                                    id="remember"
                                    type="checkbox"
                                    name="remember"
                                    class="h-4 w-4 rounded
                                           border-gray-300
                                           text-[#c51f24]
                                           focus:ring-[#c51f24]"
                                >

                                <span
                                    class="ml-2 text-sm text-gray-600"
                                >
                                    Keep me signed in
                                </span>

                            </label>




                        </div>

                        <p class="mt-4 text-xs leading-5 text-gray-500">
                            Forgot your password? Contact the System Administrator to reset your account. You will be required to set a new password after an authorized reset.
                        </p>

                        <!-- Sign In -->
                        <button
                            type="submit"
                            class="mt-8 w-full rounded-xl
                                   bg-[#c51f24] px-5 py-4
                                   text-base font-bold
                                   uppercase tracking-wide
                                   text-white
                                   shadow-sm
                                   transition
                                   hover:bg-[#a9181d]
                                   focus:outline-none
                                   focus:ring-2
                                   focus:ring-[#c51f24]
                                   focus:ring-offset-2"
                        >
                            Sign In
                        </button>

                    </form>

                </div>

            </div>

        </section>

    </div>

</body>
</html>