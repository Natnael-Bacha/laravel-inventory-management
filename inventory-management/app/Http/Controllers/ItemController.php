<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Models\Item;
use App\Models\ItemCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ItemController extends Controller
{
    /**
     * Show a paginated list of all items with the register/edit/delete UI.
     */
    public function index(): View
    {
        $this->authorize('viewAny', Item::class);

        return view('item.index', [
            'categories' => ItemCategory::orderBy('name')->get(),
            'items' => Item::with('category')->withCount('stock')->orderBy('name')->paginate(10),
        ]);
    }

    /**
     * Show the form to register a new item (rendering the index page, which
     * hosts the register modal).
     */
    public function register(): View
    {
        $this->authorize('create', Item::class);

        return $this->index();
    }

    /**
     * Store a newly registered item.
     */
    public function store(StoreItemRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $item = Item::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'unit' => $validated['unit'],
            'selling_price' => $validated['selling_price'],
            'attributes' => $validated['attributes'] ?? null,
            'status' => $validated['status'] ?? 'active',
        ]);

        return redirect()->route('items.index')
            ->with('toast', ['type' => 'success', 'message' => "Item \"{$item->name}\" registered successfully."]);
    }

    /**
     * Update an existing item.
     */
    public function update(StoreItemRequest $request, Item $item): RedirectResponse
    {
        $this->authorize('update', $item);

        $validated = $request->validated();

        $item->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'unit' => $validated['unit'],
            'selling_price' => $validated['selling_price'],
            'attributes' => $validated['attributes'] ?? null,
            'status' => $validated['status'] ?? 'active',
        ]);

        return redirect()->route('items.index')
            ->with('toast', ['type' => 'success', 'message' => "Item \"{$item->name}\" updated successfully."]);
    }

    /**
     * Delete an item after confirming the current user's password.
     */
    public function destroy(Request $request, Item $item): RedirectResponse
    {
        $this->authorize('delete', $item);

        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Hash::check($validated['password'], $request->user()->password)) {
            return back()
                ->with('toast', ['type' => 'error', 'message' => 'The password you entered is incorrect.']);
        }

        $name = $item->name;

        $item->delete();

        return redirect()->route('items.index')
            ->with('toast', ['type' => 'success', 'message' => "Item \"{$name}\" deleted successfully."]);
    }
}
