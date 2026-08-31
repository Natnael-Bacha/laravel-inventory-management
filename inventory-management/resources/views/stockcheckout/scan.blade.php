@extends('layouts.app')

@section('title', 'Checkout Stock')

@section('content')
    <div class="mx-auto w-full max-w-2xl">

        {{-- Page header --}}
        <header class="border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">Checkout Stock</h1>
                <p class="mt-0.5 text-sm text-slate-500">Scan a QR code to look up stock, then approve the checkout.</p>
            </div>
        </header>

        {{-- QR lookup --}}
        <section class="mt-8">
            <h2 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Look up stock</h2>
            <div class="flex flex-col gap-3 sm:flex-row">
                <input
                    id="checkout-qr-input"
                    type="text"
                    inputmode="text"
                    autocomplete="off"
                    data-lookup-url="{{ route('checkout.lookup') }}"
                    placeholder="Paste a QR code value or scan it below"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                >
                <button
                    type="button"
                    id="qr-scan-button"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:border-green-300 hover:text-green-700"
                >
                    Scan QR
                </button>
            </div>
            <p id="checkout-message" class="mt-3 hidden text-sm"></p>

            <button
                type="submit"
                form="checkout-approve-form"
                id="checkout-submit"
                class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-green-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500/40 active:scale-[0.99] disabled:cursor-not-allowed disabled:bg-slate-300 disabled:text-slate-500 sm:w-auto"
                disabled
            >
                Approve checkout
            </button>
        </section>

        {{-- Result / approve card --}}
        <section id="checkout-result" class="mt-8 hidden">
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <div class="flex items-center justify-between">
                        <h2 id="checkout-item-name" class="text-sm font-semibold text-slate-900"></h2>
                        <span id="checkout-status-badge" class="rounded-full px-2.5 py-1 text-xs font-semibold"></span>
                    </div>
                    <p id="checkout-item-category" class="mt-0.5 text-xs text-slate-500"></p>
                </div>

                <dl class="grid grid-cols-2 gap-x-5 gap-y-4 px-5 py-4 sm:grid-cols-3">
                    <div>
                        <dt class="text-xs text-slate-400">Amount</dt>
                        <dd id="checkout-amount" class="mt-0.5 text-sm font-medium text-slate-900"></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400">Unit cost</dt>
                        <dd id="checkout-unit-cost" class="mt-0.5 text-sm font-medium text-slate-900"></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400">Supplier</dt>
                        <dd id="checkout-supplier" class="mt-0.5 text-sm font-medium text-slate-900"></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400">Received</dt>
                        <dd id="checkout-received-date" class="mt-0.5 text-sm font-medium text-slate-900"></dd>
                    </div>
                </dl>

                <form
                    id="checkout-approve-form"
                    method="POST"
                    action="{{ route('checkout.approve') }}"
                    class="border-t border-slate-100 px-5 py-5"
                >
                    @csrf
                    <input type="hidden" id="checkout-item-stock-id" name="item_stock_id">
                    <input type="hidden" id="checkout-qr-code-id" name="qr_code_id">

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="checkout_date" class="mb-1.5 block text-sm font-medium text-slate-700">
                                Checkout date
                            </label>
                            <input
                                id="checkout_date"
                                type="date"
                                name="checkout_date"
                                value="{{ old('checkout_date', date('Y-m-d')) }}"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            >
                        </div>
                        <div>
                            <label for="notes" class="mb-1.5 block text-sm font-medium text-slate-700">
                                Notes
                            </label>
                            <input
                                id="notes"
                                type="text"
                                name="notes"
                                value="{{ old('notes') }}"
                                placeholder="Optional notes"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            >
                        </div>
                    </div>
                </form>
            </div>
        </section>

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

@vite(['resources/js/checkout_qr.js'])

@endsection
