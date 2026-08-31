@extends('layouts.app')

@section('title', 'Item Stock')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">

        {{-- Header --}}
        <header class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">Item Stock</h1>
                <p class="mt-0.5 text-sm text-slate-500">Manage registered stock units.</p>
            </div>
            <a
                href="{{ route('itemstock.register') }}"
                class="inline-flex items-center gap-2 rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700"
            >
                Register Stock
            </a>
        </header>

        {{-- Stock table --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            @if ($stocks->isEmpty())
                <div class="px-5 py-16 text-center">
                    <p class="text-sm text-slate-500">No stock units yet. Click "Register Stock" to add the first one.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="px-5 py-3 font-medium">Item</th>
                                <th class="px-5 py-3 font-medium">Code</th>
                                <th class="px-5 py-3 font-medium">Amount</th>
                                <th class="px-5 py-3 font-medium">Unit cost</th>
                                <th class="px-5 py-3 font-medium">Total cost</th>
                                <th class="px-5 py-3 font-medium">Received</th>
                                <th class="px-5 py-3 font-medium">Status</th>
                                <th class="px-5 py-3 text-right font-medium">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($stocks as $stock)
                                <tr class="transition hover:bg-slate-50">
                                    <td class="px-5 py-3">
                                        <p class="font-medium text-slate-900">{{ $stock->item->name ?? 'Unknown item' }}</p>
                                        @if ($stock->item?->category)
                                            <p class="text-xs text-slate-500">{{ $stock->item->category->name }}</p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3">
                                        @php
                                            $scanned = $stock->qr_code;
                                            $token = basename(parse_url($scanned, PHP_URL_PATH) ?? $scanned);
                                            $qrDisplayCode = $qrCodeLookup[$scanned] ?? $qrCodeLookup[$token] ?? null;
                                        @endphp
                                        @if ($qrDisplayCode)
                                            <span class="font-mono text-sm font-semibold text-green-700">{{ $qrDisplayCode }}</span>
                                        @else
                                            <span class="font-mono text-sm text-slate-400">{{ $scanned ?: '—' }}</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3 text-slate-600">{{ number_format((float) $stock->amount, 2) }}</td>
                                    <td class="px-5 py-3 text-slate-600">{{ number_format((float) $stock->unit_cost, 2) }} ETB</td>
                                    <td class="px-5 py-3 font-medium text-slate-900">
                                        {{ number_format((float) $stock->amount * (float) $stock->unit_cost, 2) }} ETB
                                    </td>
                                    <td class="px-5 py-3">
                                        <p class="text-slate-700">{{ $stock->supplier ?? '—' }}</p>
                                        <p class="text-xs text-slate-400">
                                            {{ $stock->received_date?->format('M j, Y') ?: '—' }}{{ $stock->received_by ? ' · ' . $stock->received_by : '' }}
                                        </p>
                                    </td>
                                    <td class="px-5 py-3">
                                        <p class="text-sm capitalize text-slate-700">
                                            {{ str_replace('_', ' ', $stock->status) }}
                                        </p>
                                    </td>
                                    <td class="px-5 py-3">
                                        <div class="flex items-center justify-end gap-2">
                                            @php
                                                $stockPayload = [
                                                    'id' => $stock->id,
                                                    'item_id' => $stock->item_id,
                                                    'qr_code' => $stock->qr_code,
                                                    'amount' => $stock->amount,
                                                    'unit_cost' => $stock->unit_cost,
                                                    'supplier' => $stock->supplier,
                                                    'received_date' => $stock->received_date?->toDateString(),
                                                    'received_by' => $stock->received_by,
                                                    'status' => $stock->status,
                                                ];
                                            @endphp
                                            <button
                                                type="button"
                                                class="edit-stock-button inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:border-green-300 hover:text-green-700"
                                                data-stock='@json($stockPayload)'
                                            >
                                                Edit
                                            </button>
                                            <button
                                                type="button"
                                                class="delete-stock-button inline-flex items-center rounded-md border border-red-200 bg-white px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50"
                                                data-stock-id="{{ $stock->id }}"
                                                data-stock-item="{{ $stock->item->name ?? 'Unknown item' }}"
                                            >
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $stocks->links() }}
                </div>
            @endif
        </div>

    </div>

    {{-- Edit item stock modal --}}
    <div
        id="edit-stock-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="edit-stock-title"
    >
        <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <div>
                    <h2 id="edit-stock-title" class="text-sm font-semibold text-slate-900">Edit Stock Unit</h2>
                    <p class="text-xs text-slate-500">Update the details of this stock unit.</p>
                </div>
                <button
                    type="button"
                    class="close-modal rounded-md px-2 py-1 text-lg leading-none text-slate-400 transition hover:text-slate-600"
                    aria-label="Close"
                >×</button>
            </div>

            <form
                id="edit-stock-form"
                method="POST"
                action=""
                class="px-6 py-6"
            >
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="edit_item_id" class="mb-1.5 block text-sm font-medium text-slate-700">Item</label>
                        <select
                            id="edit_item_id"
                            name="item_id"
                            class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                        >
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->name }}{{ $item->category ? ' — ' . $item->category->name : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="edit_qr_code" class="mb-1.5 block text-sm font-medium text-slate-700">QR code</label>
                        <input
                            id="edit_qr_code"
                            type="text"
                            name="qr_code"
                            placeholder="Paste the QR code value"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 font-mono text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                        >
                    </div>

                    <div>
                        <label for="edit_amount" class="mb-1.5 block text-sm font-medium text-slate-700">Amount</label>
                        <input
                            id="edit_amount"
                            type="number"
                            name="amount"
                            step="0.01"
                            min="1"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                        >
                    </div>

                    <div>
                        <label for="edit_unit_cost" class="mb-1.5 block text-sm font-medium text-slate-700">Unit cost</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm text-slate-400">ETB</span>
                            <input
                                id="edit_unit_cost"
                                type="number"
                                name="unit_cost"
                                step="0.01"
                                min="0"
                                placeholder="0.00"
                                class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-14 pr-3.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                                required
                            >
                        </div>
                    </div>

                    <div>
                        <label for="edit_received_date" class="mb-1.5 block text-sm font-medium text-slate-700">Received date</label>
                        <input
                            id="edit_received_date"
                            type="date"
                            name="received_date"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >
                    </div>

                    <div>
                        <label for="edit_received_by" class="mb-1.5 block text-sm font-medium text-slate-700">Received by</label>
                        <input
                            id="edit_received_by"
                            type="text"
                            name="received_by"
                            placeholder="Name of the receiver"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >
                    </div>

                    <div>
                        <label for="edit_supplier" class="mb-1.5 block text-sm font-medium text-slate-700">Supplier</label>
                        <input
                            id="edit_supplier"
                            type="text"
                            name="supplier"
                            placeholder="Supplier name"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >
                    </div>

                    <div>
                        <label for="edit_status" class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
                        <select
                            id="edit_status"
                            name="status"
                            class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >
                            <option value="in_stock">In stock</option>
                            <option value="sold_out">Sold out</option>
                            <option value="damaged">Damaged</option>
                        </select>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-5">
                    <button type="button" class="close-modal rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-green-300 hover:text-green-700">
                        Cancel
                    </button>
                    <button type="submit" class="rounded-md bg-green-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-green-700">
                        Save changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete stock modal (two-step) --}}
    <div
        id="delete-stock-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-stock-title"
    >
        <div class="w-full max-w-md overflow-hidden rounded-xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <div>
                    <h2 id="delete-stock-title" class="text-sm font-semibold text-slate-900">Delete Stock Unit</h2>
                </div>
                <button type="button" class="close-modal rounded-md px-2 py-1 text-lg leading-none text-slate-400 transition hover:text-slate-600" aria-label="Close">×</button>
            </div>

            <form
                id="delete-stock-form"
                method="POST"
                action=""
                class="px-6 py-6"
            >
                @csrf
                @method('DELETE')

                {{-- Step 1: warning --}}
                <div id="delete-stock-step-warning">
                    <div class="flex items-start gap-3 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-sm font-bold text-amber-100">!</span>
                        <div>
                            <p class="text-sm font-semibold text-amber-800">You are about to permanently delete a stock unit</p>
                            <p class="mt-0.5 text-sm text-amber-700">
                                This will remove the stock unit for
                                <strong id="delete-stock-item-label"></strong> and any related checkout records.
                            </p>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" class="close-modal rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-green-300 hover:text-green-700">
                            Cancel
                        </button>
                        <button type="button" id="delete-stock-warning-delete" class="rounded-md bg-red-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                            Delete
                        </button>
                    </div>
                </div>

                {{-- Step 2: enter password --}}
                <div id="delete-stock-step-password" class="hidden">
                    <p class="text-sm text-slate-600">Enter your password to confirm deletion.</p>
                    <input
                        id="delete_stock_password_input"
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        placeholder="Your password"
                        class="mt-4 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-red-500 focus:ring-2 focus:ring-red-500/20"
                        required
                    >
                    <div class="mt-6 flex justify-between gap-3">
                        <button type="button" id="delete-stock-password-back" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-red-300 hover:text-red-700">
                            Back
                        </button>
                        <button type="submit" class="rounded-md bg-red-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                            Delete stock
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            function openStockModal(id) {
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.remove('hidden');
                el.classList.add('flex');
                document.body.style.overflow = 'hidden';
                const input = el.querySelector('input:not([type=hidden])');
                if (input && !input.closest('.hidden')) setTimeout(() => input.focus(), 50);
            }

            function closeStockModal(el) {
                el.classList.add('hidden');
                el.classList.remove('flex');
                document.body.style.overflow = '';
            }

            document.querySelectorAll('.close-modal').forEach((btn) => {
                btn.addEventListener('click', () => closeStockModal(btn.closest('[role=dialog]')));
            });

            // Edit: populate form from the row's data.
            document.querySelectorAll('.edit-stock-button').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const data = JSON.parse(btn.getAttribute('data-stock'));

                    document.getElementById('edit-stock-form').action =
                        "{{ route('itemstock.index') }}".replace(/\/$/, '') + '/' + data.id;

                    document.getElementById('edit_item_id').value = data.item_id;
                    document.getElementById('edit_qr_code').value = data.qr_code;
                    document.getElementById('edit_amount').value = data.amount;
                    document.getElementById('edit_unit_cost').value = data.unit_cost;
                    document.getElementById('edit_received_date').value = data.received_date || '';
                    document.getElementById('edit_received_by').value = data.received_by || '';
                    document.getElementById('edit_supplier').value = data.supplier || '';
                    document.getElementById('edit_status').value = data.status;

                    openStockModal('edit-stock-modal');
                });
            });

            // Delete: two-step confirmation.
            function resetDeleteStockFlow() {
                document.getElementById('delete-stock-step-warning').classList.remove('hidden');
                document.getElementById('delete-stock-step-password').classList.add('hidden');
                document.getElementById('delete_stock_password_input').value = '';
            }

            document.querySelectorAll('.delete-stock-button').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const id = btn.getAttribute('data-stock-id');
                    const itemName = btn.getAttribute('data-stock-item');

                    document.getElementById('delete-stock-form').action =
                        "{{ route('itemstock.index') }}".replace(/\/$/, '') + '/' + id;

                    document.getElementById('delete-stock-item-label').textContent = itemName;

                    resetDeleteStockFlow();

                    openStockModal('delete-stock-modal');
                });
            });

            document.getElementById('delete-stock-warning-delete')?.addEventListener('click', () => {
                document.getElementById('delete-stock-step-warning').classList.add('hidden');
                document.getElementById('delete-stock-step-password').classList.remove('hidden');
                openStockModal('delete-stock-modal');
            });

            document.getElementById('delete-stock-password-back')?.addEventListener('click', () => {
                document.getElementById('delete-stock-step-password').classList.add('hidden');
                document.getElementById('delete-stock-step-warning').classList.remove('hidden');
            });
        })();
    </script>
@endsection