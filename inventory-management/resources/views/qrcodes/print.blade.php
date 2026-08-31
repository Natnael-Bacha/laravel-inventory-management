@extends('layouts.app')

@section('title', 'Download QR Codes')

@section('content')
    <div class="mx-auto max-w-6xl">

        {{-- Toolbar --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-slate-900">Download QR Codes</h1>
                <p class="mt-0.5 text-sm text-slate-500">
                    {{ $qrCodes->count() }} unused code{{ $qrCodes->count() === 1 ? '' : 's' }} ready to download as
                    an A4 sticker sheet.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a
                    href="{{ route('qrcode.index') }}"
                    class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-green-300 hover:text-green-700"
                >
                    Manage codes
                </a>
                <button
                    type="button"
                    id="qr-download"
                    class="inline-flex items-center gap-2 rounded-md bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800"
                >
                    Download PDF
                </button>
            </div>
        </div>

        @if ($qrCodes->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 py-16 text-center">
                <p class="text-sm text-slate-500">
                    No unused QR codes available. Generate a new batch first.
                </p>
                <a
                    href="{{ route('qrcode.generate') }}"
                    class="mt-3 inline-block rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700"
                >
                    Generate QR Codes
                </a>
            </div>
        @else
            <div id="qr-grid" class="qr-collection">
                @foreach ($qrCodes as $qrCode)
                    <div class="qr-sticker" data-code="{{ $qrCode->code }}" data-url="{{ $qrCode->url() }}">
                        <img
                            class="qr-image"
                            src="{{ $qrCode->imageUrl() }}"
                            alt="QR code {{ $qrCode->code }}"
                        >
                        <div class="qr-code-text">{{ $qrCode->code }}</div>
                    </div>
                @endforeach
            </div>
        @endif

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

        .qr-collection {
            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 1rem;
        }

        @media (min-width: 640px) {
            .qr-collection {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .qr-collection {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 8mm;
            }

            body {
                margin: 0 !important;
                padding: 0 !important;

                background: white !important;
            }

            body * {
                visibility: hidden;
            }

            #qr-grid,
            #qr-grid * {
                visibility: visible;
            }

            #qr-grid {
                position: absolute;

                top: 0;
                left: 0;

                width: 100% !important;

                display: grid !important;

                grid-template-columns: repeat(3, 1fr) !important;

                gap: 0 !important;

                margin: 0 !important;

                padding: 0 !important;
            }

            .qr-sticker {
                display: flex !important;

                width: 100% !important;

                min-height: 0 !important;

                height: 85mm;

                box-sizing: border-box;

                border: 1px dashed #cbd5e1 !important;

                border-radius: 0 !important;

                box-shadow: none !important;

                padding: 5mm !important;

                margin: 0 !important;

                break-inside: avoid;

                page-break-inside: avoid;
            }

            .qr-image {
                width: 45mm !important;
                height: 45mm !important;

                margin-bottom: 3mm !important;
            }

            .qr-image {
                max-width: none !important;
                max-height: none !important;
            }

            .qr-code-text {
                font-size: 11pt !important;

                font-weight: bold !important;
            }
        }
    </style>

@vite(['resources/js/qr_pdf.js'])
@endsection