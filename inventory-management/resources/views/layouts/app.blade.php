<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', config('app.name', 'Laravel')) - {{ config('app.name', 'Laravel') }}</title>

     @vite(['resources/css/app.css', 'resources/js/busy.js'])
</head>

<body class="bg-slate-50 font-sans antialiased text-slate-800">

    {{-- Mobile top bar --}}
    <header class="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 lg:hidden">
        <div>
            <h1 class="text-sm font-semibold leading-tight text-slate-900">Inventory</h1>
            <p class="text-xs text-slate-500">Management</p>
        </div>
        <button
            type="button"
            id="sidebar-toggle"
            class="inline-flex items-center rounded-md border border-slate-200 px-2.5 py-2 text-slate-600 transition hover:border-green-300 hover:text-green-700"
            aria-label="Open navigation menu"
            aria-expanded="false"
            aria-controls="sidebar"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>
    </header>

    <div class="flex min-h-screen">

        {{-- Overlay (mobile only) --}}
        <div
            id="sidebar-overlay"
            class="fixed inset-0 z-30 hidden bg-slate-900/50 backdrop-blur-sm lg:hidden"
        ></div>

        {{-- Sidebar --}}
        <aside
            id="sidebar"
            class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto border-r border-slate-200 bg-white transition-transform duration-200 ease-in-out lg:sticky lg:top-0 lg:z-auto lg:h-screen lg:w-64 lg:translate-x-0 lg:overflow-hidden"
        >
            {{-- Brand --}}
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5">
                <div>
                    <h1 class="text-sm font-semibold leading-tight text-slate-900">Inventory</h1>
                    <p class="text-xs text-slate-500">Management</p>
                </div>
                <button
                    type="button"
                    id="sidebar-close"
                    class="rounded-md px-2 py-1 text-lg leading-none text-slate-400 transition hover:text-slate-600 lg:hidden"
                    aria-label="Close navigation menu"
                >×</button>
            </div>

            {{-- Nav --}}
            <nav class="flex min-h-0 flex-1 flex-col gap-4 overflow-y-auto px-3 py-4">
                @if (auth()->user()->isAdmin())
                    <div>
                        <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Administration</p>
                        <div class="flex flex-col gap-1">
                            <a
                                href="{{ route('admin.users.create') }}"
                                class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('admin.users.create') ? 'bg-green-50 text-green-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                Create User
                            </a>

                            <a
                                href="{{ route('items.index') }}"
                                class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('items.*') ? 'bg-green-50 text-green-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                Items
                            </a>

                            <a
                                href="{{ route('itemstock.index') }}"
                                class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('itemstock.*') ? 'bg-green-50 text-green-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                Item Stock
                            </a>

                            <a
                                href="{{ route('checkout.create') }}"
                                class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('checkout.create') ? 'bg-green-50 text-green-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                Checkout Stock
                            </a>

                            <a
                                href="{{ route('checkout.reports') }}"
                                class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('checkout.reports') ? 'bg-green-50 text-green-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                Checkout Reports
                            </a>

                            <a
                                href="{{ route('qrcode.index') }}"
                                class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('qrcode.*') ? 'bg-green-50 text-green-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                QR Codes
                            </a>
                        </div>
                    </div>

                    <div>
                        <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Finance</p>
                        <div class="flex flex-col gap-1">
                            <a
                                href="{{ route('finance.index') }}"
                                class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('finance.index') || request()->routeIs('finance.create') || request()->routeIs('finance.edit') ? 'bg-green-50 text-green-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                Finances
                            </a>

                            <a
                                href="{{ route('finance.report') }}"
                                class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('finance.report') ? 'bg-green-50 text-green-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                Finance Report
                            </a>

                            <a
                                href="{{ route('finance.analytics') }}"
                                class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('finance.analytics') ? 'bg-green-50 text-green-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                Financial Charts
                            </a>
                        </div>
                    </div>
                @elseif (auth()->user()->isFinance())
                    <div>
                        <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Finance</p>
                        <div class="flex flex-col gap-1">
                            <a
                                href="{{ route('finance.index') }}"
                                class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('finance.index') || request()->routeIs('finance.create') || request()->routeIs('finance.edit') ? 'bg-green-50 text-green-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                Finances
                            </a>

                            <a
                                href="{{ route('finance.report') }}"
                                class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('finance.report') ? 'bg-green-50 text-green-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                Finance Report
                            </a>

                            <a
                                href="{{ route('finance.analytics') }}"
                                class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('finance.analytics') ? 'bg-green-50 text-green-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                            >
                                Financial Charts
                            </a>
                        </div>
                    </div>
                @else
                    <p class="px-3 py-2 text-sm text-slate-500">No navigation available for this role.</p>
                @endif
            </nav>

            {{-- Footer / user --}}
            <div class="shrink-0 border-t border-slate-100 px-5 py-4">
                <p class="mb-2.5 text-xs text-slate-500">
                    Signed in as <strong class="text-slate-800">{{ auth()->user()->full_name }}</strong>
                </p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full rounded-md border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-600 transition hover:border-green-300 hover:text-green-700"
                    >
                        Log out
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main content --}}
        <main class="min-h-screen flex-1 overflow-y-auto p-6 lg:pl-0 lg:p-10" style="min-width: 0;">
            @yield('content')
        </main>
    </div>

    {{-- Toasts --}}
    @php
        $toastMessages = [];

        if (session('toast')) {
            $sessionToasts = is_array(session('toast')) && isset(session('toast')[0])
                ? session('toast')
                : [session('toast')];
            $toastMessages = array_merge($toastMessages, $sessionToasts);
        }

        if ($errors->any()) {
            foreach ($errors->all() as $error) {
                $toastMessages[] = ['type' => 'error', 'message' => $error];
            }
        }
    @endphp

    @if (! empty($toastMessages))
        <div
            id="toast-container"
            class="pointer-events-none fixed inset-x-0 top-4 z-50 flex flex-col items-center gap-2 px-4"
        >
            @foreach ($toastMessages as $toast)
                <div
                    class="toast pointer-events-auto flex w-full max-w-sm items-center gap-3 rounded-lg border px-4 py-3 shadow-lg transition-all duration-300 {{ $toast['type'] === 'error' ? 'border-red-200 bg-red-50 text-red-800' : 'border-green-200 bg-green-50 text-green-800' }}"
                    role="status"
                >
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-xs font-bold text-white {{ $toast['type'] === 'error' ? 'bg-red-500' : 'bg-green-500' }}">
                        {{ $toast['type'] === 'error' ? '!' : '✓' }}
                    </span>
                    <p class="flex-1 text-sm">{{ $toast['message'] }}</p>
                    <button type="button" class="text-slate-400 transition hover:text-slate-600" aria-label="Dismiss">
                        ×
                    </button>
                </div>
            @endforeach
        </div>

        <script>
            (function () {
                const container = document.getElementById('toast-container');
                if (!container) return;

                container.querySelectorAll('.toast').forEach(function (toast, i) {
                    setTimeout(function () {
                        toast.style.opacity = '0';
                        toast.style.transform = 'translateY(-8px)';
                        setTimeout(function () {
                            toast.remove();
                            if (container.children.length === 0) container.remove();
                        }, 300);
                    }, 3500 + i * 200);
                });

                container.addEventListener('click', function (e) {
                    const btn = e.target.closest('button');
                    if (!btn) return;
                    const toast = btn.closest('.toast');
                    if (toast) toast.remove();
                });
            })();
        </script>
    @endif

    <script>
        (function () {
            const toggle = document.getElementById('sidebar-toggle');
            const overlay = document.getElementById('sidebar-overlay');
            const sidebar = document.getElementById('sidebar');
            const close = document.getElementById('sidebar-close');

            if (!sidebar) return;

            function open() {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                if (toggle) toggle.setAttribute('aria-expanded', 'true');
            }

            function closeNav() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.style.overflow = '';
                if (toggle) toggle.setAttribute('aria-expanded', 'false');
            }

            if (toggle) toggle.addEventListener('click', open);
            if (close) close.addEventListener('click', closeNav);
            if (overlay) overlay.addEventListener('click', closeNav);

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeNav();
            });
        })();
    </script>
</body>

</html>