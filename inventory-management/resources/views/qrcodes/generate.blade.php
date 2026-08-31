@extends('layouts.app')

@section('title', 'Generate QR Codes')

@section('content')
    <div class="mx-auto w-full max-w-2xl">

        {{-- Header --}}
        <header class="border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">Generate QR Codes</h1>
                <p class="mt-0.5 text-sm text-slate-500">
                    Create a batch of unique QR identities and save them for future use.
                </p>
            </div>
        </header>

        {{-- Form --}}
        <form
            method="POST"
            action="{{ route('qrcode.generate') }}"
            class="mt-8 space-y-8"
        >
            @csrf

            <section>
                <h2 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Batch settings
                </h2>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="prefix" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Prefix
                        </label>
                        <input
                            id="prefix"
                            type="text"
                            name="prefix"
                            value="{{ old('prefix', 'QR') }}"
                            maxlength="20"
                            placeholder="QR"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >
                        <p class="mt-1.5 text-xs text-slate-400">
                            Codes are generated as
                            <code class="font-mono">PREFIX-000001</code>, e.g. <code class="font-mono">QR-000001</code>.
                        </p>
                    </div>

                    <div>
                        <label for="count" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Number of codes
                        </label>
                        <input
                            id="count"
                            type="number"
                            name="count"
                            value="{{ old('count', 500) }}"
                            min="1"
                            max="500"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-green-500 focus:ring-2 focus:ring-green-500/20"
                        >
                    </div>
                </div>
            </section>

            {{-- Status --}}
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-5 py-4">
                <p class="text-sm text-slate-600">
                    <strong class="font-semibold text-slate-800">{{ $unusedCount }}</strong> unused QR
                    code{{ $unusedCount === 1 ? '' : 's' }} are currently available to download on the sheet.
                </p>
            </div>

            {{-- Submit --}}
            <footer class="border-t border-slate-200 pt-6">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500/40 active:scale-[0.99]"
                >
                    Generate QR Codes
                </button>
                <a
                    href="{{ route('qrcode.index') }}"
                    class="ml-3 text-sm font-medium text-slate-500 transition hover:text-slate-700"
                >
                    Cancel
                </a>
            </footer>
        </form>

    </div>
@endsection