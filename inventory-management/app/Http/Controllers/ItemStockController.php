<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemStockRequest;
use App\Http\Requests\UpdateItemStockRequest;
use App\Models\Item;
use App\Models\ItemStock;
use App\Models\QrCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ItemStockController extends Controller
{
    /**
     * Show a paginated list of all stock units.
     */
    public function index(): View
    {
        $this->authorize('viewAny', ItemStock::class);

        $qrCodeLookup = [];
        foreach (QrCode::all() as $qrCode) {
            $qrCodeLookup[$qrCode->code] = $qrCode->code;
            $qrCodeLookup[$qrCode->token] = $qrCode->code;
        }

        return view('itemstock.index', [
            'stocks' => ItemStock::with('item.category')->latest()->paginate(12),
            'items' => Item::with('category')->orderBy('name')->get(),
            'qrCodeLookup' => $qrCodeLookup,
        ]);
    }

    /**
     * Show the form to register new item stock.
     */
    public function register(): View
    {
        $this->authorize('create', ItemStock::class);

        return view('itemstock.register', [
            'items' => Item::with('category')
                ->where('status', 'active')
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Store newly registered item stock.
     */
    public function store(StoreItemStockRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $itemStock = ItemStock::create([
            'item_id' => $validated['item_id'],
            'qr_code' => $validated['qr_code'],
            'amount' => $validated['amount'],
            'unit_cost' => $validated['unit_cost'],
            'supplier' => $validated['supplier'] ?? null,
            'received_date' => $validated['received_date'] ?? now(),
            'received_by' => $validated['received_by'] ?? $request->user()->full_name,
            'status' => $validated['status'] ?? 'in_stock',
        ]);

        $this->markQrCodeAsUsed($itemStock->qr_code, $validated['item_id']);

        $item = $itemStock->item;

        return redirect()->route('itemstock.index')
            ->with('toast', ['type' => 'success', 'message' => "Stock for \"{$item->name}\" registered successfully."]);
    }

    /**
     * Update an existing stock unit.
     */
    public function update(UpdateItemStockRequest $request, ItemStock $itemStock): RedirectResponse
    {
        $validated = $request->validated();

        $itemStock->update([
            'item_id' => $validated['item_id'],
            'qr_code' => $validated['qr_code'],
            'amount' => $validated['amount'],
            'unit_cost' => $validated['unit_cost'],
            'supplier' => $validated['supplier'] ?? null,
            'received_date' => $validated['received_date'] ?? $itemStock->received_date,
            'received_by' => $validated['received_by'] ?? $itemStock->received_by ?? $request->user()->full_name,
            'status' => $validated['status'] ?? 'in_stock',
        ]);

        if ($itemStock->wasChanged('qr_code')) {
            $this->markQrCodeAsUsed($itemStock->qr_code, $itemStock->item_id);
        }

        $itemName = Item::whereKey($validated['item_id'])->value('name') ?? 'Item';

        return redirect()->route('itemstock.index')
            ->with('toast', ['type' => 'success', 'message' => "Stock for \"{$itemName}\" updated successfully."]);
    }

    /**
     * Delete a stock unit after confirming the current user's password.
     */
    public function destroy(Request $request, ItemStock $itemStock): RedirectResponse
    {
        $this->authorize('delete', $itemStock);

        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Hash::check($validated['password'], $request->user()->password)) {
            return back()
                ->with('toast', ['type' => 'error', 'message' => 'The password you entered is incorrect.']);
        }

        $itemName = $itemStock->item?->name ?? 'Item';

        $itemStock->delete();

        return redirect()->route('itemstock.index')
            ->with('toast', ['type' => 'success', 'message' => "Stock for \"{$itemName}\" deleted successfully."]);
    }

    /**
     * Mark the scanned QR code as assigned/used and link it to the given
     * product (item). The scanned value may be the full QR URL
     * (host/qr-codes/{token}) or a bare token/code.
     */
    private function markQrCodeAsUsed(string $scanned, int $productId): void
    {
        $token = basename(parse_url($scanned, PHP_URL_PATH) ?? $scanned);

        QrCode::query()
            ->where('status', QrCode::STATUS_UNUSED)
            ->where(function ($query) use ($token, $scanned) {
                $query->where('token', $token)->orWhere('code', $scanned);
            })
            ->limit(1)
            ->update([
                'status' => QrCode::STATUS_ASSIGNED,
                'product_id' => $productId,
            ]);
    }
}