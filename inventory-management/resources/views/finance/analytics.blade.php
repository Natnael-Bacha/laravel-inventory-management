@extends('layouts.app')

@section('title', 'Financial Analytics')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">

        {{-- Header --}}
        <header class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">Financial Analytics</h1>
                <p class="mt-0.5 text-sm text-slate-500">Graphical overview of monthly and category expenditure, plus payment-method breakdown.</p>
            </div>
            <form method="GET" action="{{ route('finance.analytics') }}" class="flex items-end gap-3">
                <div>
                    <label for="year" class="mb-1 block text-xs font-medium uppercase tracking-wider text-slate-400">Year</label>
                    <select
                        id="year"
                        name="year"
                        class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                    >
                        @foreach ($years as $y)
                            <option value="{{ $y }}" @if($y === $year) selected @endif>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">
                    Apply
                </button>
            </form>
        </header>

        <section id="report-section" class="space-y-6">
            <div>
                <h2 class="text-lg font-semibold tracking-tight text-slate-900">Financial Analytics — {{ $year }}</h2>
                <p class="mt-0.5 text-sm text-slate-500">Generated {{ now()->format('F j, Y') }}</p>
            </div>

            {{-- Summary --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Expenditure in {{ $year }}</p>
                <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ number_format($yearTotal, 2) }} ETB</p>
                <p class="mt-1 text-xs text-slate-500">{{ $transactionCount }} transactions</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Average transaction</p>
                <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ number_format($averageTransaction, 2) }} <span class="text-sm font-medium text-slate-400">ETB</span></p>
                <p class="mt-1 text-xs text-slate-500">mean spend per entry</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Months with activity</p>
                <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ collect($monthlyTotals)->filter(fn ($total) => $total > 0)->count() }}/12</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Largest transaction</p>
                <p class="mt-1.5 text-2xl font-bold text-slate-900">
                    {{ $largestTransaction ? number_format((float) $largestTransaction->amount, 2) : '—' }} <span class="text-sm font-medium text-slate-400">ETB</span>
                </p>
                @if ($largestTransaction)
                    <p class="mt-1 text-xs text-slate-500">{{ $largestTransaction->category?->name ?? 'Uncategorized' }}</p>
                @endif
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Busiest month</p>
                @if ($busiestMonth)
                    <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ $busiestMonth['month'] }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ number_format($busiestMonth['total'], 2) }} ETB spent</p>
                @else
                    <p class="mt-1.5 text-2xl font-bold text-slate-900">—</p>
                @endif
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Sole payment method dominance</p>
                @if ($payMethodTotals && count($payMethodTotals) > 1 && collect($payMethodTotals)->sum('value') > 0)
                    @php
                        $top = $payMethodTotals[0];
                        $share = (collect($payMethodTotals)->sum('value') > 0)
                            ? round(($top['value'] / collect($payMethodTotals)->sum('value')) * 100, 1)
                            : 0;
                    @endphp
                    <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ $top['label'] }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ number_format($share, 1) }}% of the year's spend</p>
                @else
                    <p class="mt-1.5 text-2xl font-bold text-slate-900">—</p>
                    <p class="mt-1 text-xs text-slate-500">insufficient data</p>
                @endif
            </div>
        </div>

        <div
            id="analytics-data"
            class="hidden"
            data-monthly='@json($monthlyTotals)'
            data-categories='@json($categoryTotals)'
            data-paymethods='@json($payMethodTotals)'
            data-year="{{ $year }}"
            data-currency="ETB"
        ></div>

        {{-- Charts --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-1 text-sm font-semibold text-slate-900">Monthly expenditure — {{ $year }}</h2>
                <p class="mb-4 text-xs text-slate-500">Total expenses per month.</p>
                <div class="h-72">
                    <canvas id="monthly-chart"></canvas>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-1 text-sm font-semibold text-slate-900">Expenses by category — {{ $year }}</h2>
                <p class="mb-4 text-xs text-slate-500">Share of each cost category.</p>
                <div class="h-72">
                    <canvas id="category-chart"></canvas>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-1 text-sm font-semibold text-slate-900">Expenses by payment method — {{ $year }}</h2>
                <p class="mb-4 text-xs text-slate-500">How each spend was paid (cash, bank, mobile money, other).</p>
                <div class="h-80">
                    <canvas id="paymethod-chart"></canvas>
                </div>
            </div>

            <div class="flex flex-col rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div>
                    <h2 class="mb-1 text-sm font-semibold text-slate-900">Payment method summary — {{ $year }}</h2>
                    <p class="mb-4 text-xs text-slate-500">Value and count per payment method.</p>
                </div>
                <div id="paymethod-summary" class="space-y-3">
                    @forelse ($payMethodTotals as $method)
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-slate-700">{{ $method['label'] }}</span>
                            <span class="text-slate-500">{{ $method['count'] }} tx &middot; {{ number_format($method['value'], 2) }} ETB</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No payment data for {{ $year }}.</p>
                    @endforelse
                </div>
            </div>
        </div>
        </section>

        <div class="flex justify-end">
            <button
                type="button"
                id="report-download-pdf"
                class="rounded-md bg-green-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-green-700"
            >
                Download report (PDF)
            </button>
        </div>

    </div>

@vite(['resources/js/finance_charts.js', 'resources/js/finance_report.js'])
@endsection
