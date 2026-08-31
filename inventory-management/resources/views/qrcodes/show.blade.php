@extends('layouts.app')

@section('title', "QR Code {$qrCode->code}")

@section('content')
    <div class="mx-auto w-full max-w-2xl space-y-6">

        {{-- Header --}}
        <header class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">QR Code</h1>
                <p class="mt-0.5 font-mono text-sm text-slate-500">{{ $qrCode->code }}</p>
            </div>
            <a
                href="{{ route('qrcode.index') }}"
                class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-green-300 hover:text-green-700"
            >
                Back to codes
            </a>
        </header>

        {{-- Sticker --}}
        <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="mx-auto flex w-fit flex-col items-center text-center">
                <div class="qr-sticker">
                    <img
                        class="qr-image"
                        src="{{ $qrCode->imageUrl() }}"
                        alt="QR code {{ $qrCode->code }}"
                    >
                    <div class="qr-code-text">{{ $qrCode->code }}</div>
                </div>
            </div>
        </div>

        {{-- Details --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Identity</h2>
            </div>
            <dl class="divide-y divide-slate-100 text-sm">
                <div class="grid grid-cols-3 gap-4 px-5 py-3.5">
                    <dt class="font-medium text-slate-500">Code</dt>
                    <dd class="col-span-2 font-mono text-slate-800">{{ $qrCode->code }}</dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-5 py-3.5">
                    <dt class="font-medium text-slate-500">Token</dt>
                    <dd class="col-span-2 break-all font-mono text-slate-800">{{ $qrCode->token }}</dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-5 py-3.5">
                    <dt class="font-medium text-slate-500">Status</dt>
                    <dd class="col-span-2">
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
                    </dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-5 py-3.5">
                    <dt class="font-medium text-slate-500">Product</dt>
                    <dd class="col-span-2 text-slate-800">
                        {{ $qrCode->product?->name ?? '—' }}
                    </dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-5 py-3.5">
                    <dt class="font-medium text-slate-500">Created</dt>
                    <dd class="col-span-2 text-slate-800">
                        {{ $qrCode->created_at->format('M j, Y g:i A') }}
                    </dd>
                </div>
            </dl>
        </div>

    </div>

    <style>
        .qr-sticker {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 230px;
            padding: 20px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .qr-image {
            display: block;
            width: 170px;
            height: 170px;
            margin-bottom: 12px;
        }

        .qr-code-text {
            font-family: monospace;
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: 0.5px;
        }
    </style>
@endsection