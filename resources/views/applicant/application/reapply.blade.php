<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Submit Application | Medical Assistance System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 text-gray-900">

    <!-- =========================================================
         HEADER
    ========================================================== -->
    <header class="border-b border-red-900/20 bg-[#9f1d20] text-white shadow-sm">

        <div class="mx-auto flex min-h-[76px] max-w-7xl items-center justify-between px-6 lg:px-8">

            <!-- Branding -->
            <div class="flex items-center gap-4">

                <div class="flex h-12 w-12 items-center justify-center overflow-hidden rounded bg-white">

                    <img
                        src="{{ asset('images/pswdo-logo.jpg') }}"
                        alt="PSWDO Logo"
                        class="h-full w-full object-contain"
                    >

                </div>

                <div>

                    <h1 class="text-lg font-bold tracking-tight">
                        Medical Assistance System
                    </h1>

                    <p class="text-sm text-red-100">
                        Applicant Portal
                    </p>

                </div>

            </div>


            <!-- Back to Portal -->
            <a
                href="{{ route('applicant.portal') }}"
                class="rounded-md border border-white/40 px-5 py-2 text-sm font-semibold text-white transition hover:bg-white hover:text-[#9f1d20]"
            >
                Back to Dashboard
            </a>

        </div>

    </header>


    <!-- =========================================================
         MAIN
    ========================================================== -->
    <main class="mx-auto max-w-6xl px-6 py-10 lg:px-8">

        <!-- Page Heading -->
        <div class="mb-8">

            <p class="text-sm font-semibold uppercase tracking-wider text-[#9f1d20]">
                Medical Assistance Application
            </p>

            <h2 class="mt-2 text-3xl font-bold tracking-tight text-[#182b49]">
                General Intake Information
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-6 text-gray-600">
                Please provide the required information accurately. The information you submit
                will be reviewed and verified by authorized PSWDO personnel.
            </p>

        </div>


        <!-- =====================================================
             FORM
        ====================================================== -->
        <form
            method="POST"
            action="{{ route('applicant.application.store') }}"
            class="space-y-8"
        >

            @csrf


            <!-- =================================================
                 VALIDATION ERRORS
            ================================================== -->
            @if ($errors->any())

                <div class="rounded-lg border border-red-200 bg-red-50 p-5">

                    <div class="flex gap-3">

                        <div class="mt-0.5 text-red-700">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="h-5 w-5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 9v3.75m0 3.75h.008v.008H12v-.008ZM10.343 3.94 2.85 17.25A1.75 1.75 0 0 0 4.38 19.875h15.24a1.75 1.75 0 0 0 1.53-2.625L13.657 3.94a1.75 1.75 0 0 0-3.314 0Z"
                                />
                            </svg>

                        </div>

                        <div>

                            <h3 class="font-semibold text-red-800">
                                Please check the following:
                            </h3>

                            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">

                                @foreach ($errors->all() as $error)

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    </div>

                </div>

            @endif



            <!-- =================================================
                 SECTION 1 — IDENTIFYING INFORMATION
            ================================================== -->
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 bg-gray-50 px-6 py-5">

                    <p class="text-xs font-semibold uppercase tracking-wider text-[#9f1d20]">
                        Section 1
                    </p>

                    <h3 class="mt-1 text-xl font-bold text-[#182b49]">
                        Identifying Information
                    </h3>

                    <p class="mt-1 text-sm text-gray-600">
                        Please provide your personal and contact information.
                    </p>

                </div>


                <div class="space-y-6 p-6">

                    <!-- Beneficiary Name -->
                    <div>

                        <label
                            for="client_name"
                            class="block text-sm font-semibold text-gray-800"
                        >
                            Beneficiary's Name
                            <span class="text-red-700">*</span>
                        </label>

                        <input
                            id="client_name"
                            name="client_name"
                            type="text"
                            value="{{ old('client_name', auth()->user()->name ?? '') }}"
                            required
                            class="mt-2 block w-full rounded-md border-gray-300 px-4 py-3 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            placeholder="Enter your complete name"
                        >

                    </div>


                    <!-- Contact Number -->
                    <div>

                        <label
                            for="contact_number"
                            class="block text-sm font-semibold text-gray-800"
                        >
                            Contact Number
                            <span class="text-red-700">*</span>
                        </label>

                        <input
                            id="contact_number"
                            name="contact_number"
                            type="text"
                            value="{{ old('contact_number') }}"
                            required
                            class="mt-2 block w-full rounded-md border-gray-300 px-4 py-3 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            placeholder="Enter your contact number"
                        >

                    </div>


                    <!-- Address -->
                    <div>

                        <label
                            for="address"
                            class="block text-sm font-semibold text-gray-800"
                        >
                            Address
                            <span class="text-red-700">*</span>
                        </label>

                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            required
                            class="mt-2 block w-full rounded-md border-gray-300 px-4 py-3 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            placeholder="Enter your complete address"
                        >{{ old('address') }}</textarea>

                    </div>


                    <!-- Birthdate / Age / Sex -->
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

                        <!-- Birthdate -->
                        <div>

                            <label
                                for="birthdate"
                                class="block text-sm font-semibold text-gray-800"
                            >
                                Birthdate
                                <span class="text-red-700">*</span>
                            </label>

                            <input
                                id="birthdate"
                                name="birthdate"
                                type="date"
                                value="{{ old('birthdate') }}"
                                required
                                class="mt-2 block w-full rounded-md border-gray-300 px-4 py-3 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            >

                        </div>


                        <!-- Age -->
                        <div>

                            <label
                                for="age"
                                class="block text-sm font-semibold text-gray-800"
                            >
                                Age
                                <span class="text-red-700">*</span>
                            </label>

                            <input
                                id="age"
                                name="age"
                                type="number"
                                min="0"
                                max="150"
                                value="{{ old('age') }}"
                                required
                                class="mt-2 block w-full rounded-md border-gray-300 px-4 py-3 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                placeholder="Age"
                            >

                        </div>


                        <!-- Sex -->
                        <div>

                            <label
                                for="sex"
                                class="block text-sm font-semibold text-gray-800"
                            >
                                Sex
                                <span class="text-red-700">*</span>
                            </label>

                            <select
                                id="sex"
                                name="sex"
                                required
                                class="mt-2 block w-full rounded-md border-gray-300 px-4 py-3 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            >

                                <option value="">
                                    Select sex
                                </option>

                                <option
                                    value="Male"
                                    @selected(old('sex') === 'Male')
                                >
                                    Male
                                </option>

                                <option
                                    value="Female"
                                    @selected(old('sex') === 'Female')
                                >
                                    Female
                                </option>

                            </select>

                        </div>

                    </div>


                    <!-- Civil Status / Religion -->
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                        <!-- Civil Status -->
                        <div>

                            <label
                                for="civil_status"
                                class="block text-sm font-semibold text-gray-800"
                            >
                                Civil Status
                                <span class="text-red-700">*</span>
                            </label>

                            <select
                                id="civil_status"
                                name="civil_status"
                                required
                                class="mt-2 block w-full rounded-md border-gray-300 px-4 py-3 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            >

                                <option value="">
                                    Select civil status
                                </option>

                                @foreach ([
                                    'Single',
                                    'Married',
                                    'Widowed',
                                    'Separated',
                                    'Divorced'
                                ] as $status)

                                    <option
                                        value="{{ $status }}"
                                        @selected(old('civil_status') === $status)
                                    >
                                        {{ $status }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <!-- Religion -->
                        <div>

                            <label
                                for="religion"
                                class="block text-sm font-semibold text-gray-800"
                            >
                                Religion
                            </label>

                            <input
                                id="religion"
                                name="religion"
                                type="text"
                                value="{{ old('religion') }}"
                                class="mt-2 block w-full rounded-md border-gray-300 px-4 py-3 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                placeholder="Enter religion"
                            >

                        </div>

                    </div>


                    <!-- Birthplace -->
                    <div>

                        <label
                            for="birthplace"
                            class="block text-sm font-semibold text-gray-800"
                        >
                            Birthplace
                            <span class="text-red-700">*</span>
                        </label>

                        <input
                            id="birthplace"
                            name="birthplace"
                            type="text"
                            value="{{ old('birthplace') }}"
                            required
                            class="mt-2 block w-full rounded-md border-gray-300 px-4 py-3 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            placeholder="Enter birthplace"
                        >

                    </div>


                    <!-- Educational Attainment / Occupation -->
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                        <!-- Educational Attainment -->
                        <div>

                            <label
                                for="educational_attainment"
                                class="block text-sm font-semibold text-gray-800"
                            >
                                Educational Attainment
                                <span class="text-red-700">*</span>
                            </label>

                            <input
                                id="educational_attainment"
                                name="educational_attainment"
                                type="text"
                                value="{{ old('educational_attainment') }}"
                                required
                                class="mt-2 block w-full rounded-md border-gray-300 px-4 py-3 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                placeholder="Example: High School Graduate"
                            >

                        </div>


                        <!-- Occupation -->
                        <div>

                            <label
                                for="occupation"
                                class="block text-sm font-semibold text-gray-800"
                            >
                                Occupation
                            </label>

                            <input
                                id="occupation"
                                name="occupation"
                                type="text"
                                value="{{ old('occupation') }}"
                                class="mt-2 block w-full rounded-md border-gray-300 px-4 py-3 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                placeholder="Enter occupation"
                            >

                        </div>

                    </div>


                    <!-- Income -->
                    <div class="md:w-1/2">

                        <label
                            for="income"
                            class="block text-sm font-semibold text-gray-800"
                        >
                            Monthly Income
                        </label>

                        <div class="relative mt-2">

                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500">
                                ₱
                            </span>

                            <input
                                id="income"
                                name="income"
                                type="number"
                                min="0"
                                step="0.01"
                                value="{{ old('income') }}"
                                class="block w-full rounded-md border-gray-300 py-3 pl-9 pr-4 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                placeholder="0.00"
                            >

                        </div>

                    </div>

                </div>

            </section>



            <!-- =================================================
                 SECTION 2 — NEEDS / CONCERNS
            ================================================== -->
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 bg-gray-50 px-6 py-5">

                    <p class="text-xs font-semibold uppercase tracking-wider text-[#9f1d20]">
                        Section 2
                    </p>

                    <h3 class="mt-1 text-xl font-bold text-[#182b49]">
                        Needs / Concerns
                    </h3>

                    <p class="mt-1 text-sm text-gray-600">
                        Select the service or assistance that applies to your request.
                    </p>

                </div>


                <div class="space-y-6 p-6">

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                        <!-- Medical Assistance -->
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-4 transition hover:border-red-200 hover:bg-red-50/40">

                            <input
                                type="checkbox"
                                name="needs_concerns[]"
                                value="Medical Assistance"
                                class="mt-1 rounded border-gray-300 text-[#9f1d20] focus:ring-[#9f1d20]"
                                @checked(in_array('Medical Assistance', old('needs_concerns', [])))
                            >

                            <span>

                                <span class="block font-semibold text-gray-800">
                                    Medical Assistance
                                </span>

                                <span class="mt-1 block text-sm text-gray-500">
                                    Request for medical-related assistance.
                                </span>

                            </span>

                        </label>


                        <!-- Social Case Study Report -->
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-4 transition hover:border-red-200 hover:bg-red-50/40">

                            <input
                                type="checkbox"
                                name="needs_concerns[]"
                                value="Social Case Study Report"
                                class="mt-1 rounded border-gray-300 text-[#9f1d20] focus:ring-[#9f1d20]"
                                @checked(in_array('Social Case Study Report', old('needs_concerns', [])))
                            >

                            <span>

                                <span class="block font-semibold text-gray-800">
                                    Social Case Study Report
                                </span>

                                <span class="mt-1 block text-sm text-gray-500">
                                    Request for a social case study report.
                                </span>

                            </span>

                        </label>


                        <!-- Certificate of Indigency -->
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-4 transition hover:border-red-200 hover:bg-red-50/40">

                            <input
                                type="checkbox"
                                name="needs_concerns[]"
                                value="Certificate of Indigency"
                                class="mt-1 rounded border-gray-300 text-[#9f1d20] focus:ring-[#9f1d20]"
                                @checked(in_array('Certificate of Indigency', old('needs_concerns', [])))
                            >

                            <span>

                                <span class="block font-semibold text-gray-800">
                                    Certificate of Indigency
                                </span>

                                <span class="mt-1 block text-sm text-gray-500">
                                    Request for a certificate of indigency.
                                </span>

                            </span>

                        </label>


                        <!-- Special Case -->
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-4 transition hover:border-red-200 hover:bg-red-50/40">

                            <input
                                type="checkbox"
                                name="needs_concerns[]"
                                value="Special Case"
                                class="mt-1 rounded border-gray-300 text-[#9f1d20] focus:ring-[#9f1d20]"
                                @checked(in_array('Special Case', old('needs_concerns', [])))
                            >

                            <span>

                                <span class="block font-semibold text-gray-800">
                                    Special Case
                                </span>

                                <span class="mt-1 block text-sm text-gray-500">
                                    Specify the nature of the special case below.
                                </span>

                            </span>

                        </label>

                    </div>


                    <!-- Other Need -->
                    <div>

                        <label
                            for="needs_other"
                            class="block text-sm font-semibold text-gray-800"
                        >
                            Others — Specify
                        </label>

                        <input
                            id="needs_other"
                            name="needs_other"
                            type="text"
                            value="{{ old('needs_other') }}"
                            class="mt-2 block w-full rounded-md border-gray-300 px-4 py-3 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            placeholder="Specify other need or concern"
                        >

                    </div>


                    <!-- Medical Assistance Purpose -->
                    <div>

                        <label
                            for="medical_assistance_purpose"
                            class="block text-sm font-semibold text-gray-800"
                        >
                            Purpose / Details of Request
                        </label>

                        <textarea
                            id="medical_assistance_purpose"
                            name="medical_assistance_purpose"
                            rows="4"
                            class="mt-2 block w-full rounded-md border-gray-300 px-4 py-3 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            placeholder="Briefly explain the purpose of your request."
                        >{{ old('medical_assistance_purpose') }}</textarea>

                    </div>

                </div>

            </section>



            <!-- =================================================
                 SECTION 3 — HOUSING AND OTHER CONDITIONS
            ================================================== -->
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 bg-gray-50 px-6 py-5">

                    <p class="text-xs font-semibold uppercase tracking-wider text-[#9f1d20]">
                        Section 3
                    </p>

                    <h3 class="mt-1 text-xl font-bold text-[#182b49]">
                        Housing and Other Conditions
                    </h3>

                    <p class="mt-1 text-sm text-gray-600">
                        Select the conditions that best describe your household.
                    </p>

                </div>


                <div class="space-y-8 p-6">

                    <!-- House Type -->
                    <div>

                        <h4 class="text-sm font-bold text-gray-800">
                            House Type
                        </h4>

                        <div class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-4">

                            @foreach ([
                                'Concrete',
                                'Semi-concrete',
                                'Wood',
                                'Light Materials'
                            ] as $houseType)

                                <label class="flex cursor-pointer items-center gap-2 rounded-md border border-gray-200 px-3 py-3 hover:bg-gray-50">

                                    <input
                                        type="radio"
                                        name="house_type"
                                        value="{{ $houseType }}"
                                        class="border-gray-300 text-[#9f1d20] focus:ring-[#9f1d20]"
                                        @checked(old('house_type') === $houseType)
                                    >

                                    <span class="text-sm text-gray-700">
                                        {{ $houseType }}
                                    </span>

                                </label>

                            @endforeach

                        </div>

                    </div>


                    <!-- House Ownership -->
                    <div>

                        <h4 class="text-sm font-bold text-gray-800">
                            House Ownership
                        </h4>

                        <div class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-4">

                            @foreach ([
                                'Owned',
                                'Rental',
                                'Sharer',
                                'Informal Settler'
                            ] as $ownership)

                                <label class="flex cursor-pointer items-center gap-2 rounded-md border border-gray-200 px-3 py-3 hover:bg-gray-50">

                                    <input
                                        type="radio"
                                        name="house_ownership"
                                        value="{{ $ownership }}"
                                        class="border-gray-300 text-[#9f1d20] focus:ring-[#9f1d20]"
                                        @checked(old('house_ownership') === $ownership)
                                    >

                                    <span class="text-sm text-gray-700">
                                        {{ $ownership }}
                                    </span>

                                </label>

                            @endforeach

                        </div>

                    </div>


                    <!-- Cooking Method -->
                    <div>

                        <h4 class="text-sm font-bold text-gray-800">
                            Cooking Method
                        </h4>

                        <div class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-4">

                            @foreach ([
                                'LPG',
                                'Wood',
                                'Electric',
                                'Coal'
                            ] as $cooking)

                                <label class="flex cursor-pointer items-center gap-2 rounded-md border border-gray-200 px-3 py-3 hover:bg-gray-50">

                                    <input
                                        type="radio"
                                        name="cooking_method"
                                        value="{{ $cooking }}"
                                        class="border-gray-300 text-[#9f1d20] focus:ring-[#9f1d20]"
                                        @checked(old('cooking_method') === $cooking)
                                    >

                                    <span class="text-sm text-gray-700">
                                        {{ $cooking }}
                                    </span>

                                </label>

                            @endforeach

                        </div>

                    </div>


                    <!-- Comfort Room -->
                    <div>

                        <h4 class="text-sm font-bold text-gray-800">
                            Comfort Room
                        </h4>

                        <div class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-4">

                            @foreach ([
                                'Owned',
                                'Shared',
                                'None'
                            ] as $comfortRoom)

                                <label class="flex cursor-pointer items-center gap-2 rounded-md border border-gray-200 px-3 py-3 hover:bg-gray-50">

                                    <input
                                        type="radio"
                                        name="comfort_room"
                                        value="{{ $comfortRoom }}"
                                        class="border-gray-300 text-[#9f1d20] focus:ring-[#9f1d20]"
                                        @checked(old('comfort_room') === $comfortRoom)
                                    >

                                    <span class="text-sm text-gray-700">
                                        {{ $comfortRoom }}
                                    </span>

                                </label>

                            @endforeach

                        </div>

                    </div>


                    <!-- Monthly Expenses -->
                    <div>

                        <div class="mb-4">

                            <h4 class="text-sm font-bold text-gray-800">
                                Monthly Household Expenses
                            </h4>

                            <p class="mt-1 text-xs text-gray-500">
                                Enter an estimated monthly amount. Leave blank if not applicable.
                            </p>

                        </div>


                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <!-- Electricity -->
                            <div>

                                <label
                                    for="electricity_expense"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Electricity
                                </label>

                                <div class="relative mt-2">

                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                        ₱
                                    </span>

                                    <input
                                        id="electricity_expense"
                                        name="electricity_expense"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        value="{{ old('electricity_expense') }}"
                                        class="block w-full rounded-md border-gray-300 py-3 pl-8 pr-4 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                    >

                                </div>

                            </div>


                            <!-- Water -->
                            <div>

                                <label
                                    for="water_expense"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Water
                                </label>

                                <div class="relative mt-2">

                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                        ₱
                                    </span>

                                    <input
                                        id="water_expense"
                                        name="water_expense"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        value="{{ old('water_expense') }}"
                                        class="block w-full rounded-md border-gray-300 py-3 pl-8 pr-4 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                    >

                                </div>

                            </div>


                            <!-- House Rental -->
                            <div>

                                <label
                                    for="house_rental_expense"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    House Rental
                                </label>

                                <div class="relative mt-2">

                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                        ₱
                                    </span>

                                    <input
                                        id="house_rental_expense"
                                        name="house_rental_expense"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        value="{{ old('house_rental_expense') }}"
                                        class="block w-full rounded-md border-gray-300 py-3 pl-8 pr-4 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                    >

                                </div>

                            </div>


                            <!-- Education -->
                            <div>

                                <label
                                    for="education_expense"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Education
                                </label>

                                <div class="relative mt-2">

                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                        ₱
                                    </span>

                                    <input
                                        id="education_expense"
                                        name="education_expense"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        value="{{ old('education_expense') }}"
                                        class="block w-full rounded-md border-gray-300 py-3 pl-8 pr-4 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                    >

                                </div>

                            </div>


                            <!-- Internet -->
                            <div>

                                <label
                                    for="internet_expense"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Internet
                                </label>

                                <div class="relative mt-2">

                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                        ₱
                                    </span>

                                    <input
                                        id="internet_expense"
                                        name="internet_expense"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        value="{{ old('internet_expense') }}"
                                        class="block w-full rounded-md border-gray-300 py-3 pl-8 pr-4 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                    >

                                </div>

                            </div>


                            <!-- Food -->
                            <div>

                                <label
                                    for="food_expense"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Food
                                </label>

                                <div class="relative mt-2">

                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                        ₱
                                    </span>

                                    <input
                                        id="food_expense"
                                        name="food_expense"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        value="{{ old('food_expense') }}"
                                        class="block w-full rounded-md border-gray-300 py-3 pl-8 pr-4 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                    >

                                </div>

                            </div>


                            <!-- Clothing -->
                            <div>

                                <label
                                    for="clothing_expense"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Clothing
                                </label>

                                <div class="relative mt-2">

                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                        ₱
                                    </span>

                                    <input
                                        id="clothing_expense"
                                        name="clothing_expense"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        value="{{ old('clothing_expense') }}"
                                        class="block w-full rounded-md border-gray-300 py-3 pl-8 pr-4 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                    >

                                </div>

                            </div>


                            <!-- Other Expense -->
                            <div>

                                <label
                                    for="other_expense"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Other Expenses
                                </label>

                                <div class="relative mt-2">

                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                        ₱
                                    </span>

                                    <input
                                        id="other_expense"
                                        name="other_expense"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        value="{{ old('other_expense') }}"
                                        class="block w-full rounded-md border-gray-300 py-3 pl-8 pr-4 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                    >

                                </div>

                            </div>

                        </div>


                        <!-- Other Expense Specify -->
                        <div class="mt-5">

                            <label
                                for="other_expense_specify"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Other Expenses — Specify
                            </label>

                            <input
                                id="other_expense_specify"
                                name="other_expense_specify"
                                type="text"
                                value="{{ old('other_expense_specify') }}"
                                class="mt-2 block w-full rounded-md border-gray-300 px-4 py-3 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                placeholder="Specify other household expense"
                            >

                        </div>

                    </div>

                </div>

            </section>



            <!-- =================================================
                 SECTION 4 — CLIENT CONDITIONS
            ================================================== -->
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 bg-gray-50 px-6 py-5">

                    <p class="text-xs font-semibold uppercase tracking-wider text-[#9f1d20]">
                        Section 4
                    </p>

                    <h3 class="mt-1 text-xl font-bold text-[#182b49]">
                        Beneficiary Conditions
                    </h3>

                    <p class="mt-1 text-sm text-gray-600">
                        Check all conditions that apply to you.
                    </p>

                </div>


                <div class="p-6">

                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">

                        @foreach ([
                            'Senior Citizen',
                            'Person with Disability',
                            'Solo Parent',
                            "4P's Member",
                            'PhilHealth Member',
                            'VC Cards Holder',
                            'SC Gamot Handog Holder',
                            'GSIS/SSS Active Member',
                            'Indigenous People'
                        ] as $condition)

                            <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200 px-4 py-3 transition hover:border-red-200 hover:bg-red-50/40">

                                <input
                                    type="checkbox"
                                    name="client_conditions[]"
                                    value="{{ $condition }}"
                                    class="rounded border-gray-300 text-[#9f1d20] focus:ring-[#9f1d20]"
                                    @checked(in_array($condition, old('client_conditions', [])))
                                >

                                <span class="text-sm font-medium text-gray-700">
                                    {{ $condition }}
                                </span>

                            </label>

                        @endforeach

                    </div>


                    <!-- Indigenous People Specification -->
                    <div class="mt-5">

                        <label
                            for="conditions_other"
                            class="block text-sm font-semibold text-gray-800"
                        >
                            Others / Additional Specification
                        </label>

                        <input
                            id="conditions_other"
                            name="conditions_other"
                            type="text"
                            value="{{ old('conditions_other') }}"
                            class="mt-2 block w-full rounded-md border-gray-300 px-4 py-3 shadow-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            placeholder="Specify other applicable condition"
                        >

                    </div>

                </div>

            </section>



            <!-- =================================================
                 SECTION 5 — FAMILY COMPOSITION
            ================================================== -->
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 bg-gray-50 px-6 py-5">

                    <p class="text-xs font-semibold uppercase tracking-wider text-[#9f1d20]">
                        Section 5
                    </p>

                    <h3 class="mt-1 text-xl font-bold text-[#182b49]">
                        Family Composition
                    </h3>

                    <p class="mt-1 text-sm text-gray-600">
                        Please include the name of the beneficiary and members of the household.
                    </p>

                </div>


                <div class="p-6">

                    <!-- Desktop Table -->
                    <div class="hidden overflow-x-auto md:block">

                        <table class="min-w-full border-collapse">

                            <thead>

                                <tr class="bg-gray-50">

                                    <th class="border border-gray-200 px-3 py-3 text-left text-xs font-bold uppercase tracking-wide text-gray-600">
                                        Name
                                    </th>

                                    <th class="border border-gray-200 px-3 py-3 text-left text-xs font-bold uppercase tracking-wide text-gray-600">
                                        Age
                                    </th>

                                    <th class="border border-gray-200 px-3 py-3 text-left text-xs font-bold uppercase tracking-wide text-gray-600">
                                        Sex
                                    </th>

                                    <th class="border border-gray-200 px-3 py-3 text-left text-xs font-bold uppercase tracking-wide text-gray-600">
                                        Civil Status
                                    </th>

                                    <th class="border border-gray-200 px-3 py-3 text-left text-xs font-bold uppercase tracking-wide text-gray-600">
                                        Relationship
                                    </th>

                                    <th class="border border-gray-200 px-3 py-3 text-left text-xs font-bold uppercase tracking-wide text-gray-600">
                                        Educational Attainment
                                    </th>

                                    <th class="border border-gray-200 px-3 py-3 text-left text-xs font-bold uppercase tracking-wide text-gray-600">
                                        Occupation / Income
                                    </th>

                                    <th class="border border-gray-200 px-3 py-3 text-left text-xs font-bold uppercase tracking-wide text-gray-600">
                                        Remarks
                                    </th>

                                    <th class="border border-gray-200 px-3 py-3 text-center text-xs font-bold uppercase tracking-wide text-gray-600">
                                        Remove
                                    </th>

                                </tr>

                            </thead>


                            <tbody id="family-members-table">

                                <tr class="family-member-row">

                                    <td class="border border-gray-200 p-2">

                                        <input
                                            type="text"
                                            name="family_members[0][name]"
                                            class="block w-full rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                            placeholder="Full name"
                                        >

                                    </td>


                                    <td class="border border-gray-200 p-2">

                                        <input
                                            type="number"
                                            name="family_members[0][age]"
                                            min="0"
                                            max="150"
                                            class="block w-20 rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                        >

                                    </td>


                                    <td class="border border-gray-200 p-2">

                                        <select
                                            name="family_members[0][sex]"
                                            class="block w-full rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                        >

                                            <option value="">
                                                —
                                            </option>

                                            <option value="Male">
                                                Male
                                            </option>

                                            <option value="Female">
                                                Female
                                            </option>

                                        </select>

                                    </td>


                                    <td class="border border-gray-200 p-2">

                                        <input
                                            type="text"
                                            name="family_members[0][civil_status]"
                                            class="block w-full rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                            placeholder="Status"
                                        >

                                    </td>


                                    <td class="border border-gray-200 p-2">

                                        <input
                                            type="text"
                                            name="family_members[0][relationship_to_client]"
                                            class="block w-full rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                            placeholder="Relationship"
                                        >

                                    </td>


                                    <td class="border border-gray-200 p-2">

                                        <input
                                            type="text"
                                            name="family_members[0][educational_attainment]"
                                            class="block w-full rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                            placeholder="Education"
                                        >

                                    </td>


                                    <td class="border border-gray-200 p-2">

                                        <input
                                            type="text"
                                            name="family_members[0][occupation_income]"
                                            class="block w-full rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                            placeholder="Occupation / Income"
                                        >

                                    </td>


                                    <td class="border border-gray-200 p-2">

                                        <input
                                            type="text"
                                            name="family_members[0][remarks]"
                                            class="block w-full rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                                            placeholder="Remarks"
                                        >

                                    </td>


                                    <td class="border border-gray-200 p-2 text-center">

                                        <button
                                            type="button"
                                            class="remove-family-member rounded-md px-2 py-1 text-sm font-semibold text-red-700 hover:bg-red-50"
                                        >
                                            Remove
                                        </button>

                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>


                    <!-- Mobile Family Members -->
                    <div
                        id="family-members-mobile"
                        class="space-y-5 md:hidden"
                    >

                        <div class="family-mobile-card rounded-lg border border-gray-200 p-5">

                            <div class="mb-4 flex items-center justify-between">

                                <h4 class="font-semibold text-[#182b49]">
                                    Family Member 1
                                </h4>

                                <button
                                    type="button"
                                    class="remove-family-mobile text-sm font-semibold text-red-700"
                                >
                                    Remove
                                </button>

                            </div>


                            <div class="space-y-4">

                                <div>

                                    <label class="block text-sm font-medium text-gray-700">
                                        Name
                                    </label>

                                    <input
                                        type="text"
                                        name="family_members[0][name]"
                                        class="mt-1 block w-full rounded-md border-gray-300"
                                    >

                                </div>


                                <div class="grid grid-cols-2 gap-4">

                                    <div>

                                        <label class="block text-sm font-medium text-gray-700">
                                            Age
                                        </label>

                                        <input
                                            type="number"
                                            name="family_members[0][age]"
                                            min="0"
                                            max="150"
                                            class="mt-1 block w-full rounded-md border-gray-300"
                                        >

                                    </div>


                                    <div>

                                        <label class="block text-sm font-medium text-gray-700">
                                            Sex
                                        </label>

                                        <select
                                            name="family_members[0][sex]"
                                            class="mt-1 block w-full rounded-md border-gray-300"
                                        >

                                            <option value="">
                                                Select
                                            </option>

                                            <option value="Male">
                                                Male
                                            </option>

                                            <option value="Female">
                                                Female
                                            </option>

                                        </select>

                                    </div>

                                </div>


                                <div>

                                    <label class="block text-sm font-medium text-gray-700">
                                        Civil Status
                                    </label>

                                    <input
                                        type="text"
                                        name="family_members[0][civil_status]"
                                        class="mt-1 block w-full rounded-md border-gray-300"
                                    >

                                </div>


                                <div>

                                    <label class="block text-sm font-medium text-gray-700">
                                        Relationship to Beneficiary
                                    </label>

                                    <input
                                        type="text"
                                        name="family_members[0][relationship_to_client]"
                                        class="mt-1 block w-full rounded-md border-gray-300"
                                    >

                                </div>


                                <div>

                                    <label class="block text-sm font-medium text-gray-700">
                                        Educational Attainment
                                    </label>

                                    <input
                                        type="text"
                                        name="family_members[0][educational_attainment]"
                                        class="mt-1 block w-full rounded-md border-gray-300"
                                    >

                                </div>


                                <div>

                                    <label class="block text-sm font-medium text-gray-700">
                                        Occupation / Income
                                    </label>

                                    <input
                                        type="text"
                                        name="family_members[0][occupation_income]"
                                        class="mt-1 block w-full rounded-md border-gray-300"
                                    >

                                </div>


                                <div>

                                    <label class="block text-sm font-medium text-gray-700">
                                        Remarks
                                    </label>

                                    <textarea
                                        name="family_members[0][remarks]"
                                        rows="2"
                                        class="mt-1 block w-full rounded-md border-gray-300"
                                    ></textarea>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- Add Family Member -->
                    <button
                        type="button"
                        id="add-family-member"
                        class="mt-5 inline-flex items-center gap-2 rounded-md border border-[#9f1d20] px-4 py-2.5 text-sm font-semibold text-[#9f1d20] transition hover:bg-red-50"
                    >

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.8"
                            stroke="currentColor"
                            class="h-5 w-5"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 4.5v15m7.5-7.5h-15"
                            />

                        </svg>

                        Add Family Member

                    </button>


                    <p class="mt-3 text-xs text-gray-500">
                        Please include the beneficiary and all relevant members of the household.
                    </p>

                </div>

            </section>



            <!-- =================================================
                 SECTION 6 — ATTESTATION
            ================================================== -->
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 bg-gray-50 px-6 py-5">

                    <p class="text-xs font-semibold uppercase tracking-wider text-[#9f1d20]">
                        Section 6
                    </p>

                    <h3 class="mt-1 text-xl font-bold text-[#182b49]">
                        Attestation
                    </h3>

                </div>


                <div class="p-6">

                    <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 bg-gray-50 p-5">

                        <input
                            id="attested"
                            name="attested"
                            type="checkbox"
                            value="1"
                            required
                            class="mt-1 rounded border-gray-300 text-[#9f1d20] focus:ring-[#9f1d20]"
                            @checked(old('attested'))
                        >

                        <span class="text-sm leading-6 text-gray-700">

                            I hereby attest that all the information I have provided in this
                            application is true and correct to the best of my knowledge.

                        </span>

                    </label>

                </div>

            </section>



            <!-- =================================================
                 SUBMISSION NOTICE
            ================================================== -->
            <div class="rounded-lg border border-red-100 bg-red-50 px-5 py-4">

                <div class="flex gap-3">

                    <div class="mt-0.5 text-[#9f1d20]">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.8"
                            stroke="currentColor"
                            class="h-5 w-5"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 9v3.75m0 3.75h.008v.008H12v-.008ZM10.343 3.94 2.85 17.25A1.75 1.75 0 0 0 4.38 19.875h15.24a1.75 1.75 0 0 0 1.53-2.625L13.657 3.94a1.75 1.75 0 0 0-3.314 0Z"
                            />

                        </svg>

                    </div>


                    <div>

                        <h3 class="font-semibold text-[#7f181b]">
                            Before you submit
                        </h3>

                        <p class="mt-1 text-sm leading-6 text-red-800">
                            Please review all information carefully before submitting.
                            Your application will be reviewed by authorized PSWDO personnel.
                            Submission through this portal does not replace any required
                            face-to-face submission or verification of original documents.
                        </p>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 FORM ACTIONS
            ================================================== -->
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">


                <button
                    type="submit"
                    class="inline-flex justify-center rounded-md bg-[#9f1d20] px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#85181b] focus:outline-none focus:ring-2 focus:ring-[#9f1d20] focus:ring-offset-2"
                >
                    Submit Application
                </button>

            </div>

        </form>

    </main>



    <!-- =========================================================
         FAMILY MEMBER JAVASCRIPT
    ========================================================== -->
    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const addButton = document.getElementById('add-family-member');

            const tableBody = document.getElementById('family-members-table');

            const mobileContainer = document.getElementById('family-members-mobile');

            let familyMemberIndex = 1;


            /*
            |--------------------------------------------------------------------------
            | Desktop family member row
            |--------------------------------------------------------------------------
            */

            function createDesktopRow(index) {

                const row = document.createElement('tr');

                row.className = 'family-member-row';

                row.innerHTML = `
                    <td class="border border-gray-200 p-2">

                        <input
                            type="text"
                            name="family_members[${index}][name]"
                            class="block w-full rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            placeholder="Full name"
                        >

                    </td>

                    <td class="border border-gray-200 p-2">

                        <input
                            type="number"
                            name="family_members[${index}][age]"
                            min="0"
                            max="150"
                            class="block w-20 rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                        >

                    </td>

                    <td class="border border-gray-200 p-2">

                        <select
                            name="family_members[${index}][sex]"
                            class="block w-full rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                        >

                            <option value="">
                                —
                            </option>

                            <option value="Male">
                                Male
                            </option>

                            <option value="Female">
                                Female
                            </option>

                        </select>

                    </td>

                    <td class="border border-gray-200 p-2">

                        <input
                            type="text"
                            name="family_members[${index}][civil_status]"
                            class="block w-full rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            placeholder="Status"
                        >

                    </td>

                    <td class="border border-gray-200 p-2">

                        <input
                            type="text"
                            name="family_members[${index}][relationship_to_client]"
                            class="block w-full rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            placeholder="Relationship"
                        >

                    </td>

                    <td class="border border-gray-200 p-2">

                        <input
                            type="text"
                            name="family_members[${index}][educational_attainment]"
                            class="block w-full rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            placeholder="Education"
                        >

                    </td>

                    <td class="border border-gray-200 p-2">

                        <input
                            type="text"
                            name="family_members[${index}][occupation_income]"
                            class="block w-full rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            placeholder="Occupation / Income"
                        >

                    </td>

                    <td class="border border-gray-200 p-2">

                        <input
                            type="text"
                            name="family_members[${index}][remarks]"
                            class="block w-full rounded-md border-gray-300 text-sm focus:border-[#9f1d20] focus:ring-[#9f1d20]"
                            placeholder="Remarks"
                        >

                    </td>

                    <td class="border border-gray-200 p-2 text-center">

                        <button
                            type="button"
                            class="remove-family-member rounded-md px-2 py-1 text-sm font-semibold text-red-700 hover:bg-red-50"
                        >
                            Remove
                        </button>

                    </td>
                `;

                return row;
            }


            /*
            |--------------------------------------------------------------------------
            | Mobile family member card
            |--------------------------------------------------------------------------
            */

            function createMobileCard(index, displayNumber) {

                const card = document.createElement('div');

                card.className = 'family-mobile-card rounded-lg border border-gray-200 p-5';

                card.innerHTML = `
                    <div class="mb-4 flex items-center justify-between">

                        <h4 class="font-semibold text-[#182b49]">
                            Family Member ${displayNumber}
                        </h4>

                        <button
                            type="button"
                            class="remove-family-mobile text-sm font-semibold text-red-700"
                        >
                            Remove
                        </button>

                    </div>

                    <div class="space-y-4">

                        <div>

                            <label class="block text-sm font-medium text-gray-700">
                                Name
                            </label>

                            <input
                                type="text"
                                name="family_members[${index}][name]"
                                class="mt-1 block w-full rounded-md border-gray-300"
                            >

                        </div>

                        <div class="grid grid-cols-2 gap-4">

                            <div>

                                <label class="block text-sm font-medium text-gray-700">
                                    Age
                                </label>

                                <input
                                    type="number"
                                    name="family_members[${index}][age]"
                                    min="0"
                                    max="150"
                                    class="mt-1 block w-full rounded-md border-gray-300"
                                >

                            </div>

                            <div>

                                <label class="block text-sm font-medium text-gray-700">
                                    Sex
                                </label>

                                <select
                                    name="family_members[${index}][sex]"
                                    class="mt-1 block w-full rounded-md border-gray-300"
                                >

                                    <option value="">
                                        Select
                                    </option>

                                    <option value="Male">
                                        Male
                                    </option>

                                    <option value="Female">
                                        Female
                                    </option>

                                </select>

                            </div>

                        </div>

                        <div>

                            <label class="block text-sm font-medium text-gray-700">
                                Civil Status
                            </label>

                            <input
                                type="text"
                                name="family_members[${index}][civil_status]"
                                class="mt-1 block w-full rounded-md border-gray-300"
                            >

                        </div>

                        <div>

                            <label class="block text-sm font-medium text-gray-700">
                                Relationship to Beneficiary
                            </label>

                            <input
                                type="text"
                                name="family_members[${index}][relationship_to_client]"
                                class="mt-1 block w-full rounded-md border-gray-300"
                            >

                        </div>

                        <div>

                            <label class="block text-sm font-medium text-gray-700">
                                Educational Attainment
                            </label>

                            <input
                                type="text"
                                name="family_members[${index}][educational_attainment]"
                                class="mt-1 block w-full rounded-md border-gray-300"
                            >

                        </div>

                        <div>

                            <label class="block text-sm font-medium text-gray-700">
                                Occupation / Income
                            </label>

                            <input
                                type="text"
                                name="family_members[${index}][occupation_income]"
                                class="mt-1 block w-full rounded-md border-gray-300"
                            >

                        </div>

                        <div>

                            <label class="block text-sm font-medium text-gray-700">
                                Remarks
                            </label>

                            <textarea
                                name="family_members[${index}][remarks]"
                                rows="2"
                                class="mt-1 block w-full rounded-md border-gray-300"
                            ></textarea>

                        </div>

                    </div>
                `;

                return card;
            }


            /*
            |--------------------------------------------------------------------------
            | Add family member
            |--------------------------------------------------------------------------
            */

            addButton.addEventListener('click', function () {

                tableBody.appendChild(
                    createDesktopRow(familyMemberIndex)
                );

                mobileContainer.appendChild(
                    createMobileCard(
                        familyMemberIndex,
                        familyMemberIndex + 1
                    )
                );

                familyMemberIndex++;

            });


            /*
            |--------------------------------------------------------------------------
            | Remove desktop row
            |--------------------------------------------------------------------------
            */

            tableBody.addEventListener('click', function (event) {

                if (!event.target.classList.contains('remove-family-member')) {
                    return;
                }

                const rows = tableBody.querySelectorAll('.family-member-row');

                if (rows.length <= 1) {
                    alert('At least one family member row should remain.');
                    return;
                }

                event.target.closest('tr').remove();

            });


            /*
            |--------------------------------------------------------------------------
            | Remove mobile card
            |--------------------------------------------------------------------------
            */

            mobileContainer.addEventListener('click', function (event) {

                if (!event.target.classList.contains('remove-family-mobile')) {
                    return;
                }

                const cards = mobileContainer.querySelectorAll('.family-mobile-card');

                if (cards.length <= 1) {
                    alert('At least one family member should remain.');
                    return;
                }

                event.target.closest('.family-mobile-card').remove();

            });

        });

    </script>

</body>

</html>