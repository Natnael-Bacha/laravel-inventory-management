<?php

namespace App\Policies;

use App\Models\FinancialTransaction;
use App\Models\User;

class FinancialTransactionPolicy
{
    /**
     * Determine whether the user can view any financial transactions.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isFinance();
    }

    /**
     * Determine whether the user can view a financial transaction.
     */
    public function view(User $user, FinancialTransaction $transaction): bool
    {
        return $user->isAdmin() || $user->isFinance();
    }

    /**
     * Determine whether the user can create financial transactions.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isFinance();
    }

    /**
     * Determine whether the user can update a financial transaction.
     */
    public function update(User $user, FinancialTransaction $transaction): bool
    {
        return $user->isAdmin() || $user->isFinance();
    }

    /**
     * Determine whether the user can delete a financial transaction.
     */
    public function delete(User $user, FinancialTransaction $transaction): bool
    {
        return $user->isAdmin() || $user->isFinance();
    }

    /**
     * Determine whether the user can generate monthly financial reports.
     */
    public function report(User $user): bool
    {
        return $user->isAdmin() || $user->isFinance();
    }
}
