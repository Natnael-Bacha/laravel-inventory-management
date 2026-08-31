<?php

namespace App\Policies;

use App\Models\QrCode;
use App\Models\User;

class QrCodePolicy
{
    /**
     * Determine whether the user can view QR codes.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view a QR code.
     */
    public function view(User $user, QrCode $qrCode): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can generate QR codes.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }
}
