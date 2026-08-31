<?php

namespace App\Http\Controllers;

use App\Models\ItemStock;
use App\Models\ItemStockCheckout;
use App\Models\QrCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StockCheckoutController extends Controller
{
    /**
     * Show the QR checkout/approval page.
     */
    public function create(): View
    {
        $this->authorize('checkout', ItemStock::class);

        return view('stockcheckout.scan');
    }

    /**
     * Show checkout reports.
     */
    public function index(Request $request): View
    {
        $this->authorize('checkout', ItemStock::class);

        $query = ItemStockCheckout::query()
            ->with(['itemStock.item', 'approver'])
            ->latest('checkout_date');

        if ($request->has('from') && $request->filled('from')) {
            $query->whereDate('checkout_date', '>=', $request->date('from'));
        }

        if ($request->has('to') && $request->filled('to')) {
            $query->whereDate('checkout_date', '<=', $request->date('to'));
        }

        $checkouts = $query->get();

        $profitOf = function (ItemStockCheckout $checkout): float {
            $stock = $checkout->itemStock;

            if (! $stock || ! $stock->item) {
                return 0.0;
            }

            $amount = (float) $stock->amount;
            $cost = (float) $stock->unit_cost;
            $selling = (float) $stock->item->selling_price;

            return $amount * ($selling - $cost);
        };

        $totalValue = $checkouts->reduce(
            fn (float $carry, ItemStockCheckout $checkout) => $carry + (float) $checkout->itemStock?->amount,
            0.0,
        );

        $netProfit = $checkouts->reduce(
            fn (float $carry, ItemStockCheckout $checkout) => $carry + $profitOf($checkout),
            0.0,
        );

        return view('stockcheckout.reports', [
            'stats' => [
                'total' => $checkouts->count(),
                'total_value' => $totalValue,
                'net_profit' => $netProfit,
                'distinct_items' => $checkouts
                    ->pluck('itemStock.item_id')
                    ->filter()
                    ->unique()
                    ->count(),
            ],
            'checkouts' => $checkouts,
            'filters' => [
                'from' => $request->input('from'),
                'to' => $request->input('to'),
            ],
        ]);
    }

    /**
     * Resolve the item stock unit for a scanned QR code and return its details.
     */
    public function lookup(Request $request): JsonResponse
    {
        $this->authorize('checkout', ItemStock::class);

        $validated = $request->validate([
            'qr' => ['required', 'string'],
        ]);

        $scanned = $validated['qr'];
        $token = $this->normalize($scanned);

        $stock = ItemStock::with('item')->where('qr_code', $scanned)
            ->orWhere('qr_code', $token)
            ->first();

        if (! $stock && $scanned !== $token) {
            $stock = ItemStock::with('item')->get()
                ->first(fn (ItemStock $entry) => $this->normalize($entry->qr_code) === $token);
        }

        if (! $stock) {
            return response()->json([
                'error' => 'No stock unit found for this QR code.',
            ], 404);
        }

        $qrCode = QrCode::where('token', $token)
            ->orWhere('code', $scanned)
            ->first();

        $item = $stock->item;

        return response()->json([
            'item_stock_id' => $stock->id,
            'qr_code_id' => $qrCode?->id,
            'status' => $stock->status,
            'item' => [
                'name' => $item->name,
                'category' => $item->category?->name,
                'unit' => $item->unit,
            ],
            'amount' => number_format((float) $stock->amount, 2),
            'unit_cost' => number_format((float) $stock->unit_cost, 2),
            'supplier' => $stock->supplier,
            'received_date' => $stock->received_date?->toDateString(),
        ]);
    }

    /**
     * Approve a checkout and automatically mark the stock as sold out.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('checkout', ItemStock::class);

        $validated = $request->validate([
            'item_stock_id' => ['required', 'integer', 'exists:item_stock,id'],
            'qr_code_id' => ['nullable', 'integer', 'exists:qr_codes,id'],
            'checkout_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $checkedOut = DB::transaction(function () use ($request, $validated) {
            $stock = ItemStock::whereKey($validated['item_stock_id'])
                ->where('status', 'in_stock')
                ->lockForUpdate()
                ->first();

            if (! $stock) {
                return null;
            }

            $stock->update(['status' => 'sold_out']);

            $checkout = ItemStockCheckout::create([
                'qr_code_id' => $validated['qr_code_id'] ?? null,
                'item_stock_id' => $stock->id,
                'approved_by' => $request->user()->id,
                'checkout_date' => $validated['checkout_date'] ?? now(),
                'notes' => $validated['notes'] ?? null,
            ]);

            if (isset($validated['qr_code_id'])) {
                QrCode::whereKey($validated['qr_code_id'])
                    ->where('status', QrCode::STATUS_ASSIGNED)
                    ->update(['status' => QrCode::STATUS_RETIRED]);
            }

            return $checkout;
        });

        if (! $checkedOut) {
            return redirect()->route('checkout.create')
                ->with('toast', ['type' => 'error', 'message' => 'This stock unit is no longer available for checkout.']);
        }

        $itemName = $checkedOut->itemStock->item->name;

        return redirect()->route('checkout.create')
            ->with('toast', ['type' => 'success', 'message' => "Checkout for \"{$itemName}\" approved. Stock marked as sold out."]);
    }

    /**
     * Reduce a scanned value (full URL, bare token or code) to a normalised key.
     */
    private function normalize(string $value): string
    {
        $path = parse_url($value, PHP_URL_PATH);

        $token = basename(is_string($path) ? $path : $value);

        return trim($token) !== '' ? $token : $value;
    }
}
