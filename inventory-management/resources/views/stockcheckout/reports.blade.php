@extends('layouts.app')

@section('title', 'Checkout Reports')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">

        {{-- Header --}}
        <header class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">Checkout Reports</h1>
                <p class="mt-0.5 text-sm text-slate-500">Review approved stock checkouts and their total value.</p>
            </div>
            <a
                href="{{ route('checkout.create') }}"
                class="rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700"
            >
                New checkout
            </a>
        </header>

        {{-- Stats --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $statCards = [
                    ['label' => 'Checkouts', 'value' => number_format($stats['total']), 'color' => 'text-slate-900'],
                    ['label' => 'Total value', 'value' => number_format($stats['total_value'], 2), 'color' => 'text-green-600'],
                    ['label' => 'Net profit', 'value' => number_format($stats['net_profit'], 2), 'color' => 'text-emerald-600'],
                    ['label' => 'Distinct items', 'value' => number_format($stats['distinct_items']), 'color' => 'text-blue-600'],
                ];
            @endphp

            @foreach ($statCards as $card)
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">{{ $card['label'] }}</p>
                    <p class="mt-1.5 text-2xl font-bold {{ $card['color'] }}">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Filters --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <form method="GET" action="{{ route('checkout.reports') }}" class="flex flex-col gap-4 sm:flex-row sm:items-end">
                <div>
                    <label for="from" class="mb-1.5 block text-sm font-medium text-slate-700">From</label>
                    <input
                        id="from"
                        type="date"
                        name="from"
                        value="{{ $filters['from'] }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                    >
                </div>
                <div>
                    <label for="to" class="mb-1.5 block text-sm font-medium text-slate-700">To</label>
                    <input
                        id="to"
                        type="date"
                        name="to"
                        value="{{ $filters['to'] }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                    >
                </div>
                <div class="flex items-end gap-3">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center self-end rounded-lg bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700"
                    >
                        Filter
                    </button>
                    @if ($filters['from'] || $filters['to'])
                        <a
                            href="{{ route('checkout.reports') }}"
                            class="inline-flex items-center justify-center self-end rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:border-green-300 hover:text-green-700"
                        >
                            Clear
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Checkout list --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Approved checkouts</h2>
            </div>

            @if ($checkouts->isEmpty())
                <div class="px-5 py-16 text-center">
                    <p class="text-sm text-slate-500">
                        No checkouts{{ ($filters['from'] || $filters['to']) ? ' match the selected date range' : ' yet' }}.
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="px-5 py-3 font-medium">Item</th>
                                <th class="px-5 py-3 font-medium">Amount</th>
                                <th class="px-5 py-3 font-medium">Profit</th>
                                <th class="px-5 py-3 font-medium">Checkout date</th>
                                <th class="px-5 py-3 font-medium">Approved by</th>
                                <th class="px-5 py-3 font-medium">Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($checkouts as $checkout)
                                @php
                                    $stock = $checkout->itemStock;
                                    $item = $stock?->item;
                                    $profit = $stock && $item
                                        ? (float) $stock->amount * ((float) $item->selling_price - (float) $stock->unit_cost)
                                        : 0.0;
                                @endphp
                                <tr class="transition hover:bg-slate-50">
                                    <td class="px-5 py-3">
                                        <p class="font-medium text-slate-900">{{ $item->name ?? '—' }}</p>
                                        @if ($item?->category)
                                            <p class="text-xs text-slate-500">{{ $item->category->name }}</p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3 font-medium text-slate-900">
                                        {{ number_format((float) $stock?->amount, 2) }}
                                        <span class="font-normal text-slate-400">{{ $item->unit ?? '' }}</span>
                                    </td>
                                    <td class="px-5 py-3 font-medium {{ $profit >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                        {{ number_format($profit, 2) }}
                                    </td>
                                    <td class="px-5 py-3 text-slate-600">
                                        {{ $checkout->checkout_date?->format('M j, Y') ?? '—' }}
                                    </td>
                                    <td class="px-5 py-3 text-slate-600">
                                        {{ $checkout->approver?->full_name ?? '—' }}
                                    </td>
                                    <td class="max-w-xs px-5 py-3 text-slate-500">
                                        {{ $checkout->notes ?: '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>
@endsection
