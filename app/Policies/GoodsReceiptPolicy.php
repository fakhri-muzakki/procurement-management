<?php

namespace App\Policies;

use App\Models\GoodsReceipt;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class GoodsReceiptPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            'admin',
            'manager',
            'finance',
            'purchasing',
        ]);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, GoodsReceipt $goodsReceipt): bool
    {
        return $this->viewAny($user);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole([
            'admin',
            'purchasing',
        ]);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, GoodsReceipt $goodsReceipt): bool
    {
        return $user->hasAnyRole([
            'admin',
        ]);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, GoodsReceipt $goodsReceipt): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, GoodsReceipt $goodsReceipt): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, GoodsReceipt $goodsReceipt): bool
    {
        return false;
    }
}
