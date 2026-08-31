@extends('layouts.app')

@section('title', 'Financial Transactions')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">

        {{-- Header --}}
        <header class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">Financial Transactions</h1>
                <p class="mt-0.5 text-sm text-slate-500">Record and manage operational expenses.</p>
            </div>
            <div class="flex items-center gap-3">
                <a
                    href="{{ route('finance.report') }}"
                    class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-green-300 hover:text-green-700"
                >
                    Monthly Report
                </a>
                <a
                    href="{{ route('finance.create') }}"
                    class="rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700"
                >
                    Record Transaction
                </a>
            </div>
        </header>

        {{-- Filters --}}
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <form method="GET" action="{{ route('finance.index') }}" class="flex flex-wrap items-end gap-3">
                <div>
                    <label for="month" class="mb-1 block text-xs font-medium uppercase tracking-wider text-slate-400">Month</label>
                    <input
                        id="month"
                        type="month"
                        name="month"
                        value="{{ $filters['month'] }}"
                        class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                    >
                </div>
                <div>
                    <label for="category" class="mb-1 block text-xs font-medium uppercase tracking-wider text-slate-400">Category</label>
                    <select
                        id="category"
                        name="category"
                        class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                    >
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @if((string) $filters['category'] === (string) $category->id) selected @endif>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">
                    Filter
                </button>
                <a href="{{ route('finance.index') }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-600 transition hover:border-green-300 hover:text-green-700">
                    Clear
                </a>
            </form>
        </div>

        {{-- Summary --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Filtered total expenses</p>
                <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ number_format($totalExpenses, 2) }} ETB</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Transactions</p>
                <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ $transactions->total() }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Current month</p>
                <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ now()->format('M Y') }}</p>
            </div>
        </div>

        {{-- Table --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            @if ($transactions->isEmpty())
                <div class="px-5 py-16 text-center">
                    <p class="text-sm text-slate-500">No transactions for the selected filters. Click "Record Transaction" to add one.</p>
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
                                <th class="px-5 py-3 font-medium">Method</th>
                                <th class="px-5 py-3 text-right font-medium">Amount</th>
                                <th class="px-5 py-3 text-right font-medium">Actions</th>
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
                                        @if ($transaction->attachment)
                                            <a
                                                href="{{ route('finance.attachment', $transaction) }}"
                                                target="_blank"
                                                class="text-xs font-medium text-green-700 hover:underline"
                                            >Document</a>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3 font-mono text-xs text-slate-500">{{ $transaction->reference_number ?: '—' }}</td>
                                    <td class="px-5 py-3 capitalize text-slate-600">{{ str_replace('_', ' ', $transaction->payment_method) }}</td>
                                    <td class="px-5 py-3 text-right font-semibold text-slate-900">{{ number_format((float) $transaction->amount, 2) }} ETB</td>
                                    <td class="px-5 py-3">
                                        <div class="flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('finance.edit', $transaction) }}"
                                                class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:border-green-300 hover:text-green-700"
                                            >Edit</a>
                                            <button
                                                type="button"
                                                class="delete-transaction-button inline-flex items-center rounded-md border border-red-200 bg-white px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50"
                                                data-transaction-id="{{ $transaction->id }}"
                                                data-transaction-label="{{ $transaction->category?->name ?? 'transaction' }} · {{ $transaction->transaction_date?->format('M j, Y') }}"
                                            >Delete</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>

    </div>

    {{-- Delete transaction modal (two-step) --}}
    <div
        id="delete-transaction-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-transaction-title"
    >
        <div class="w-full max-w-md overflow-hidden rounded-xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <div>
                    <h2 id="delete-transaction-title" class="text-sm font-semibold text-slate-900">Delete Transaction</h2>
                </div>
                <button type="button" class="close-modal rounded-md px-2 py-1 text-lg leading-none text-slate-400 transition hover:text-slate-600" aria-label="Close">×</button>
            </div>

            <form id="delete-transaction-form" method="POST" action="" class="px-6 py-6">
                @csrf
                @method('DELETE')

                {{-- Step 1: warning --}}
                <div id="delete-transaction-step-warning">
                    <div class="flex items-start gap-3 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-sm font-bold text-amber-100">!</span>
                        <div>
                            <p class="text-sm font-semibold text-amber-800">You are about to permanently delete a transaction</p>
                            <p class="mt-0.5 text-sm text-amber-700">
                                This will remove the transaction for
                                <strong id="delete-transaction-label"></strong>.
                            </p>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" class="close-modal rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-green-300 hover:text-green-700">
                            Cancel
                        </button>
                        <button type="button" id="delete-transaction-warning-delete" class="rounded-md bg-red-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                            Delete
                        </button>
                    </div>
                </div>

                {{-- Step 2: enter password --}}
                <div id="delete-transaction-step-password" class="hidden">
                    <p class="text-sm text-slate-600">Enter your password to confirm deletion.</p>
                    <input
                        id="delete_transaction_password_input"
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        placeholder="Your password"
                        class="mt-4 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-red-500 focus:ring-2 focus:ring-red-500/20"
                        required
                    >
                    <div class="mt-6 flex justify-between gap-3">
                        <button type="button" id="delete-transaction-password-back" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-red-300 hover:text-red-700">
                            Back
                        </button>
                        <button type="submit" class="rounded-md bg-red-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                            Delete transaction
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            function openModal(id) {
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.remove('hidden');
                el.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }

            function closeModal(el) {
                el.classList.add('hidden');
                el.classList.remove('flex');
                document.body.style.overflow = '';
            }

            document.querySelectorAll('.close-modal').forEach((btn) => {
                btn.addEventListener('click', () => closeModal(btn.closest('[role=dialog]')));
            });

            function resetDeleteFlow() {
                document.getElementById('delete-transaction-step-warning').classList.remove('hidden');
                document.getElementById('delete-transaction-step-password').classList.add('hidden');
                document.getElementById('delete_transaction_password_input').value = '';
            }

            document.querySelectorAll('.delete-transaction-button').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const id = btn.getAttribute('data-transaction-id');
                    const label = btn.getAttribute('data-transaction-label');

                    document.getElementById('delete-transaction-form').action =
                        "{{ route('finance.index') }}".replace(/\/$/, '') + '/' + id;

                    document.getElementById('delete-transaction-label').textContent = label;

                    resetDeleteFlow();
                    openModal('delete-transaction-modal');
                });
            });

            document.getElementById('delete-transaction-warning-delete')?.addEventListener('click', () => {
                document.getElementById('delete-transaction-step-warning').classList.add('hidden');
                document.getElementById('delete-transaction-step-password').classList.remove('hidden');
                openModal('delete-transaction-modal');
            });

            document.getElementById('delete-transaction-password-back')?.addEventListener('click', () => {
                document.getElementById('delete-transaction-step-password').classList.add('hidden');
                document.getElementById('delete-transaction-step-warning').classList.remove('hidden');
            });
        })();
    </script>
@endsection
