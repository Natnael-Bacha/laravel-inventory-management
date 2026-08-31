<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use App\Services\QrCodeService;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class QrCodeController extends Controller
{
    public function __construct(private readonly QrCodeService $qrCodes) {}

    /**
     * Show the QR management dashboard.
     */
    public function index(): View
    {
        $this->authorize('viewAny', QrCode::class);

        return view('qrcodes.index', [
            'stats' => [
                'total' => QrCode::count(),
                'unused' => QrCode::unused()->count(),
                'assigned' => QrCode::withStatus(QrCode::STATUS_ASSIGNED)->count(),
                'retired' => QrCode::withStatus(QrCode::STATUS_RETIRED)->count(),
            ],
            'qrCodes' => QrCode::with('product')->latest()->limit(25)->get(),
        ]);
    }

    /**
     * Show the generation form, or run the generator on POST.
     */
    public function generate(Request $request): View|RedirectResponse
    {
        $this->authorize('create', QrCode::class);

        if ($request->isMethod('POST')) {
            $validated = $request->validate([
                'prefix' => ['nullable', 'string', 'max:20', 'regex:/^[a-zA-Z0-9_-]*$/'],
                'count' => ['required', 'integer', 'min:1', 'max:500'],
            ]);

            $created = $this->qrCodes->generate(
                (int) $validated['count'],
                $validated['prefix'] ?? 'QR',
            );

            return redirect()->route('qrcode.print')
                ->with('toast', ['type' => 'success', 'message' => "{$created} QR codes generated successfully."]);
        }

        return view('qrcodes.generate', [
            'unusedCount' => QrCode::unused()->count(),
        ]);
    }

    /**
     * Show a single QR identity for its token.
     */
    public function show(string $token): View
    {
        $qrCode = QrCode::with('product')->where('token', $token)->firstOrFail();

        $this->authorize('view', $qrCode);

        return view('qrcodes.show', ['qrCode' => $qrCode]);
    }

    /**
     * Render the scannable QR image (SVG) for a token.
     */
    public function image(string $token): Response
    {
        $qrCode = QrCode::where('token', $token)->firstOrFail();

        $this->authorize('view', $qrCode);

        $result = (new Builder(
            writer: new SvgWriter,
            data: $qrCode->url(),
            size: 300,
            margin: 1,
            errorCorrectionLevel: ErrorCorrectionLevel::High,
        ))->build();

        return response($result->getString(), 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }

    /**
     * Show a printable sheet of unused QR stickers.
     */
    public function print(Request $request): View
    {
        $this->authorize('viewAny', QrCode::class);

        $limit = min(max($request->integer('limit', 500), 1), 500);

        $qrCodes = QrCode::with('product')
            ->unused()
            ->latest()
            ->limit($limit)
            ->get();

        return view('qrcodes.print', ['qrCodes' => $qrCodes]);
    }
}
