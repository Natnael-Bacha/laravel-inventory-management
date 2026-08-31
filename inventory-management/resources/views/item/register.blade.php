@extends('layouts.app')

@section('title', 'Register Item')

@section('content')
    <div class="mx-auto w-full max-w-2xl">

        {{-- Page header --}}
        <header class="border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">Register Item</h1>
                <p class="mt-0.5 text-sm text-slate-500">Add a new item to the catalog.</p>
            </div>
        </header>

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="mt-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form --}}
        <form
            method="POST"
            action="{{ route('items.store') }}"
            class="mt-8 space-y-8"
        >
            @csrf

            {{-- Basic information --}}
            <section>
                <h2 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Basic information
                </h2>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Item name
                        </label>
                        <input
                            id="name"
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
                        <label for="category_id" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Category
                        </label>
                        <select
                            id="category_id"
                            name="category_id"
                            class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                            required
                        >
                            <option value="" disabled @if(!old('category_id')) selected @endif>
                                Select a category
                            </option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @if(old('category_id') == $category->id) selected @endif>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Description
                        </label>
                        <textarea
                            id="description"
                            name="description"
                            rows="3"
                            placeholder="Brief description of the item"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >{{ old('description') }}</textarea>
                    </div>
                </div>
            </section>

            {{-- Pricing and status --}}
            <section>
                <h2 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Pricing and status
                </h2>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <div>
                        <label for="unit" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Unit
                        </label>
                        <select
                            id="unit"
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
                        <label for="selling_price" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Selling price
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm text-slate-400">ETB</span>
                            <input
                                id="selling_price"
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
                        <label for="status" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Status
                        </label>
                        <select
                            id="status"
                            name="status"
                            class="w-full appearance-none rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >
                            <option value="active" @if(old('status', 'active') === 'active') selected @endif>Active</option>
                            <option value="discontinued" @if(old('status') === 'discontinued') selected @endif>Discontinued</option>
                        </select>
                    </div>
                </div>
            </section>

            {{-- Submit --}}
            <footer class="border-t border-slate-200 pt-6">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500/40 active:scale-[0.99]"
                >
                    Register item
                </button>
            </footer>
        </form>

    </div>
@endsection
