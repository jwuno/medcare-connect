<x-personnel-layout>
    <div class="mx-auto max-w-7xl px-6 py-8 lg:px-8">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.18em] text-red-700">Administrator</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">Admin Dashboard</h1>
                <p class="mt-2 text-sm text-slate-500">Manage PSWDO personnel accounts and monitor the overall application workflow.</p>
            </div>
            <a href="{{ route('personnel.applications.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-700">View Applications</a>
        </div>

        @if(session('temporary_password'))
            <div class="mt-6 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">
                <p class="font-bold">Temporary password — shown once</p>
                <p class="mt-1">Username: <strong>{{ session('temporary_password.username') }}</strong></p>
                <p>Password: <code class="font-bold">{{ session('temporary_password.password') }}</code></p>
                <p class="mt-1">Copy it now and provide it securely. It is not stored in the audit log.</p>
            </div>
        @endif
        @if(session('account_success'))
            <div class="mt-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-semibold text-green-700">{{ session('account_success') }}</div>
        @endif

        @if($errors->any())
            <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-bold">Please correct the following:</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <section class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $cards = [
                    ['submitted', 'Pending for Checking'],
                    ['checking', 'Checking Application'],
                    ['for_compliance', 'For Compliance'],
                    ['rechecking', 'Pending for Rechecking'],
                    ['verified', 'Verified'],
                    ['approved_for_endorsement', 'Approved for Endorsement to PGO'],
                    ['pgo_funding', 'Awaiting for Assistance Release'],
                ];
            @endphp
            @foreach($cards as [$status, $label])
                <x-status-card :label="$label" :count="$counts[$status] ?? 0" />
            @endforeach
        </section>

        <div class="mt-7 grid gap-6 lg:grid-cols-3">
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Personnel Accounts</h2>
                        <p class="mt-1 text-sm text-slate-500">Create accounts for PSWDO personnel who will use the personnel system.</p>
                    </div>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b text-xs uppercase tracking-wide text-slate-400">
                            <tr>
                                <th class="px-3 py-3">Name</th>
                                <th class="px-3 py-3">Username</th>
                                <th class="px-3 py-3">Role</th>
                                <th class="px-3 py-3">Active Cases</th><th class="px-3 py-3">Account</th><th class="px-3 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($personnel as $account)
                                <tr>
                                    <td class="px-3 py-3 font-semibold text-slate-800">{{ $account->name }}</td>
                                    <td class="px-3 py-3 text-slate-600">{{ $account->username }}</td>
                                    <td class="px-3 py-3">
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700">
                                            {{ $account->role === 'admin' ? 'Administrator' : ($account->role === 'supervisor' ? 'Supervisor' : 'Personnel') }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-slate-600">{{ $account->active_cases_count }}</td>
                                    <td class="px-3 py-3">{{ $account->is_active ? 'Active' : 'Inactive' }}</td>
                                    <td class="px-3 py-3"><details><summary class="cursor-pointer font-semibold text-red-800">Manage</summary>
                                    <form method="POST" action="{{ route('admin.accounts.update',$account) }}" class="mt-2 space-y-2">@csrf @method('PATCH')
                                    <input name="name" value="{{ $account->name }}" required class="w-full rounded border px-2 py-1 text-xs">
                                    <input name="username" value="{{ $account->username }}" required class="w-full rounded border px-2 py-1 text-xs">
                                    <select name="role" class="w-full rounded border px-2 py-1 text-xs"><option value="personnel" @selected($account->role==='personnel')>Personnel</option><option value="supervisor" @selected($account->role==='supervisor')>Supervisor</option><option value="admin" @selected($account->role==='admin')>Administrator</option></select>
                                    <button class="rounded bg-slate-800 px-2 py-1 text-xs font-bold text-white">Save</button></form>
                                    <form method="POST" action="{{ route('admin.accounts.reset-password',$account) }}" class="mt-2">@csrf<button class="rounded bg-amber-700 px-2 py-1 text-xs font-bold text-white" onclick="return confirm('Reset this personnel password?')">Reset Password</button></form>
                                    <form method="POST" action="{{ route('admin.accounts.active',$account) }}" class="mt-2 space-y-2">@csrf
                                    <input type="hidden" name="active" value="{{ $account->is_active ? 0 : 1 }}">
                                    @if($account->is_active)<select name="replacement_user_id" class="w-full rounded border px-2 py-1 text-xs"><option value="">Replacement worker if needed</option>@foreach($personnel->where('id','!=',$account->id)->where('is_active',true) as $replacement)<option value="{{ $replacement->id }}">{{ $replacement->name }}</option>@endforeach</select>@endif
                                    <button class="rounded {{ $account->is_active ? 'bg-red-700' : 'bg-green-700' }} px-2 py-1 text-xs font-bold text-white" onclick="return confirm('{{ $account->is_active ? 'Deactivate account? Open cases must be reassigned.' : 'Reactivate account?' }}')">{{ $account->is_active ? 'Deactivate' : 'Reactivate' }}</button></form>
                                    </details></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Create Account</h2>
                <p class="mt-1 text-sm text-slate-500">No email is required. The username is used for personnel login.</p>

                <form method="POST" action="{{ route('admin.accounts.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Full Name <span class="text-red-600">*</span></label>
                        <input name="name" value="{{ old('name') }}" required placeholder="e.g., Juan Dela Cruz" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 placeholder:text-slate-400">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Username <span class="text-red-600">*</span></label>
                        <input name="username" value="{{ old('username') }}" required pattern="[A-Za-z0-9_-]+" placeholder="e.g., juan.delacruz" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 placeholder:text-slate-400">
                        <p class="mt-1 text-xs text-slate-500">Letters, numbers, underscores, and hyphens only.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Account role</label>
                        <select name="role" required class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">
                            <option value="personnel">PSWDO Personnel</option>
                            <option value="supervisor">Supervisor / Head Personnel</option>
                            <option value="admin">System Administrator</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Temporary Password <span class="text-red-600">*</span></label>
                        <input type="password" name="password" required minlength="10" placeholder="At least 10 characters" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 placeholder:text-slate-400">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Confirm Password <span class="text-red-600">*</span></label>
                        <input type="password" name="password_confirmation" required minlength="10" placeholder="Re-enter password" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 placeholder:text-slate-400">
                    </div>

                    <button class="w-full rounded-xl bg-[#9f1d20] px-4 py-3 text-sm font-bold text-white hover:bg-[#85181b]">
                        Create Personnel Account
                    </button>
                </form>
            </section>
        </div>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-5 text-sm text-slate-600">
            <p class="font-bold text-slate-800">Administrator scope</p>
            <p class="mt-1">Administrators can monitor all applications, assign cases, and create personnel/admin accounts. The admin dashboard does not replace the normal application workflow.</p>
        </section>
    </div>
</x-personnel-layout>
