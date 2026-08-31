@extends('layouts.app')

@section('title', 'Register Item Stock')

@section('content')
    <div class="mx-auto w-full max-w-2xl">

        {{-- Page header --}}
        <header class="flex items-end justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">Register Item Stock</h1>
                <p class="mt-0.5 text-sm text-slate-500">Record a new physical stock unit for an item.</p>
            </div>
            <a
                href="{{ route('itemstock.index') }}"
                class="inline-flex shrink-0 items-center gap-1.5 rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-green-300 hover:text-green-700"
            >
                &larr; Back to Item Stock
            </a>
        </header>

        <form
            method="POST"
            action="{{ route('itemstock.store') }}"
            class="mt-8 space-y-8"
        >
            @csrf

            {{-- Item selection --}}
            <section>
                <h2 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Item
                </h2>
                <div>
                    <label for="item_id" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Item
                    </label>
                    <select
                        id="item_id"
                        name="item_id"
                        class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        required
                        autofocus
                    >
                        <option value="" disabled @if(!old('item_id')) selected @endif>Select an item</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}" @if(old('item_id') == $item->id) selected @endif>
                                {{ $item->name }}{{ $item->category ? ' — ' . $item->category->name : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </section>

            {{-- Batch information --}}
            <section>
                <h2 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Batch information
                </h2>
                <input id="qr_code" type="hidden" name="qr_code" value="{{ old('qr_code') }}">
                <div class="mb-5">
                    <button
                        type="button"
                        id="qr-scan-button"
                        class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:border-green-300 hover:text-green-700"
                    >
                        Scan QR
                    </button>
                    <p id="qr-status" class="mt-2 hidden text-xs text-green-600">QR code captured.</p>
                </div>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="received_date" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Received date
                        </label>
                        <input
                            id="received_date"
                            type="date"
                            name="received_date"
                            value="{{ old('received_date') }}"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >
                    </div>

                    <div>
                        <label for="supplier" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Supplier
                        </label>
                        <input
                            id="supplier"
                            type="text"
                            name="supplier"
                            value="{{ old('supplier') }}"
                            placeholder="Supplier name"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >
                    </div>
                </div>
            </section>

            {{-- Amount and cost --}}
            <section>
                <h2 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Amount and cost
                </h2>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="amount" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Amount
                        </label>
                        <input
                            id="amount"
                            type="number"
                            name="amount"
                            value="{{ old('amount') }}"
                            step="0.01"
                            min="1"
                            placeholder="1"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                        >
                        <p class="mt-1.5 text-xs text-slate-400">Amount of items received, e.g. 5 kg of cotton.</p>
                    </div>

                    <div>
                        <label for="unit_cost" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Unit cost
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm text-slate-400">ETB</span>
                            <input
                                id="unit_cost"
                                type="number"
                                name="unit_cost"
                                value="{{ old('unit_cost') }}"
                                step="0.01"
                                min="0"
                                placeholder="0.00"
                                class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-14 pr-3.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                                required
                            >
                        </div>
                    </div>
                </div>
            </section>

            {{-- Submit --}}
            <footer class="border-t border-slate-200 pt-6">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500/40 active:scale-[0.99]"
                >
                    Register stock
                </button>
            </footer>
        </form>

    </div>

    {{-- QR scanner modal --}}
    <div
        id="qr-scan-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="qr-scan-title"
    >
        <div class="w-full max-w-md overflow-hidden rounded-xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 id="qr-scan-title" class="text-sm font-semibold text-slate-900">Scan QR code</h2>
                    <p class="text-xs text-slate-500">Point your camera at the QR code.</p>
                </div>
                <button
                    type="button"
                    id="qr-scan-close"
                    class="rounded-md px-2 py-1 text-lg leading-none text-slate-400 transition hover:text-slate-600"
                    aria-label="Close scanner"
                >×</button>
            </div>

            <div class="p-5">
                <div id="qr-reader" class="mx-auto w-full max-w-[280px] overflow-hidden rounded-lg bg-slate-950"></div>
                <p id="qr-scan-error" class="mt-3 hidden text-center text-xs text-red-600">
                    Unable to access the camera. Check permissions or use a secure (HTTPS) connection.
                </p>
            </div>
        </div>
    </div>

@vite(['resources/js/itemstock_qr.js'])

@endsection
