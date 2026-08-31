@extends('layouts.app')

@section('title', 'Create User')

@section('content')
    <div class="mx-auto w-full max-w-2xl">

        {{-- Page header --}}
        <header class="border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">Create User</h1>
                <p class="mt-0.5 text-sm text-slate-500">Add a new user and assign a role.</p>
            </div>
        </header>

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="mt-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form --}}
        <form
            method="POST"
            action="{{ route('admin.users.store') }}"
            class="mt-8 space-y-8"
        >
            @csrf

            {{-- Personal details --}}
            <section>
                <h2 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Personal details
                </h2>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <div>
                        <label for="first_name" class="mb-1.5 block text-sm font-medium text-slate-700">
                            First name
                        </label>
                        <input
                            id="first_name"
                            type="text"
                            name="first_name"
                            value="{{ old('first_name') }}"
                            placeholder="John"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                            autofocus
                        >
                    </div>

                    <div>
                        <label for="middle_name" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Middle name
                        </label>
                        <input
                            id="middle_name"
                            type="text"
                            name="middle_name"
                            value="{{ old('middle_name') }}"
                            placeholder="Michael"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >
                    </div>

                    <div>
                        <label for="last_name" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Last name
                        </label>
                        <input
                            id="last_name"
                            type="text"
                            name="last_name"
                            value="{{ old('last_name') }}"
                            placeholder="Doe"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                        >
                    </div>
                </div>
            </section>

            {{-- Account credentials --}}
            <section>
                <h2 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Account credentials
                </h2>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Email address
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="john@example.com"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                        >
                    </div>

                    <div>
                        <label for="role" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Role
                        </label>
                        <select
                            id="role"
                            name="role"
                            class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                        >
                            <option value="admin" @if(old('role', 'admin') === 'admin') selected @endif>Admin</option>
                            <option value="finance" @if(old('role') === 'finance') selected @endif>Finance</option>
                        </select>
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Password
                        </label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="At least 8 characters"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                        >
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Confirm password
                        </label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Re-enter password"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                        >
                    </div>
                </div>
            </section>

            {{-- Submit --}}
            <footer class="border-t border-slate-200 pt-6">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500/40 active:scale-[0.99]"
                >
                    Create user
                </button>
            </footer>
        </form>

    </div>
@endsection
