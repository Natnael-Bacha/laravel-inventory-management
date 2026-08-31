@extends('layouts.app')

@section('title', 'QR Codes')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">

        {{-- Header --}}
        <header class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">QR Codes</h1>
                <p class="mt-0.5 text-sm text-slate-500">Manage pre-generated QR identities for your products.</p>
            </div>
            <div class="flex items-center gap-3">
                <a
                    href="{{ route('qrcode.print') }}"
                    class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-green-300 hover:text-green-700"
                >
                    Print unused codes
                </a>
                <a
                    href="{{ route('qrcode.generate') }}"
                    class="rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700"
                >
                    Generate new codes
                </a>
            </div>
        </header>

        {{-- Stats --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @php
                $statCards = [
                    ['label' => 'Total codes', 'value' => $stats['total'], 'color' => 'text-slate-900'],
                    ['label' => 'Unused', 'value' => $stats['unused'], 'color' => 'text-green-600'],
                    ['label' => 'Assigned', 'value' => $stats['assigned'], 'color' => 'text-blue-600'],
                    ['label' => 'Retired', 'value' => $stats['retired'], 'color' => 'text-red-600'],
                ];
            @endphp

            @foreach ($statCards as $card)
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">{{ $card['label'] }}</p>
                    <p class="mt-1.5 text-2xl font-bold {{ $card['color'] }}">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Recent codes --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Recently generated</h2>
            </div>

            @if ($qrCodes->isEmpty())
                <div class="px-5 py-16 text-center">
                    <p class="text-sm text-slate-500">
                        No QR codes yet. Click "Generate new codes" to create your first batch.
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="px-5 py-3 font-medium">Code</th>
                                <th class="px-5 py-3 font-medium">Status</th>
                                <th class="px-5 py-3 font-medium">Product</th>
                                <th class="px-5 py-3 font-medium">Created</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($qrCodes as $qrCode)
                                <tr class="transition hover:bg-slate-50">
                                    <td class="px-5 py-3">
                                        <a
                                            href="{{ route('qrcode.show', $qrCode->token) }}"
                                            class="font-mono font-semibold text-green-700 hover:underline"
                                        >
                                            {{ $qrCode->code }}
                                        </a>
                                    </td>
                                    <td class="px-5 py-3">
                                        @php
                                            $statusStyles = [
                                                'unused' => 'bg-slate-100 text-slate-600',
                                                'assigned' => 'bg-blue-50 text-blue-700',
                                                'retired' => 'bg-red-50 text-red-700',
                                            ];
                                        @endphp
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusStyles[$qrCode->status] ?? 'bg-slate-100 text-slate-600' }}">
                                            {{ ucfirst($qrCode->status) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-slate-600">
                                        {{ $qrCode->product?->name ?? '—' }}
                                    </td>
                                    <td class="px-5 py-3 text-slate-500">
                                        {{ $qrCode->created_at->format('M j, Y') }}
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