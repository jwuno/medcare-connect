<x-applicant-pwa-layout>
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6" x-data="applicationForm()">
    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.18em] text-[#9f1d20]">Medical Assistance Application</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Create Application</h1>
            <p class="mt-2 max-w-3xl text-sm text-slate-500">
                One account can manage applications for yourself or another person. Upload clear digital copies first;
                PSWDO may still require original or physical documents for final verification.
            </p>
        </div>
        <a href="{{ route('applicant.portal') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Back to Portal</a>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-bold">Please correct the following:</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('applicant.application.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- 1. ACCOUNT HOLDER / CLIENT --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div>
                <h2 class="text-lg font-bold text-slate-900">1. Who is this application for?</h2>
                <p class="mt-1 text-sm text-slate-500">The account holder may apply for themselves or manage an application for another person, including a minor.</p>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <label class="cursor-pointer rounded-xl border p-4 transition has-[:checked]:border-[#9f1d20] has-[:checked]:bg-red-50">
                    <input type="radio" name="client_mode" value="self" x-model="clientMode" class="text-[#9f1d20]" @checked(old('client_mode','self')==='self')>
                    <span class="ml-2 font-semibold">Myself</span>
                    <p class="mt-1 pl-6 text-xs text-slate-500">I am the beneficiary receiving the medical assistance.</p>
                </label>
                <label class="cursor-pointer rounded-xl border p-4 transition has-[:checked]:border-[#9f1d20] has-[:checked]:bg-red-50">
                    <input type="radio" name="client_mode" value="someone_else" x-model="clientMode" class="text-[#9f1d20]" @checked(old('client_mode')==='someone_else')>
                    <span class="ml-2 font-semibold">Someone Else</span>
                    <p class="mt-1 pl-6 text-xs text-slate-500">I am applying or managing this application for another person.</p>
                </label>
            </div>

            <div x-show="clientMode === 'someone_else'" x-cloak class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Relationship to Beneficiary <span class="text-red-600">*</span></label>
                        <select name="relationship_to_client" x-model="relationship" :required="clientMode === 'someone_else'" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                            <option value="">Select relationship</option>
                            @foreach(['Parent','Child','Spouse','Sibling','Guardian','Relative','Other'] as $item)
                                <option value="{{ $item }}" @selected(old('relationship_to_client')===$item)>{{ $item }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-slate-500">Choose the relationship of the account holder to the beneficiary.</p>
                    </div>

                    <div x-show="relationship === 'Other'" x-cloak>
                        <label class="block text-sm font-semibold text-slate-700">Other Relationship <span class="text-red-600">*</span></label>
                        <input name="relationship_to_client_other" value="{{ old('relationship_to_client_other') }}" :required="relationship === 'Other'" placeholder="Please specify relationship" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">
                    </div>
                </div>

                <div class="mt-5">
                    <p class="text-sm font-semibold text-slate-700">Beneficiary Record</p>
                    <p class="mt-1 text-xs text-slate-500">Use a beneficiary already connected to this account, or enter the PSWDO beneficiary code supplied for an existing beneficiary. The full beneficiary registry is not exposed to applicant accounts.</p>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        <label class="cursor-pointer rounded-xl border bg-white p-4 has-[:checked]:border-[#9f1d20] has-[:checked]:bg-red-50">
                            <input type="radio" name="client_record_mode" value="existing" x-model="recordMode" :required="clientMode === 'someone_else'" @checked(old('client_record_mode', $selectedClientId ? 'existing' : 'new')==='existing') class="text-[#9f1d20]">
                            <span class="ml-2 font-semibold">Existing Beneficiary</span>
                        </label>
                        <label class="cursor-pointer rounded-xl border bg-white p-4 has-[:checked]:border-[#9f1d20] has-[:checked]:bg-red-50">
                            <input type="radio" name="client_record_mode" value="new" x-model="recordMode" :required="clientMode === 'someone_else'" @checked(old('client_record_mode', $selectedClientId ? 'existing' : 'new')==='new') class="text-[#9f1d20]">
                            <span class="ml-2 font-semibold">New Beneficiary</span>
                        </label>
                    </div>

                    <div x-show="recordMode === 'existing' && clientMode === 'someone_else'" x-cloak class="mt-4">
                        <label class="block text-sm font-semibold text-slate-700">Select Existing Beneficiary <span class="text-red-600">*</span></label>
                        <select name="existing_client_id" :required="clientMode === 'someone_else' && recordMode === 'existing'" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                            <option value="">Select an existing beneficiary</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" @selected((int)old('existing_client_id', $selectedClientId)===$client->id)>
                                    {{ $client->full_name }} — {{ $client->client_code }}
                                </option>
                            @endforeach
                        </select>
                        
                        <div class="mt-3"><label class="block text-sm font-semibold text-slate-700">Beneficiary Contact Number (if not yet recorded)</label><input name="existing_beneficiary_contact_number" value="{{ old('existing_beneficiary_contact_number') }}" inputmode="numeric" pattern="09[0-9]{9}" maxlength="11" placeholder="09XXXXXXXXX" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3"><p class="mt-1 text-xs text-slate-500">Required if the selected beneficiary is 18 or older and has no contact number on record.</p></div>
                    </div>
                    <input type="hidden" name="representative_relationship" x-model="relationship">
                    <div class="mt-4 rounded-xl border bg-white p-4">
                        <h3 class="font-semibold text-slate-800">Representative Basic Information</h3>
                        <p class="mt-1 text-xs text-slate-500">Enter the personal details of the person submitting this application on behalf of the beneficiary. The representative's valid ID is uploaded separately under Required Supporting Documents.</p>
                        <div class="mt-3 grid gap-4 sm:grid-cols-2">
                            @foreach(['representative_first_name'=>'First Name','representative_middle_name'=>'Middle Name','representative_last_name'=>'Last Name','representative_suffix'=>'Suffix'] as $field=>$label)
                                <div><label class="block text-sm font-semibold text-slate-700">{{ $label }} @if(in_array($field,['representative_first_name','representative_last_name']))<span class="text-red-600">*</span>@endif</label><input name="{{ $field }}" value="{{ old($field) }}" @if(in_array($field,['representative_first_name','representative_last_name'])) required @endif class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3"></div>
                            @endforeach
                            <div><label class="block text-sm font-semibold">Date of Birth *</label><input type="date" name="representative_birthdate" max="{{ now()->toDateString() }}" value="{{ old('representative_birthdate') }}" required class="mt-2 w-full rounded-xl border px-4 py-3"></div>
                            <div><label class="block text-sm font-semibold">Sex *</label><select name="representative_sex" required class="mt-2 w-full rounded-xl border bg-white px-4 py-3"><option value="">Select</option><option value="Male" @selected(old('representative_sex')==='Male')>Male</option><option value="Female" @selected(old('representative_sex')==='Female')>Female</option></select></div>
                            <div><label class="block text-sm font-semibold">Civil Status *</label><select name="representative_civil_status" x-model="representativeCivil" required class="mt-2 w-full rounded-xl border bg-white px-4 py-3"><option value="">Select</option>@foreach(['Single','Married','Widowed','Separated','Divorced/Annulled','Other'] as $v)<option value="{{ $v }}" @selected(old('representative_civil_status')===$v)>{{ $v }}</option>@endforeach</select><input x-show="representativeCivil === 'Other'" x-cloak name="representative_civil_status_other" value="{{ old('representative_civil_status_other') }}" :required="representativeCivil === 'Other'" placeholder="Specify representative civil status" class="mt-2 w-full rounded-xl border px-4 py-3"></div>
                            <div><label class="block text-sm font-semibold">Contact Number *</label><input name="representative_contact_number" value="{{ old('representative_contact_number') }}" inputmode="numeric" pattern="09[0-9]{9}" maxlength="11" minlength="11" placeholder="09XXXXXXXXX" required class="mt-2 w-full rounded-xl border px-4 py-3"></div>
                            <div><label class="block text-sm font-semibold">House/Unit No. and Street *</label><input name="representative_address_house_street" value="{{ old('representative_address_house_street') }}" required class="mt-2 w-full rounded-xl border px-4 py-3"></div>
                            <div><label class="block text-sm font-semibold">Barangay *</label><input name="representative_address_barangay" value="{{ old('representative_address_barangay') }}" required class="mt-2 w-full rounded-xl border px-4 py-3"></div>
                            <div><label class="block text-sm font-semibold">Municipality/City *</label><input name="representative_address_municipality" value="{{ old('representative_address_municipality') }}" required class="mt-2 w-full rounded-xl border px-4 py-3"></div>
                            <div><label class="block text-sm font-semibold">Province *</label><input name="representative_address_province" value="{{ old('representative_address_province') }}" required class="mt-2 w-full rounded-xl border px-4 py-3"></div>
                            <div><label class="block text-sm font-semibold">ZIP Code</label><input name="representative_address_zip" value="{{ old('representative_address_zip') }}" inputmode="numeric" maxlength="4" pattern="[0-9]{4}" class="mt-2 w-full rounded-xl border px-4 py-3"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. CLIENT INFORMATION --}}
        <section x-show="clientMode === 'self' || recordMode === 'new'" x-cloak class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <h2 class="text-lg font-bold text-slate-900">2. Beneficiary Information</h2>
            <p class="mt-1 text-sm text-slate-500">Enter the details of the person who will receive the medical assistance.</p>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-semibold text-slate-700">First Name <span class="text-red-600">*</span></label>
                    <input name="first_name" value="{{ old('first_name') }}" :required="clientMode === 'self' || recordMode === 'new'" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700">Middle Name</label>
                    <input name="middle_name" value="{{ old('middle_name') }}" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700">Last Name <span class="text-red-600">*</span></label>
                    <input name="last_name" value="{{ old('last_name') }}" :required="clientMode === 'self' || recordMode === 'new'" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700">Suffix</label>
                    <input name="suffix" value="{{ old('suffix') }}" placeholder="Jr., Sr., III" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700">Contact Number</label><p class="mt-1 text-xs text-slate-500">Required for beneficiaries aged 18 and above. Enter an 11-digit Philippine mobile number.</p>
                    <input name="contact_number" value="{{ old('contact_number') }}" inputmode="numeric" pattern="09[0-9]{9}" maxlength="11" minlength="11" placeholder="09XXXXXXXXX" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 placeholder:text-slate-400">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700">Birthdate <span class="text-red-600">*</span></label>
                    <input type="date" max="{{ now()->toDateString() }}" name="birthdate" value="{{ old('birthdate') }}" :required="clientMode === 'self' || recordMode === 'new'" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">
                    <p class="mt-1 text-xs text-slate-500">Format: MM/DD/YYYY. Future dates are not allowed. Age is calculated automatically.</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700">Sex <span class="text-red-600">*</span></label>
                    <select name="sex" :required="clientMode === 'self' || recordMode === 'new'" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                        <option value="">Select sex</option>
                        @foreach(['Male','Female'] as $v)<option value="{{ $v }}" @selected(old('sex')===$v)>{{ $v }}</option>@endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700">Civil Status <span class="text-red-600">*</span></label>
                    <select name="civil_status" x-model="civil_status" :required="clientMode === 'self' || recordMode === 'new'" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                        <option value="">Select civil status</option>
                        @foreach(['Single','Married','Widowed','Separated','Divorced','Other'] as $v)<option value="{{ $v }}" @selected(old('civil_status')===$v)>{{ $v }}</option>@endforeach
                    </select>
                    <p class="mt-1 text-xs text-slate-500">Use “Other” only when the applicable status is not listed.</p>
                    <div x-show="civil_status === 'Other'" x-cloak class="mt-2">
                        <input name="civil_status_other" value="{{ old('civil_status_other') }}" :required="civil_status === 'Other'" placeholder="Please specify civil status" class="w-full rounded-xl border border-slate-300 px-4 py-3 placeholder:text-slate-400">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700">Religion</label>
                    <select name="religion" x-model="religion" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                        <option value="">Select religion</option>
                        @foreach(['Roman Catholic','Islam','Iglesia ni Cristo','Born Again','Other'] as $v)<option value="{{ $v }}" @selected(old('religion')===$v)>{{ $v }}</option>@endforeach
                    </select>
                </div>

                <div x-show="religion === 'Other'" x-cloak>
                    <label class="block text-sm font-semibold text-slate-700">Other Religion <span class="text-red-600">*</span></label>
                    <input name="religion_other" value="{{ old('religion_other') }}" :required="religion === 'Other'" placeholder="Please specify religion" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 placeholder:text-slate-400">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700">Birthplace</label>
                    <input name="birthplace" value="{{ old('birthplace') }}" placeholder="Municipality/City, Province" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 placeholder:text-slate-400">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700">Educational Attainment</label>
                    <select name="educational_attainment" x-model="educational_attainment" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                        <option value="">Select educational attainment</option>
                        @foreach(['No Formal Education','Elementary','Junior High School','Senior High School','Vocational / Technical','College','Postgraduate','Other'] as $v)<option value="{{ $v }}" @selected(old('educational_attainment')===$v)>{{ $v }}</option>@endforeach
                    </select>
                    <div x-show="educational_attainment === 'Other'" x-cloak class="mt-2">
                        <input name="educational_attainment_other" value="{{ old('educational_attainment_other') }}" :required="educational_attainment === 'Other'" placeholder="Please specify educational attainment" class="w-full rounded-xl border border-slate-300 px-4 py-3 placeholder:text-slate-400">
                    </div>
                </div>

                @foreach(['address_house_street'=>'House/Unit No. and Street','address_barangay'=>'Barangay','address_municipality'=>'Municipality/City','address_province'=>'Province'] as $field=>$label)
                    <div><label class="block text-sm font-semibold text-slate-700">{{ $label }} <span class="text-red-600">*</span></label><input name="{{ $field }}" value="{{ old($field) }}" :required="clientMode === 'self' || recordMode === 'new'" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3"></div>
                @endforeach
                <div><label class="block text-sm font-semibold text-slate-700">ZIP Code</label><input name="address_zip" value="{{ old('address_zip') }}" inputmode="numeric" maxlength="4" pattern="[0-9]{4}" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3"></div>
            </div>

            <div class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-600">
                <strong>System-generated:</strong> Age will be calculated from the beneficiary's birthdate. You do not need to enter age manually.
            </div>
        </section>

        {{-- 3. MEDICAL ASSISTANCE --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <h2 class="text-lg font-bold text-slate-900">3. Medical Assistance Details</h2>
            <p class="mt-1 text-sm text-slate-500">Provide the information needed for PSWDO to review the request.</p>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-semibold text-slate-700">Occupation</label>
                    <input name="occupation" value="{{ old('occupation') }}" placeholder="e.g., Farmer, Driver, Teacher" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 placeholder:text-slate-400">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700">Monthly Income</label>
                    <input type="number" min="0" step="0.01" name="income" value="{{ old('income') }}" placeholder="e.g., 15,000.00" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 placeholder:text-slate-400">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700">Purpose of Medical Assistance <span class="text-red-600">*</span></label>
                    <textarea name="medical_assistance_purpose" rows="4" required placeholder="Briefly describe the medical assistance being requested." class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 placeholder:text-slate-400">{{ old('medical_assistance_purpose') }}</textarea>
                </div>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                @php
                    $selects = [
                        'house_type' => ['House Type', ['Concrete','Semi-concrete','Light materials','Other']],
                        'house_ownership' => ['House Ownership', ['Owned','Rented','Living with relatives','Other']],
                        'cooking_method' => ['Cooking Method', ['Electricity','LPG','Firewood','Charcoal','Other']],
                        'comfort_room' => ['Comfort Room', ['Own','Shared','None','Other']],
                    ];
                @endphp
                @foreach($selects as $name => [$label, $options])
                    <div>
                        <label class="block text-sm font-semibold text-slate-700">{{ $label }} <span class="text-red-600">*</span></label>
                        <select name="{{ $name }}" x-model="{{ $name }}" required class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                            <option value="">Select {{ strtolower($label) }}</option>
                            @foreach($options as $option)<option value="{{ $option }}" @selected(old($name)===$option)>{{ $option }}</option>@endforeach
                        </select>
                        <div x-show="{{ $name }} === 'Other'" x-cloak class="mt-2">
                            <input name="{{ $name }}_other" value="{{ old($name.'_other') }}" :required="{{ $name }} === 'Other'" placeholder="Please specify {{ strtolower($label) }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 placeholder:text-slate-400">
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 rounded-xl border border-slate-200 p-4">
                <h3 class="font-semibold text-slate-800">Monthly Household Expenses <span class="text-red-600">*</span></h3>
                <p class="mt-1 text-xs text-slate-500">Enter the monthly amount for each category. Enter 0 if there is no expense.</p>
                <div class="mt-3 grid gap-4 sm:grid-cols-2">
                    @foreach(['electricity_expense'=>'Electricity','water_expense'=>'Water','house_rental_expense'=>'House Rental','education_expense'=>'Education','internet_expense'=>'Internet','food_expense'=>'Food','clothing_expense'=>'Clothing','other_expense'=>'Other'] as $field=>$label)
                        <div><label class="block text-sm font-semibold text-slate-700">{{ $label }} (PHP) *</label><input type="number" min="0" step="0.01" name="{{ $field }}" value="{{ old($field, '0.00') }}" required class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3"></div>
                    @endforeach
                    <div class="sm:col-span-2"><label class="block text-sm font-semibold text-slate-700">Specify Other Expense (if applicable)</label><input name="other_expense_specify" value="{{ old('other_expense_specify') }}" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3"></div>
                </div>
            </div>

            <div class="mt-6">
                <p class="text-sm font-semibold text-slate-700">Beneficiary Classification <span class="text-red-600">*</span></p>
                <p class="mt-1 text-xs text-slate-500">Select all that apply. Final choices should follow the official PSWDO classification list.</p>
                <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach(['Senior Citizen','Person with Disability','Solo Parent','Veteran / Veteran Card Holder','Indigenous Person','Pantawid Pamilyang Pilipino Program Member','PhilHealth Member','Other'] as $classification)
                        <label class="flex items-center gap-2 rounded-lg border border-slate-200 p-3 text-sm">
                            <input type="checkbox" name="special_classifications[]" value="{{ $classification }}" @checked(in_array($classification, old('special_classifications', []), true)) class="text-[#9f1d20]">
                            {{ $classification }}
                        </label>
                    @endforeach
                </div>
                <input name="special_classification_other" value="{{ old('special_classification_other') }}" placeholder="Please specify other classification" class="mt-3 hidden w-full rounded-xl border border-slate-300 px-4 py-3 placeholder:text-slate-400" id="special-classification-other">
            </div>
        </section>

        {{-- 4. FAMILY --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <h2 class="text-lg font-bold text-slate-900">4. Family Composition</h2>
            <p class="mt-1 text-sm text-slate-500">Add family members who are relevant to the household information for this application.</p>
            <div id="family-list" class="mt-5 space-y-3">
                <div class="family-row grid gap-3 rounded-xl border border-slate-200 p-4 sm:grid-cols-6">
                    <input name="family_members[0][name]" placeholder="Full name" class="rounded-lg border px-3 py-2 placeholder:text-slate-400 sm:col-span-2">
                    <input name="family_members[0][relationship_to_client]" placeholder="Relationship" class="rounded-lg border px-3 py-2 placeholder:text-slate-400">
                    <input name="family_members[0][age]" type="number" min="0" max="120" placeholder="Age" class="rounded-lg border px-3 py-2 placeholder:text-slate-400">
                    <input name="family_members[0][occupation_income]" placeholder="Occupation / Income" class="rounded-lg border px-3 py-2 placeholder:text-slate-400 sm:col-span-2">
                </div>
            </div>
            <button type="button" id="add-family" class="mt-4 rounded-lg border border-[#9f1d20] px-4 py-2 text-sm font-bold text-[#9f1d20]">+ Add Family Member</button>
        </section>

        {{-- 5. REQUIRED DOCUMENTS --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <h2 class="text-lg font-bold text-slate-900">5. Required Supporting Documents</h2>
            <p class="mt-1 text-sm text-slate-500">
                Upload one clear PDF, JPG, or PNG file for each required document. Maximum 10 MB per file.
                Additional documents are requested only when PSWDO identifies a specific need during compliance.
            </p>

            <div class="mt-5 space-y-4">
                <div class="rounded-xl border border-slate-200 p-4">
                    <label for="medical-certificate" class="block text-sm font-semibold text-slate-800">
                        1. Medical Certificate <span class="text-red-600">*</span>
                    </label>
                    <p class="mt-1 text-xs text-slate-500">Upload the medical certificate or clinical abstract provided by the attending facility.</p>
                    <input id="medical-certificate" type="file" name="documents[medical_certificate][file]" required accept=".pdf,.jpg,.jpeg,.png"
                        class="mt-3 w-full rounded-lg border border-slate-300 px-3 py-2">
                    @error('documents.medical_certificate.file')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="rounded-xl border border-slate-200 p-4">
                    <label for="hospital-bill" class="block text-sm font-semibold text-slate-800">
                        2. Hospital Bill / Statement of Account <span class="text-red-600">*</span>
                    </label>
                    <p class="mt-1 text-xs text-slate-500">Upload the latest hospital bill or statement of account.</p>
                    <input id="hospital-bill" type="file" name="documents[hospital_bill][file]" required accept=".pdf,.jpg,.jpeg,.png"
                        class="mt-3 w-full rounded-lg border border-slate-300 px-3 py-2">
                    @error('documents.hospital_bill.file')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="rounded-xl border border-slate-200 p-4">
                    <label for="valid-id-type" class="block text-sm font-semibold text-slate-800">
                        3. Valid ID <span class="text-red-600">*</span>
                    </label>
                    <label for="valid-id-owner" class="mt-2 block text-xs font-medium text-slate-600">Whose ID is uploaded? *</label>
                    <select id="valid-id-owner" name="valid_id_owner" x-model="validIdOwner" required class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2">
                        <option value="Beneficiary" @selected(old('valid_id_owner', 'Beneficiary') === 'Beneficiary')>Beneficiary</option>
                        <option value="Representative" @selected(old('valid_id_owner') === 'Representative')>Representative / submitting person</option>
                    </select>
                    <label for="valid-id-type" class="mt-2 block text-xs font-medium text-slate-600">Type of ID</label>
                    <select id="valid-id-type" name="valid_id_type" required class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2">
                        <option value="">Select ID type</option>
                        @foreach(['PhilHealth ID','Philippine Identification (PhilID/ePhilID)','Senior Citizen ID','PWD ID','Driver’s License','Passport','Voter’s ID / Voter’s Certification','SSS ID','GSIS ID','Postal ID','PRC ID','UMID','Other'] as $idType)
                            <option value="{{ $idType }}" @selected(old('valid_id_type') === $idType)>{{ $idType }}</option>
                        @endforeach
                    </select>
                    @error('valid_id_type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    <div id="valid-id-other-wrap" class="mt-3 {{ old('valid_id_type') === 'Other' ? '' : 'hidden' }}">
                        <label for="valid-id-other" class="block text-xs font-medium text-slate-600">Please specify ID type</label>
                        <input id="valid-id-other" name="valid_id_type_other" value="{{ old('valid_id_type_other') }}" maxlength="100" placeholder="Enter ID type" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                        @error('valid_id_type_other')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <input id="valid-id-file" type="file" name="documents[valid_id][file]" required accept=".pdf,.jpg,.jpeg,.png"
                        class="mt-3 w-full rounded-lg border border-slate-300 px-3 py-2">
                    @error('documents.valid_id.file')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="rounded-xl border border-slate-200 p-4">
                    <label for="certificate-of-indigency" class="block text-sm font-semibold text-slate-800">
                        4. Certificate of Indigency <span class="text-red-600">*</span>
                    </label>
                    <p class="mt-1 text-xs text-slate-500">Mandatory for every application. Upload a clear PDF, JPG, or PNG copy. Maximum 10 MB.</p>
                    <input id="certificate-of-indigency" type="file" name="documents[certificate_of_indigency][file]" required accept=".pdf,.jpg,.jpeg,.png" class="mt-3 w-full rounded-lg border border-slate-300 px-3 py-2">
                    @error('documents.certificate_of_indigency.file')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-5 rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                <strong>Important:</strong> Uploading digital copies does not automatically replace any original or physical document that PSWDO may require. If another document is needed, PSWDO will specify it during compliance.
            </div>
        </section>

        {{-- 6. ATTESTATION --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <label class="flex items-start gap-3 text-sm text-slate-700">
                <input type="checkbox" name="attested" value="1" required class="mt-1 text-[#9f1d20]">
                <span>I certify that the information provided is true and complete to the best of my knowledge. I understand that uploaded copies may still need to be presented physically to PSWDO.</span>
            </label>
            <button class="mt-6 w-full rounded-xl bg-[#9f1d20] px-5 py-4 font-bold text-white hover:bg-[#85181b]">
                SUBMIT MEDICAL ASSISTANCE APPLICATION
            </button>
        </section>
    </form>
</div>

<script>
function applicationForm() {
    return {
        clientMode: @js(old('client_mode', 'self')),
        recordMode: @js(old('client_record_mode', $selectedClientId ? 'existing' : 'new')),
        relationship: @js(old('relationship_to_client', '')),
        civil_status: @js(old('civil_status', '')),
        representativeCivil: @js(old('representative_civil_status', '')),
        validIdOwner: @js(old('valid_id_owner', 'Beneficiary')),
        educational_attainment: @js(old('educational_attainment', '')),
        religion: @js(old('religion', '')),
        house_type: @js(old('house_type', '')),
        house_ownership: @js(old('house_ownership', '')),
        cooking_method: @js(old('cooking_method', '')),
        comfort_room: @js(old('comfort_room', '')),
        init() { this.$watch('clientMode', value => { this.validIdOwner = value === 'self' ? 'Beneficiary' : 'Representative'; }); this.validIdOwner = this.clientMode === 'self' ? 'Beneficiary' : 'Representative'; },
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const otherBox = document.getElementById('special-classification-other');
    const classificationChecks = document.querySelectorAll('input[name="special_classifications[]"]');

    const syncOtherClassification = () => {
        const checked = [...classificationChecks].some(input => input.checked && input.value === 'Other');
        otherBox.classList.toggle('hidden', !checked);
        otherBox.required = checked;
        if (!checked) otherBox.value = '';
    };

    classificationChecks.forEach(input => input.addEventListener('change', syncOtherClassification));
    syncOtherClassification();

    let familyIndex = 1;
    document.getElementById('add-family').addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'family-row grid gap-3 rounded-xl border border-slate-200 p-4 sm:grid-cols-6';
        row.innerHTML = `
            <input name="family_members[${familyIndex}][name]" placeholder="Full name" class="rounded-lg border px-3 py-2 placeholder:text-slate-400 sm:col-span-2">
            <input name="family_members[${familyIndex}][relationship_to_client]" placeholder="Relationship" class="rounded-lg border px-3 py-2 placeholder:text-slate-400">
            <input name="family_members[${familyIndex}][age]" type="number" min="0" max="120" placeholder="Age" class="rounded-lg border px-3 py-2 placeholder:text-slate-400">
            <input name="family_members[${familyIndex}][occupation_income]" placeholder="Occupation / Income" class="rounded-lg border px-3 py-2 placeholder:text-slate-400 sm:col-span-2">
            <button type="button" class="remove-family text-left text-xs font-bold text-red-600 sm:col-span-6">Remove</button>
        `;
        row.querySelector('.remove-family').addEventListener('click', () => row.remove());
        document.getElementById('family-list').appendChild(row);
        familyIndex++;
    });

});
</script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const select = document.getElementById('valid-id-type');
        const wrap = document.getElementById('valid-id-other-wrap');
        const input = document.getElementById('valid-id-other');
        if (!select || !wrap || !input) return;
        const sync = () => {
            const isOther = select.value === 'Other';
            wrap.classList.toggle('hidden', !isOther);
            input.required = isOther;
            if (!isOther) input.value = '';
        };
        select.addEventListener('change', sync);
        sync();
    });
</script>
</x-applicant-pwa-layout>
