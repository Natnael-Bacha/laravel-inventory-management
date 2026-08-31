@extends('layouts.app')

@section('title', 'Edit Financial Transaction')

@section('content')
    <div class="mx-auto w-full max-w-2xl">

        {{-- Page header --}}
        <header class="flex items-end justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">Edit Financial Transaction</h1>
                <p class="mt-0.5 text-sm text-slate-500">Update the details of this recorded cost.</p>
            </div>
            <a
                href="{{ route('finance.index') }}"
                class="inline-flex shrink-0 items-center gap-1.5 rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-green-300 hover:text-green-700"
            >
                &larr; Back to Finances
            </a>
        </header>

        <form
            method="POST"
            action="{{ route('finance.update', $transaction) }}"
            enctype="multipart/form-data"
            class="mt-8 space-y-8"
        >
            @csrf
            @method('PUT')

            {{-- Transaction details --}}
            <section>
                <h2 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Transaction details
                </h2>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="finance_category_id" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Cost category
                        </label>
                        <select
                            id="finance_category_id"
                            name="finance_category_id"
                            class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                            autofocus
                        >
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @if((string) old('finance_category_id', $transaction->finance_category_id) === (string) $category->id) selected @endif>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <p id="other-hint" class="mt-1.5 hidden text-xs text-slate-500">
                            You selected "Other". Enter a manual description of this cost below.
                        </p>
                    </div>

                    <div>
                        <label for="amount" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Amount
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm text-slate-400">ETB</span>
                            <input
                                id="amount"
                                type="number"
                                name="amount"
                                value="{{ old('amount', $transaction->amount) }}"
                                step="0.01"
                                min="0"
                                placeholder="0.00"
                                class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-14 pr-3.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                                required
                            >
                        </div>
                    </div>

                    <div>
                        <label for="transaction_date" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Date
                        </label>
                        <input
                            id="transaction_date"
                            type="date"
                            name="transaction_date"
                            value="{{ old('transaction_date', $transaction->transaction_date?->toDateString()) }}"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                        >
                    </div>

                    <div class="sm:col-span-2">
                        <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Description / Reference
                        </label>
                        <textarea
                            id="description"
                            name="description"
                            rows="3"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                        >{{ old('description', $transaction->description) }}</textarea>
                    </div>

                    <div>
                        <label for="reference_number" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Reference number
                        </label>
                        <input
                            id="reference_number"
                            type="text"
                            name="reference_number"
                            value="{{ old('reference_number', $transaction->reference_number) }}"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >
                    </div>

                    <div>
                        <label for="payment_method" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Payment method
                        </label>
                        <select
                            id="payment_method"
                            name="payment_method"
                            class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                        >
                            <option value="cash" @if(old('payment_method', $transaction->payment_method) === 'cash') selected @endif>Cash</option>
                            <option value="bank" @if(old('payment_method', $transaction->payment_method) === 'bank') selected @endif>Bank</option>
                            <option value="mobile" @if(old('payment_method', $transaction->payment_method) === 'mobile') selected @endif>Mobile money</option>
                            <option value="other" @if(old('payment_method', $transaction->payment_method) === 'other') selected @endif>Other</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="attachment" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Supporting document
                        </label>
                        <input
                            id="attachment"
                            type="file"
                            name="attachment"
                            accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.bmp,.svg,.avif,.tif,.tiff,.doc,.docx,.xls,.xlsx"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition file:mr-3 file:rounded-md file:border-0 file:bg-green-50 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-green-700 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >
                        @if ($transaction->attachment)
                            <p class="mt-1.5 text-xs text-slate-500">
                                Current document:
                                <a
                                    href="{{ route('finance.attachment', $transaction) }}"
                                    target="_blank"
                                    class="font-medium text-green-700 hover:underline"
                                >View file</a>
                                <span class="text-slate-400">— upload a new one to replace it.</span>
                            </p>
                        @else
                            <p class="mt-1.5 text-xs text-slate-400">Optional. PDF, image, or Office document up to 2&nbsp;MB.</p>
                        @endif
                    </div>
                </div>
            </section>

            {{-- Submit --}}
            <footer class="border-t border-slate-200 pt-6">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500/40 active:scale-[0.99]"
                >
                    Save changes
                </button>
            </footer>
        </form>

    </div>

    <script>
        (function () {
            const categorySelect = document.getElementById('finance_category_id');
            const otherHint = document.getElementById('other-hint');
            const otherId = @json($otherCategory ? $otherCategory->id : null);

            function syncHint() {
                const isOther = categorySelect.value === String(otherId);
                otherHint.classList.toggle('hidden', !isOther);
            }

            if (categorySelect) {
                categorySelect.addEventListener('change', syncHint);
                syncHint();

                const descLabel = document.querySelector('label[for="description"]');
                if (descLabel) {
                    categorySelect.addEventListener('change', () => {
                        const isOther = categorySelect.value === String(otherId);
                        descLabel.textContent = isOther ? 'Manual cost description' : 'Description / Reference';
                    });
                }
            }
        })();
    </script>
@endsection
