<?php

namespace App\Policies;

use App\Models\ItemStock;
use App\Models\User;

class ItemStockPolicy
{
    /**
     * Determine whether the user can view any item stock.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view a stock unit.
     */
    public function view(User $user, ItemStock $stock): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can create item stock.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update a stock unit.
     */
    public function update(User $user, ItemStock $stock): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete a stock unit.
     */
    public function delete(User $user, ItemStock $stock): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can approve checkouts of item stock.
     */
    public function checkout(User $user): bool
    {
        return $user->isAdmin();
    }
}
