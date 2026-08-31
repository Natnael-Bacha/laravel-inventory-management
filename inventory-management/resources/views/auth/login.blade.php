<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login - {{ config('app.name', 'Laravel') }}</title>

     @vite(['resources/css/app.css', 'resources/js/busy.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans antialiased text-slate-800">

    <div class="mx-auto flex min-h-screen max-w-sm flex-col justify-center px-6 py-8">

        {{-- Card --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">

            {{-- Slim header --}}
            <div class="border-b border-slate-100 px-6 py-4">
                <h1 class="text-base font-semibold leading-tight text-slate-900">Login</h1>
                <p class="text-xs text-slate-500">Sign in to your account to continue.</p>
            </div>

            <div class="px-6 py-5">

                <form
                    method="POST"
                    action="{{ route('login') }}"
                    class="flex flex-col gap-3.5"
                >
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="mb-1 block text-xs font-medium text-slate-600">
                            Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            autofocus
                            autocomplete="username"
                            class="w-full rounded-md border border-slate-200 px-2.5 py-2 text-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="mb-1 block text-xs font-medium text-slate-600">
                            Password
                        </label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            autocomplete="current-password"
                            class="w-full rounded-md border border-slate-200 px-2.5 py-2 text-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember me --}}
                    <label class="flex items-center gap-2 text-xs text-slate-600">
                        <input
                            type="checkbox"
                            name="remember"
                            class="rounded border-slate-300 text-green-600 focus:ring-green-500/40"
                        >
                        Remember me
                    </label>

                    {{-- Submit --}}
                    <button
                        type="submit"
                        class="mt-1 w-full rounded-md bg-green-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-700 active:scale-[0.99]"
                    >
                        Sign in
                    </button>
                </form>
            </div>
        </div>

    </div>
</body>

</html>