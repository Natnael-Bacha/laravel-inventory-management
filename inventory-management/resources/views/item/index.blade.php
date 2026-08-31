@extends('layouts.app')

@section('title', 'Items')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">

        {{-- Header --}}
        <header class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">Items</h1>
                <p class="mt-0.5 text-sm text-slate-500">Manage the items in your catalog.</p>
            </div>
            <button
                type="button"
                id="register-item-button"
                class="inline-flex items-center gap-2 rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700"
            >
                Register Item
            </button>
        </header>

        {{-- Items table --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            @if ($items->isEmpty())
                <div class="px-5 py-16 text-center">
                    <p class="text-sm text-slate-500">No items yet. Click "Register Item" to add your first item.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="px-5 py-3 font-medium">Item</th>
                                <th class="px-5 py-3 font-medium">Unit</th>
                                <th class="px-5 py-3 font-medium">Selling price</th>
                                <th class="px-5 py-3 font-medium">Stock records</th>
                                <th class="px-5 py-3 font-medium">Status</th>
                                <th class="px-5 py-3 text-right font-medium">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($items as $item)
                                <tr class="transition hover:bg-slate-50" data-item-id="{{ $item->id }}">
                                    <td class="px-5 py-3">
                                        <p class="font-medium text-slate-900">{{ $item->name }}</p>
                                        @if ($item->category)
                                            <p class="text-xs text-slate-500">{{ $item->category->name }}</p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3 text-slate-600">{{ $item->unit }}</td>
                                    <td class="px-5 py-3 font-medium text-slate-900">
                                        {{ number_format((float) $item->selling_price, 2) }} ETB
                                    </td>
                                    <td class="px-5 py-3 text-slate-600">{{ $item->stock_count }}</td>
                                    <td class="px-5 py-3">
                                        @php
                                            $statusBadge = $item->status === 'active'
                                                ? 'bg-green-50 text-green-700'
                                                : 'bg-slate-100 text-slate-600';
                                        @endphp
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusBadge }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3">
                                        <div class="flex items-center justify-end gap-2">
                                            @php
                                                $itemPayload = [
                                                    'id' => $item->id,
                                                    'name' => $item->name,
                                                    'category_id' => $item->category_id,
                                                    'description' => $item->description,
                                                    'unit' => $item->unit,
                                                    'selling_price' => $item->selling_price,
                                                    'status' => $item->status,
                                                    'has_stock' => $item->stock_count > 0,
                                                    'stock_count' => $item->stock_count,
                                                ];
                                            @endphp
                                            <button
                                                type="button"
                                                class="edit-item-button inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:border-green-300 hover:text-green-700"
                                                data-item='@json($itemPayload)'
                                            >
                                                Edit
                                            </button>
                                            <button
                                                type="button"
                                                class="delete-item-button inline-flex items-center rounded-md border border-red-200 bg-white px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50"
                                                data-item-id="{{ $item->id }}"
                                                data-item-name="{{ $item->name }}"
                                                data-has-stock="{{ $item->stock_count > 0 ? '1' : '0' }}"
                                                data-stock-count="{{ $item->stock_count }}"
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
                    {{ $items->links() }}
                </div>
            @endif
        </div>

    </div>

    {{-- Register item modal --}}
    <div
        id="register-item-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="register-item-title"
    >
        <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <div>
                    <h2 id="register-item-title" class="text-sm font-semibold text-slate-900">Register Item</h2>
                    <p class="text-xs text-slate-500">Add a new item to the catalog.</p>
                </div>
                <button
                    type="button"
                    class="close-modal rounded-md px-2 py-1 text-lg leading-none text-slate-400 transition hover:text-slate-600"
                    aria-label="Close"
                >×</button>
            </div>

            <form
                method="POST"
                action="{{ route('items.store') }}"
                class="px-6 py-6"
            >
                @csrf
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="create_name" class="mb-1.5 block text-sm font-medium text-slate-700">Item name</label>
                        <input
                            id="create_name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Cotton Fabric"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                            autofocus
                        >
                    </div>
                    <div>
                        <label for="create_category_id" class="mb-1.5 block text-sm font-medium text-slate-700">Category</label>
                        <select
                            id="create_category_id"
                            name="category_id"
                            class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                        >
                            <option value="" disabled @if(!old('category_id')) selected @endif>Select a category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @if(old('category_id') == $category->id) selected @endif>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="create_description" class="mb-1.5 block text-sm font-medium text-slate-700">Description</label>
                        <textarea
                            id="create_description"
                            name="description"
                            rows="3"
                            placeholder="Brief description of the item"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label for="create_unit" class="mb-1.5 block text-sm font-medium text-slate-700">Unit</label>
                        <select
                            id="create_unit"
                            name="unit"
                            class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                        >
                            <option value="" disabled @if(!old('unit')) selected @endif>Select a unit</option>
                            @foreach (config('units.item') as $unit)
                                <option value="{{ $unit }}" @if(old('unit') === $unit) selected @endif>{{ $unit }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="create_selling_price" class="mb-1.5 block text-sm font-medium text-slate-700">Selling price</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm text-slate-400">ETB</span>
                            <input
                                id="create_selling_price"
                                type="number"
                                name="selling_price"
                                value="{{ old('selling_price') }}"
                                step="0.01"
                                min="0"
                                placeholder="0.00"
                                class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-14 pr-3.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                                required
                            >
                        </div>
                    </div>

                    <div>
                        <label for="create_status" class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
                        <select
                            id="create_status"
                            name="status"
                            class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >
                            <option value="active" @if(old('status', 'active') === 'active') selected @endif>Active</option>
                            <option value="discontinued" @if(old('status') === 'discontinued') selected @endif>Discontinued</option>
                        </select>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-5">
                    <button type="button" class="close-modal rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-green-300 hover:text-green-700">
                        Cancel
                    </button>
                    <button type="submit" class="rounded-md bg-green-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-green-700">
                        Register item
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit item modal --}}
    <div
        id="edit-item-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="edit-item-title"
    >
        <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <div>
                    <h2 id="edit-item-title" class="text-sm font-semibold text-slate-900">Edit Item</h2>
                    <p class="text-xs text-slate-500">Update the details of this item.</p>
                </div>
                <button
                    type="button"
                    class="close-modal rounded-md px-2 py-1 text-lg leading-none text-slate-400 transition hover:text-slate-600"
                    aria-label="Close"
                >×</button>
            </div>

            <form
                id="edit-item-form"
                method="POST"
                action=""
                class="px-6 py-6"
            >
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="edit_name" class="mb-1.5 block text-sm font-medium text-slate-700">Item name</label>
                        <input id="edit_name" type="text" name="name" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20" required>
                    </div>
                    <div>
                        <label for="edit_category_id" class="mb-1.5 block text-sm font-medium text-slate-700">Category</label>
                        <select id="edit_category_id" name="category_id" class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="edit_description" class="mb-1.5 block text-sm font-medium text-slate-700">Description</label>
                        <textarea id="edit_description" name="description" rows="3" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"></textarea>
                    </div>

                    <div>
                        <label for="edit_unit" class="mb-1.5 block text-sm font-medium text-slate-700">Unit</label>
                        <select id="edit_unit" name="unit" class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20" required>
                            @foreach (config('units.item') as $unit)
                                <option value="{{ $unit }}">{{ $unit }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="edit_selling_price" class="mb-1.5 block text-sm font-medium text-slate-700">Selling price</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm text-slate-400">ETB</span>
                            <input id="edit_selling_price" type="number" name="selling_price" step="0.01" min="0" placeholder="0.00" class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-14 pr-3.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20" required>
                        </div>
                    </div>

                    <div>
                        <label for="edit_status" class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
                        <select id="edit_status" name="status" class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20">
                            <option value="active">Active</option>
                            <option value="discontinued">Discontinued</option>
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

    {{-- Delete item modal (two-step) --}}
    <div
        id="delete-item-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-item-title"
    >
        <div class="w-full max-w-md overflow-hidden rounded-xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <div>
                    <h2 id="delete-item-title" class="text-sm font-semibold text-slate-900">Delete Item</h2>
                </div>
                <button type="button" class="close-modal rounded-md px-2 py-1 text-lg leading-none text-slate-400 transition hover:text-slate-600" aria-label="Close">×</button>
            </div>

            <form
                id="delete-item-form"
                method="POST"
                action=""
                class="px-6 py-6"
            >
                @csrf
                @method('DELETE')

                {{-- Step 1: warning --}}
                <div id="delete-step-warning">
                    <div id="delete-warning-stock" class="flex items-start gap-3 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-sm font-bold text-amber-100">!</span>
                        <div>
                            <p class="text-sm font-semibold text-amber-800">This item has associated stock</p>
                            <p class="mt-0.5 text-sm text-amber-700">
                                <strong id="delete-item-name-label"></strong> has
                                <strong id="delete-stock-count"></strong> stock record(s).
                                Deleting it will permanently remove those records.
                            </p>
                        </div>
                    </div>
                    <div id="delete-warning-simple" class="hidden items-start gap-3 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-sm font-bold text-slate-400">!</span>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">
                                You are about to permanently delete <strong id="delete-simple-name"></strong>.
                            </p>
                            <p class="mt-0.5 text-sm text-slate-600">This action cannot be undone.</p>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" class="close-modal rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-green-300 hover:text-green-700">
                            Cancel
                        </button>
                        <button type="button" id="delete-warning-delete" class="rounded-md bg-red-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                            Delete
                        </button>
                    </div>
                </div>

                {{-- Step 2: enter password --}}
                <div id="delete-step-password" class="hidden">
                    <p class="text-sm text-slate-600">Enter your password to confirm deletion.</p>
                    <input
                        id="delete_password_input"
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        placeholder="Your password"
                        class="mt-4 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-red-500 focus:ring-2 focus:ring-red-500/20"
                        required
                    >
                    <div class="mt-6 flex justify-between gap-3">
                        <button type="button" id="delete-password-back" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-red-300 hover:text-red-700">
                            Back
                        </button>
                        <button type="submit" class="rounded-md bg-red-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                            Delete item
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
                const input = el.querySelector('input:not([type=hidden])');
                if (input && !input.closest('.hidden')) setTimeout(() => input.focus(), 50);
            }

            function closeModal(el) {
                el.classList.add('hidden');
                el.classList.remove('flex');
                document.body.style.overflow = '';
            }

            document.querySelectorAll('.close-modal').forEach((btn) => {
                btn.addEventListener('click', () => closeModal(btn.closest('[role=dialog]')));
            });

            document.getElementById('register-item-button')?.addEventListener('click', () => {
                openModal('register-item-modal');
            });

            // Edit: populate form from the row's data.
            document.querySelectorAll('.edit-item-button').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const data = JSON.parse(btn.getAttribute('data-item'));

                    document.getElementById('edit-item-form').action =
                        "{{ route('items.index') }}".replace(/\/$/, '') + '/' + data.id;

                    document.getElementById('edit_name').value = data.name;
                    document.getElementById('edit_category_id').value = data.category_id;
                    document.getElementById('edit_description').value = data.description || '';
                    document.getElementById('edit_unit').value = data.unit;
                    document.getElementById('edit_selling_price').value = data.selling_price;
                    document.getElementById('edit_status').value = data.status;

                    openModal('edit-item-modal');
                });
            });

            // Delete: two-step confirmation.
            function resetDeleteFlow() {
                document.getElementById('delete-step-warning').classList.remove('hidden');
                document.getElementById('delete-step-password').classList.add('hidden');
                document.getElementById('delete_password_input').value = '';
            }

            document.querySelectorAll('.delete-item-button').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const id = btn.getAttribute('data-item-id');
                    const name = btn.getAttribute('data-item-name');
                    const hasStock = btn.getAttribute('data-has-stock') === '1';
                    const stockCount = btn.getAttribute('data-stock-count');

                    const stockNote = document.getElementById('delete-warning-stock');
                    const simpleNote = document.getElementById('delete-warning-simple');

                    if (hasStock) {
                        document.getElementById('delete-item-name-label').textContent = name;
                        document.getElementById('delete-stock-count').textContent = stockCount;
                        stockNote.classList.remove('hidden');
                        stockNote.classList.add('flex');
                        simpleNote.classList.add('hidden');
                        simpleNote.classList.remove('flex');
                    } else {
                        document.getElementById('delete-simple-name').textContent = name;
                        simpleNote.classList.remove('hidden');
                        simpleNote.classList.add('flex');
                        stockNote.classList.add('hidden');
                        stockNote.classList.remove('flex');
                    }

                    document.getElementById('delete-item-form').action =
                        "{{ route('items.index') }}".replace(/\/$/, '') + '/' + id;

                    resetDeleteFlow();

                    openModal('delete-item-modal');
                });
            });

            document.getElementById('delete-warning-delete')?.addEventListener('click', () => {
                document.getElementById('delete-step-warning').classList.add('hidden');
                document.getElementById('delete-step-password').classList.remove('hidden');
                openModal('delete-item-modal');
            });

            document.getElementById('delete-password-back')?.addEventListener('click', () => {
                document.getElementById('delete-step-password').classList.add('hidden');
                document.getElementById('delete-step-warning').classList.remove('hidden');
            });
        })();
    </script>
@endsection
