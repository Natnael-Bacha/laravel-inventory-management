@extends('layouts.app')

@section('title', 'Monthly Financial Report')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">

        {{-- Header --}}
        <header class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">Monthly Financial Report</h1>
                <p class="mt-0.5 text-sm text-slate-500">Aggregated expenses for {{ $monthLabel }}.</p>
            </div>
            <form method="GET" action="{{ route('finance.report') }}" class="flex items-end gap-3">
                <div>
                    <label for="month" class="mb-1 block text-xs font-medium uppercase tracking-wider text-slate-400">Select month</label>
                    <input
                        id="month"
                        type="month"
                        name="month"
                        value="{{ $month }}"
                        class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                    >
                </div>
                <button type="submit" class="rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">
                    Generate
                </button>
            </form>
        </header>

        {{-- Summary --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Total expenses</p>
                <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ number_format($totalExpenses, 2) }} ETB</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Monthly expenditure</p>
                <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ number_format($monthlyExpenditure, 2) }} ETB</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Transactions</p>
                <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ $transactions->count() }}</p>
            </div>
        </div>

        {{-- Per-category breakdown --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Expenses by category</h2>
            </div>
            @if ($byCategory->isEmpty())
                <div class="px-5 py-12 text-center">
                    <p class="text-sm text-slate-500">No expenses recorded for {{ $monthLabel }}.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="px-5 py-3 font-medium">Category</th>
                                <th class="px-5 py-3 text-right font-medium">Count</th>
                                <th class="px-5 py-3 text-right font-medium">Amount</th>
                                <th class="px-5 py-3 text-right font-medium">Share</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($byCategory as $row)
                                @php
                                    $share = $totalExpenses > 0 ? ($row['total'] / $totalExpenses) * 100 : 0;
                                @endphp
                                <tr class="transition hover:bg-slate-50">
                                    <td class="px-5 py-3 font-medium text-slate-900">{{ $row['category'] }}</td>
                                    <td class="px-5 py-3 text-right text-slate-600">{{ $row['count'] }}</td>
                                    <td class="px-5 py-3 text-right font-semibold text-slate-900">{{ number_format($row['total'], 2) }} ETB</td>
                                    <td class="px-5 py-3 text-right text-slate-600">{{ number_format($share, 1) }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50">
                            <tr>
                                <td class="px-5 py-3 font-semibold text-slate-900">Total</td>
                                <td class="px-5 py-3 text-right text-slate-600">{{ $transactions->count() }}</td>
                                <td class="px-5 py-3 text-right font-semibold text-slate-900">{{ number_format($totalExpenses, 2) }} ETB</td>
                                <td class="px-5 py-3"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>

        {{-- Transaction list --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Transactions in {{ $monthLabel }}</h2>
            </div>
            @if ($transactions->isEmpty())
                <div class="px-5 py-12 text-center">
                    <p class="text-sm text-slate-500">No transactions for this period.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="px-5 py-3 font-medium">Date</th>
                                <th class="px-5 py-3 font-medium">Category</th>
                                <th class="px-5 py-3 font-medium">Description</th>
                                <th class="px-5 py-3 font-medium">Reference</th>
                                <th class="px-5 py-3 text-right font-medium">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($transactions as $transaction)
                                <tr class="transition hover:bg-slate-50">
                                    <td class="px-5 py-3 text-slate-600">{{ $transaction->transaction_date?->format('M j, Y') }}</td>
                                    <td class="px-5 py-3">
                                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                                            {{ $transaction->category?->name ?? 'Uncategorized' }}
                                        </span>
                                    </td>
                                    <td class="max-w-xs px-5 py-3 text-slate-700">
                                        <p class="truncate" title="{{ $transaction->description }}">{{ $transaction->description }}</p>
                                    </td>
                                    <td class="px-5 py-3 font-mono text-xs text-slate-500">{{ $transaction->reference_number ?: '—' }}</td>
                                    <td class="px-5 py-3 text-right font-semibold text-slate-900">{{ number_format((float) $transaction->amount, 2) }} ETB</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50">
                            <tr>
                                <td colspan="4" class="px-5 py-3 text-right font-semibold text-slate-900">Monthly expenditure</td>
                                <td class="px-5 py-3 text-right font-semibold text-slate-900">{{ number_format($monthlyExpenditure, 2) }} ETB</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>

        <div class="flex justify-end">
            <button
                type="button"
                onclick="window.print()"
                class="rounded-md bg-green-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-green-700"
            >
                Print report
            </button>
        </div>

    </div>
@endsection
